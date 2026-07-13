<page backbottom="7mm" backtop="45mm" backleft="5mm">
  <page_header>
    <table cellpadding="0" cellspacing="0">
      <tr>
        <td style="width: 90px; ">
          <img src="assets/img/logo.png" style="width: 90px; margin: 10px;">
        </td>
        <td style="width: 630px; ">
          <table>
            <tr>
              <td style="text-align: center; width: 630px; color:#af5088; font-weight: bold; font-size: 20px;">
                RUMAH SAKIT ISLAM GIGI DAN MULUT SULTAN AGUNG
              </td>
            </tr>
            <tr>
              <td style="text-align: center; width: 630px; font-weight: bold; color:#059555; font-size: 16px; ">
                UNIVERSITAS ISLAM SULTAN AGUNG (UNISSULA)
              </td>
            </tr>
            <tr>
              <td style="text-align: center; width: 630px; font-size: 14px;">
                JL. Raya Kaligawe Km.4 50112 Telp. (024) 6581803
              </td>
            </tr>
            <tr>
              <td style="text-align: center; width: 630px; font-size: 12px;"> <u style="color: blue;">
                email : rsigm@unissula.ac.id </u>  web : rsigm.unissula.ac.id
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
    <table style="margin-bottom: 10px;">
      <tr>
        <td colspan="2" style="border-radius: 10px; border: 6px solid #009b4d; background-color:#009b4d; color: white; font-size: 14px; font-weight: bold; text-align: left; width: 720px; margin: 5px;"> <b style="margin-left: 10px;">a leading islamic dental education and service</b> </td>
      </tr>
    </table>
    </page_header>
    <table style="margin-bottom: 10px;">
      <tr>
        <td style="width: 350px;">
          <table cellpadding="0" cellspacing="0">
            <tr>
              <td style="width: 110px;">No Rekam Medis</td>
              <td style="width: 10px;">:</td>
              <td style="width: 250px;">{{ $logPendaftaran->pasien->nomor_rm }}</td>
            </tr>
            <tr>
              <td style="width: 110px;">Nama</td>
              <td style="width: 10px;">:</td>
              <td style="width: 250px;">{{ $logPendaftaran->pasien->nama }}</td>
            </tr>
            <tr>
              <td style="width: 110px;">Alamat</td>
              <td style="width: 10px;">:</td>
              <td style="width: 250px;">{{ $logPendaftaran->pasien->alamat }}</td>
            </tr>
            <tr>
              <td style="width: 110px;">Tanggal Lahir</td>
              <td style="width: 10px;">:</td>
              <td style="width: 250px;">{{ Carbon\Carbon::create(date('Y-m-d', strtotime($logPendaftaran->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
            </tr>
            <tr>
              <td style="width: 110px;">Jenis Kelamin</td>
              <td style="width: 10px;">:</td>
              <td style="width: 250px;">{{ $logPendaftaran->pasien->kelamin }}</td>
            </tr>
          </table>
        </td>
        <td style="width: 350px; vertical-align: top;">
          <table cellpadding="0" cellspacing="0">
            <tr>
              <td style="width: 110px;">No Pendaftaran</td>
              <td style="width: 10px;">:</td>
              <td style="width: 250px;">{{ $logPendaftaran->nomor_pendaftaran }}</td>
            </tr>
            @if($logPendaftaran->instalasi_id == 4)
              <tr>
                <td style="width: 110px;">Dokter</td>
                <td style="width: 10px;">:</td>
                <td style="width: 250px">{{ ($logPendaftaran->log_klinik_integrasi->dokter != null ?  $logPendaftaran->log_klinik_integrasi->dokter->name : '~')}}</td>
              </tr>
              <tr>
                <td style="width: 110px;">DGM</td>
                <td style="width: 10px;">:</td>
                <td style="width: 250px">{{ $logPendaftaran->log_klinik_integrasi->mahasiswa->name }}</td>
              </tr>
            @else
              <tr>
                <td style="width: 110px;">Dokter</td>
                <td style="width: 10px;">:</td>
                <td style="width: 250px;">{{ !empty($logPendaftaran->get_dokter_riwayat_pasien->dokter) ? $logPendaftaran->get_dokter_riwayat_pasien->dokter : $logPendaftaran->dokterEksternal->nama }}</td>
              </tr>
            @endif
            <tr>
                <td style="width: 110px;">Tanggal</td>
                <td style="width: 10px;">:</td>
                <td style="width: 250px;">{{ Carbon\Carbon::create(date('Y-m-d', strtotime($logPendaftaran->logBilling->updated_at)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
    @if(count($logPendaftaran->logTindakan) > 0)
      <table cellpadding="0" cellspacing="0" border="1" style="margin-top:20px;">
        <tr>
          <td style="width: 20px;text-align: center; font-weight: bold; padding: 4px;">No</td>
          <td style="width: 400px;text-align: left; font-weight: bold; padding: 4px;">Nama Tindakan</td>
          <td style="width: 73px;text-align: center; font-weight: bold; padding: 4px;">Harga</td>
          <td style="width: 20px;text-align: center; font-weight: bold; padding: 4px;">Qty</td>
          <td style="width: 80px;text-align: center; font-weight: bold; padding: 4px;">Total</td>
        </tr>
        @php
          $totalDiskonLaba      = 0;
          $totalDiskonJasaMedis = 0;
          $totalHargaBruto      = 0;
        @endphp
        @foreach($logPendaftaran->logTindakan as $dataTindakan)
          @php
            $diskonLaba       = floor($dataTindakan->diskon_laba_rp / 1000) * 1000;
            $diskonJasaMedis  = floor($dataTindakan->diskon_jasa_medis_rp / 1000) * 1000;
            $hargaBruto       = $dataTindakan->tarif_pembulatan + $diskonLaba + $diskonJasaMedis;
          @endphp
          <tr>
            <td style="width: 20px; text-align: center; padding: 5px;">{{$loop->iteration}}</td>
            <td style="width: 300px; padding: 5px;">{{ $dataTindakan->nama_tindakan }}</td>
            <td style="width: 73px; text-align: right; padding: 5px;">{{ $isMhsNew ? 0 : number_format($hargaBruto) }}</td>
            @if($logPendaftaran->unit_id == 6)
              <td style="width: 20px; text-align: center; padding: 5px;">1</td>
            @else
            <td style="width: 20px; text-align: center; padding: 5px;">{{ $isMhsNew ? 0 : number_format($dataTindakan->jumlah) }}</td>
            @endif
            <td style="width: 80px; text-align: right; padding: 5px;">{{ $isMhsNew ? 0 : number_format($hargaBruto * $dataTindakan->jumlah) }}</td>
          </tr>
          @php
            $totalDiskonLaba      += $diskonLaba * $dataTindakan->jumlah;
            $totalDiskonJasaMedis += $diskonJasaMedis * $dataTindakan->jumlah;
            $totalHargaBruto      += $hargaBruto * $dataTindakan->jumlah;
          @endphp
        @endforeach
        <tr>
          <td colspan="4" style="text-align: center; font-weight: bold; padding: 5px;">SubTotal </td>
          <td style="text-align: right; font-weight: bold; padding: 5px;">{{ $isMhsNew ? 0 : number_format($totalHargaBruto) }}</td>
        </tr>
      </table>
    @endif

    @if($logPendaftaran->logFarmasi!=null)
      @if(count($logPendaftaran->logFarmasi->logFarmasiDetail) > 0)
        <table cellpadding="0" cellspacing="0" border="1" style="margin-top:20px">
          <tr>
            <td style="width: 20px;text-align: center; font-weight: bold; padding: 4px;">No</td>
            <td style="width: 140px;text-align: left; font-weight: bold; padding: 4px;">Nama Obat</td>
            <td style="width: 50px;text-align: center; font-weight: bold; padding: 4px;">Dosis</td>
            <td style="width: 50px;text-align: center; font-weight: bold; padding: 4px;">Jumlah</td>
            <td style="width: 80px;text-align: center; font-weight: bold; padding: 4px;">Cara<br>Pemberian</td>
            <td style="width: 80px;text-align: center; font-weight: bold; padding: 4px;">Aturan<br>Pakai</td>
            <td style="width: 60px;text-align: right; font-weight: bold; padding: 4px;">Harga</td>
            <td style="width: 70px;text-align: right; font-weight: bold; padding: 4px;">Total</td>
          </tr>
          @php
            $subTotal = 0;
            $noPdf = 0;
          @endphp
          @foreach($logPendaftaran->logFarmasi->logFarmasiDetail as $dataFarmasi)
            @if($dataFarmasi->tipe === 'LF')
              @continue
            @endif
            @php
              $noPdf++;
              $isRacik = ($dataFarmasi->tipe === 'EP');
              if ($isRacik) {
                  $hargaBaris = $dataFarmasi->harga_jual;
              } else {
                  $hargaBaris = $dataFarmasi->harga_jual * $dataFarmasi->jumlah;
              }
            @endphp
            <tr>
              <td style="padding:5px; text-align: center;">{{ $noPdf }}</td>
              <td style="padding:5px;width: 126px">{{ $dataFarmasi->nama_obat }}</td>
              <td style="padding:5px;">{{ $isRacik ? '-' : $dataFarmasi->dosis }}</td>
              <td style="text-align:right; padding: 5px;">{{ $dataFarmasi->jumlah }}</td>
              <td style="padding:5px">{{ $isRacik ? '-' : $dataFarmasi->cara_pemberian }}</td>
              <td style="padding:5px">{{ $dataFarmasi->aturan_pakai }}</td>
              <td style="text-align:right; padding: 5px;">{{ $isMhsNew ? 0 : number_format($dataFarmasi->harga_jual) }}</td>
              <td style="text-align:right; padding: 5px;">{{ $isMhsNew ? 0 : number_format($hargaBaris) }}</td>
            </tr>
            @php
              $subTotal = $subTotal + $hargaBaris;
            @endphp
          @endforeach
          <tr>
            <td colspan="7" style="text-align: center; font-weight: bold; padding: 5px;">SubTotal</td>
            <td style="text-align: right; font-weight: bold; padding: 5px;">{{ $isMhsNew ? 0 : number_format($subTotal) }}</td>
          </tr>
        </table>
      @endif
    @endif

    <table cellpadding="0" cellspacing="0" style="margin-top: 20px; border: 0;">
      <tr>
          <td rowspan="7" style="width: 418px; vertical-align: top;">
              @php
                use Riskihajar\Terbilang\Terbilang;
                $terbilang = new Terbilang;
              @endphp
              Terbilang : <br>
              <b>{{ ucwords($terbilang->make($logPendaftaran->logBilling->pembayaran_bersih)) }} Rupiah</b>
              <br>
              <br>
              Kasir
              <br>
              <br>
              <br>
              <b>{{ $logPendaftaran->logBilling->karyawan->name }}</b>
          </td>
          <td style="width: 150px; text-align: right; padding: 4px;">Total</td>
          <td style="width: 6px; text-align: right; padding: 4px;">:</td>
          <td style="width: 90px; text-align: right; font-weight: bold; padding: 4px;">
            {{ $isMhsNew ? 0 : number_format($totalHargaBruto) }}
          </td>
      </tr>
      <tr>
          <td style="width: 150px; text-align: right; padding: 4px;">Diskon RSIGM</td>
          <td style="width: 6px; text-align: right; padding: 4px;">:</td>
          <td style="width: 90px; text-align: right; font-weight: bold; padding: 4px;">
            {{ $isMhsNew ? 0 : number_format($totalDiskonLaba) }}</td>
      </tr>
      <tr>
          <td style="width: 150px; text-align: right; padding: 4px;">Diskon JasMed</td>
          <td style="width: 6px; text-align: right; padding: 4px;">:</td>
          <td style="width: 90px; text-align: right; font-weight: bold; padding: 4px;">
            {{ $isMhsNew ? 0 : number_format($totalDiskonJasaMedis) }}</td>
      </tr>
      <tr>
          <td style="width: 150px; text-align: right; padding: 4px;">Total Tagihan</td>
          <td style="width: 6px; text-align: right; padding: 4px;">:</td>
          <td style="width: 90px; text-align: right; font-weight: bold; padding: 4px;">
            {{ $isMhsNew ? 0 : number_format($logPendaftaran->logBilling->pembayaran_bersih) }}</td>
      </tr>
      <tr>
          <td style="width: 150px; text-align: right; padding: 4px;">Total Pembayaran</td>
          <td style="width: 6px; text-align: right; padding: 4px;">:</td>
          <td style="width: 90px; text-align: right; font-weight: bold; padding: 4px;">
            {{ $isMhsNew ? 0 : number_format($logPendaftaran->logBilling->total_bayar) }}</td>
      </tr>
      <tr>
        <td style="width: 150px; text-align: right; padding: 4px;">Sisa Tagihan</td>
        <td style="width: 6px; text-align: right; padding: 4px;">:</td>
        <td style="width: 90px; text-align: right; font-weight: bold; padding: 4px;">
          {{ $isMhsNew ? 0 : number_format($logPendaftaran->logBilling->pembayaran_bersih - $logPendaftaran->logBilling->total_bayar) }}</td>
      </tr>
      <tr>
          <td style="width: 150px; text-align: right; padding: 4px;">Kembalian</td>
          <td style="width: 6px; text-align: right; padding: 4px;">:</td>
          <td style="width: 90px; text-align: right; font-weight: bold; padding: 4px;">
            {{ $isMhsNew ? 0 : number_format($logPendaftaran->logBilling->total_bayar - $logPendaftaran->logBilling->pembayaran_bersih < 0 ?? 0) }}
          </td>
      </tr>
  </table>

  @if (count($logPendaftaran->logBillingBayar) > 0)
  <table cellpadding="0" cellspacing="0" border="1" style="margin-top:20px;">
    <tr>
      <td style="width: 20px;text-align: center; font-weight: bold; padding: 4px;">No</td>
      <td style="width: 210px;text-align: center; font-weight: bold; padding: 4px;">Tanggal Pembayaran</td>
      <td style="width: 305px;text-align: center; font-weight: bold; padding: 4px;">Kasir Penerima</td>
      <td style="width: 80px;text-align: center; font-weight: bold; padding: 4px;">Total Pembayaran</td>
    </tr>
    @php
    $subTotal = 0;
    @endphp
    @foreach($logPendaftaran->logBillingBayar as $dataBayar)
    <tr>
      <td style="width: 20px; text-align: center; padding: 5px;">{{ $loop->iteration }}</td>
      <td style="width: 210px; padding: 5px; text-align: center;">{{ Carbon\Carbon::create(date('Y-m-d', strtotime($dataBayar->pembayaran_tanggal)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
      <td style="width: 305px; text-align: left; padding: 5px;">{{ ($dataBayar->user_id != null) ? $dataBayar->karyawan->name : $logPendaftaran->logBilling->karyawan->name }}</td>
      <td style="width: 80px; text-align: right; padding: 5px;">{{ $isMhsNew ? 0 : number_format($dataBayar->pembayaran_tunai + $dataBayar->pembayaran_debit_nominal) }}</td>
    </tr>
    @php
    $subTotal = $subTotal + $dataBayar->pembayaran_tunai + $dataBayar->pembayaran_debit_nominal;
    @endphp
    @endforeach
    <tr>
      <td colspan="3" style="text-align: center; font-weight: bold; padding: 5px;">SubTotal </td>
      <td style="text-align: right; font-weight: bold; padding: 5px;">{{ $isMhsNew ? 0 : number_format($subTotal) }}</td>
    </tr>
  </table>
  @endif

  <page_footer>
    <table>
      <tr>
        <td>
          <p>Dicetak tanggal: {{ date('d-m-Y') }}, Oleh:  {{ Auth()->user()->name }}</p>
        </td>
        <td style="width: 310px;"></td>
        <td style="text-align: right;">
          <p>Halaman [[page_cu]] Dari [[page_nb]]</p>
        </td>
      </tr>
    </table>
  </page_footer>
</page>

