<?php
/**
 * Test concurrent creation nomor RM untuk membuktikan fix race condition.
 *
 * Usage:
 *   php tests/concurrent_nomor_rm.php           # jalankan 10 proses bersamaan
 *   php tests/concurrent_nomor_rm.php 20        # jalankan 20 proses bersamaan
 *
 * Script ini spawn N worker PHP secara paralel, masing-masing membuat pasien
 * baru dalam DB transaction. Jika fix FOR UPDATE bekerja, semua nomor RM harus unik.
 */

define('BASE_PATH', dirname(__DIR__));

// ─── Worker mode (dipanggil oleh orchestrator) ───────────────────────────────
if (isset($argv[1]) && $argv[1] === '--worker') {
    runWorker((int)($argv[2] ?? 0));
    exit;
}

// ─── Orchestrator mode ───────────────────────────────────────────────────────
$count = isset($argv[1]) && is_numeric($argv[1]) ? (int)$argv[1] : 10;
runOrchestrator($count);

// =============================================================================

function runWorker(int $workerId): void
{
    require BASE_PATH . '/vendor/autoload.php';

    $app    = require BASE_PATH . '/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();

    try {
        Illuminate\Support\Facades\DB::beginTransaction();

        $prefix = date('y-m-');

        // Sama persis dengan createNewNomorRm() di PasienRepository setelah fix
        $result = Illuminate\Support\Facades\DB::select(
            "SELECT IFNULL(MAX(RIGHT(nomor_rm,6)),0) AS id_max
             FROM pasien WHERE pasien_type='pasien' FOR UPDATE;"
        );

        $nomorRm = $prefix . str_pad(
            (int) substr($result[0]->id_max, -5) + 1,
            6,
            '0',
            STR_PAD_LEFT
        );

        Illuminate\Support\Facades\DB::table('pasien')->insert([
            'pasien_type'      => 'pasien',
            'nomor_rm'         => $nomorRm,
            'nama'             => "TEST_CONCURRENT_$workerId",
            'alamat'           => 'test',
            'agama'            => null,
            'golongan_darah'   => null,
            'tanggal_lahir'    => '1990-01-01',
            'kelamin'          => 'L',
            'status_pernikahan'=> null,
            'telp'             => '',
            'ktp'              => '',
            'sim'              => null,
            'passport'         => null,
            'alergi'           => null,
            'kelurahan_id'     => null,
            'created_at'       => date('Y-m-d H:i:s'),
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        Illuminate\Support\Facades\DB::commit();

        echo $nomorRm;
    } catch (Throwable $e) {
        Illuminate\Support\Facades\DB::rollBack();
        echo 'ERROR:' . $e->getMessage();
    }
}

function runOrchestrator(int $count): void
{
    $phpBin = PHP_BINARY;
    $script  = escapeshellarg(__FILE__);

    echo str_repeat('─', 60) . "\n";
    echo "  Test Concurrent Nomor RM\n";
    echo str_repeat('─', 60) . "\n";
    echo "Menjalankan $count proses bersamaan...\n\n";

    $processes = [];
    $pipes     = [];

    // Mulai SEMUA proses sebelum menunggu satu pun selesai
    for ($i = 0; $i < $count; $i++) {
        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];
        $cmd           = "$phpBin $script --worker $i";
        $proc          = proc_open($cmd, $descriptors, $p);
        fclose($p[0]);          // tidak perlu stdin
        $processes[$i] = $proc;
        $pipes[$i]     = [$p[1], $p[2]];
    }

    // Kumpulkan hasil
    $results = [];
    $errors  = [];

    for ($i = 0; $i < $count; $i++) {
        $stdout = stream_get_contents($pipes[$i][0]);
        $stderr = stream_get_contents($pipes[$i][1]);
        fclose($pipes[$i][0]);
        fclose($pipes[$i][1]);
        proc_close($processes[$i]);

        $output = trim($stdout);

        if (str_starts_with($output, 'ERROR:')) {
            $errors[$i] = $output;
            echo "  Worker $i: [ERROR] " . substr($output, 6) . "\n";
        } else {
            $results[$i] = $output;
            echo "  Worker $i: $output\n";
        }
    }

    // Cleanup — hapus semua record test
    require BASE_PATH . '/vendor/autoload.php';
    $app    = require BASE_PATH . '/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();

    $deleted = Illuminate\Support\Facades\DB::table('pasien')
        ->where('nama', 'like', 'TEST_CONCURRENT_%')
        ->delete();

    echo "\nCleanup: $deleted record test dihapus dari database.\n";
    echo str_repeat('─', 60) . "\n";

    // Analisis hasil
    if (!empty($errors)) {
        echo "ERROR pada " . count($errors) . " worker (kemungkinan deadlock atau koneksi gagal):\n";
        foreach ($errors as $i => $err) {
            echo "  Worker $i: $err\n";
        }
        echo "\n";
    }

    $unique     = array_unique($results);
    $totalOk    = count($results);
    $duplicates = $totalOk - count($unique);

    if ($duplicates === 0 && empty($errors)) {
        echo "\033[32m[LULUS] Semua $totalOk nomor RM unik — fix FOR UPDATE bekerja.\033[0m\n";
    } else {
        echo "\033[31m[GAGAL] $duplicates duplikat ditemukan dari $totalOk proses berhasil.\033[0m\n";

        $seen = [];
        foreach ($results as $i => $rm) {
            if (in_array($rm, $seen, true)) {
                echo "  DUPLIKAT: Worker $i → $rm\n";
            }
            $seen[] = $rm;
        }
    }

    echo str_repeat('─', 60) . "\n";
}
