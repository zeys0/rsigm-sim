<?php


namespace App\Services;

use Illuminate\Support\Facades\Log;

class AplicaresService
{

    protected $generatesignature;

    public function getData()
    {
        $curl = curl_init();
        $baseUrl = config('bpjs.aplicare_url');
        curl_setopt_array($curl, array(
            CURLOPT_URL => $baseUrl . "rest/ref/kelas/",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_2,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                "cache-control: no-cache"
            ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($response==false) {
            return $err;
        }

        $res = json_decode($response);
        $data = $res->response->list;

        return $data;
    }

    public function getDatatt()
    {
        $consid = config('bpjs.cons_id');
        $secretKey = config('bpjs.cons_pwd');
        $kodePpk = config('bpjs.kode_pk');
        $baseUrl = config('bpjs.aplicare_url');
        date_default_timezone_set('UTC');
        $tStamp = strval(time() - strtotime('1970-01-01 00:00:00'));
        $signature = hash_hmac('sha256', $consid . "&" . $tStamp, $secretKey, true);
        $encodedSignature = base64_encode($signature);

        $ch = curl_init();
        $headers = array(
            'X-cons-id: ' . $consid . '',
            'X-timestamp:' . $tStamp,
            'X-signature: ' . $encodedSignature . '',
            'Content-Type: Application/JSON',
            'Accept: Application/JSON'
        );

        curl_setopt($ch, CURLOPT_URL, $baseUrl . "rest/bed/read/" . $kodePpk . "/1/100");
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $content = curl_exec($ch);
        $err = curl_error($ch);

        $response = json_decode($content);
        curl_close($ch);

        if ($response == false) {
            dd($err);
        }

        $obj =[
            'response'=>$response->response->list,
        ];



        return json_decode(json_encode($obj)) ;
    }
    public function generateSignature()
    {
        $consid = config('bpjs.cons_id');
        $secretKey = config('bpjs.cons_pwd');

        date_default_timezone_set('UTC');
        $tStamp = strval(time() - strtotime('1970-01-01 00:00:00'));
        $signature = hash_hmac('sha256', $consid . "&" . $tStamp, $secretKey, true);
        $encodedSignature = base64_encode($signature);

        $datasign = [
            "consid" => $consid,
            "xtimestamp" => $tStamp,
            "signature" => $encodedSignature
        ];

        return $datasign;
    }

    private function createSign($tStamp, $dataPar)
    {
        $data = $dataPar;
        $secretKey = env('BPJS_CONS_PWD');
        $signature = hash_hmac('sha256', $data . "&" . $tStamp, $secretKey, true);
        $encodedSignature = base64_encode($signature);
        return $encodedSignature;
    }

    private function craeteTimestamp()
    {
        date_default_timezone_set('UTC');
        $tStamp = strval(time() - strtotime('1970-01-01 00:00:00'));
        return $tStamp;
    }

    public function createAplicares($data)
    {
        $consid = config('bpjs.cons_id');
        $secretKey = config('bpjs.cons_pwd');
        $kodePpk = config('bpjs.kode_pk');
        $baseUrl = config('bpjs.aplicare_url');

        // Computes the timestamp
        date_default_timezone_set('UTC');
        $tStamp = strval(time() - strtotime('1970-01-01 00:00:00'));
        // Computes the signature by hashing the salt with the secret key as the key
        $signature = hash_hmac('sha256', $consid . "&" . $tStamp, $secretKey, true);
        // base64 encode…
        $encodedSignature = base64_encode($signature);

        $ch = curl_init();
        $headers = array(
            'X-cons-id: ' . $consid . '',
            'X-timestamp:' . $tStamp,
            'X-signature: ' . $encodedSignature . '',
            'Content-Type: Application/JSON',
            'Accept: Application/JSON'
        );

        $dataEncode = json_encode($data);
        curl_setopt($ch, CURLOPT_URL, $baseUrl . "rest/bed/create/" . $kodePpk);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataEncode);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $content = curl_exec($ch);
        $err     = curl_error($ch);

        print_r($err);
        $dataa = json_decode($content);

        curl_close($ch);
        dd($dataa);

        $obj =[
            'data'=>$content,
            'code'=>$dataa->metadata->code,
        ];



        return $obj;
    }
    public function updateAplicares($data)
    {
        $consid = config('bpjs.cons_id');
        $secretKey = config('bpjs.cons_pwd');
        $kodePpk = config('bpjs.kode_pk');
        $baseUrl = config('bpjs.aplicare_url');

        date_default_timezone_set('UTC');
        $tStamp = strval(time() - strtotime('1970-01-01 00:00:00'));
        $signature = hash_hmac('sha256', $consid . "&" . $tStamp, $secretKey, true);
        $encodedSignature = base64_encode($signature);

        Log::info('data update : ' . json_encode($data));

        $ch = curl_init();
        $headers = array(
            'X-cons-id: ' . $consid . '',
            'X-timestamp:' . $tStamp,
            'X-signature: ' . $encodedSignature . '',
            'Content-Type: Application/JSON',
            'Accept: Application/JSON'
        );
        $url = $baseUrl . "rest/bed/update/" . $kodePpk;
        $dataEncode = json_encode($data);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataEncode);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $err = curl_error($ch);

        // Success
        // {
        //     "metadata" : {
        //         "code" : 1,
        //         "message" : "Data berhasil diupdate."
        //     }
        // }

        // Error
        // "OpenSSL SSL_read: Connection reset by peer, errno 104"

        if ($response == false) {
            dd($err);
        }

        $result = json_decode($response);
        curl_close($ch);

        $obj =[
            'data' => $response,
            'code' => $result->metadata->code,
        ];
        return $obj;
    }

    public function deleteAplicares($data)
    {
        $consid = config('bpjs.cons_id');
        $secretKey = config('bpjs.cons_pwd');
        $kodePpk = config('bpjs.kode_pk');
        $baseUrl = config('bpjs.aplicare_url');

        date_default_timezone_set('UTC');
        $tStamp = strval(time() - strtotime('1970-01-01 00:00:00'));
        $signature = hash_hmac('sha256', $consid . "&" . $tStamp, $secretKey, true);
        $encodedSignature = base64_encode($signature);

        $ch = curl_init();
        $headers = array(
            'X-cons-id: ' . $consid . '',
            'X-timestamp:' . $tStamp,
            'X-signature: ' . $encodedSignature . '',
            'Content-Type: Application/JSON',
            'Accept: Application/JSON'
        );

        $dataEncode = json_encode($data);
        curl_setopt($ch, CURLOPT_URL, $baseUrl . "rest/bed/delete/" . $kodePpk);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataEncode);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $content = curl_exec($ch);
        $err = curl_error($ch);

        if ($content == false) {
            dd($err);
        }

        $dataa = json_decode($content);
        curl_close($ch);
        Log::info('data delete : ' . json_encode($dataa));

        $obj =[
            'data'=>$content,
            'code'=>$dataa->metadata->code,
            'datareq'=>$data,
        ];

        return $data;
    }

    public function multi_in_array($needle, $haystack, $key, $keyReturn) {
        foreach ($haystack as $h) {
            if (array_key_exists($key, $h) && $h->$key==$needle) {
                return $h->$keyReturn;
            }
        }
        return false;
    }
}
