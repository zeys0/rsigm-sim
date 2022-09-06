<?php


namespace App\Services;

use App\Http\Traits\AplicaresTraits;
use App\Repositories\BpjsVclaimRepository;
use GuzzleHttp\Psr7\Request;
use PhpParser\Node\Stmt\Return_;

class AplicaresService
{

    protected $generatesignature;

    public function getData()
    {
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://apijkn.bpjs-kesehatan.go.id/aplicaresws/rest/ref/kelas/",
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

        $res = json_decode($response);
        $data = $res->response->list;

        return $data;
    }

    public function getDatatt()
    {
        $consid    = "13408";
        $secretKey = "8qQ879FE35";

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
        /**
          Sending record to API Aplicares (for INSERT)
         */

        curl_setopt($ch, CURLOPT_URL, "https://apijkn.bpjs-kesehatan.go.id/aplicaresws/rest/bed/read/0173R043/1/20");
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $content = curl_exec($ch);
        $err     = curl_error($ch);

        print_r($err);
        // print_r($content);
        $dataa = json_decode($content);
        // close cURL resource, and free up system resources
        curl_close($ch);

        $obj =[
            // 'data'=>$content,
            // 'code'=>$dataa->metadata->code,
            'response'=>$dataa->response->list,
        ];



        return json_decode(json_encode($obj)) ;
    }
    public function generateSignature()
    {
        $consid    = "3833";
        $secretKey = "5fYBAB8B02";

        // Computes the timestamp
        date_default_timezone_set('UTC');
        $tStamp = strval(time() - strtotime('1970-01-01 00:00:00'));
        // Computes the signature by hashing the salt with the secret key as the key
        $signature = hash_hmac('sha256', $consid . "&" . $tStamp, $secretKey, true);
        // base64 encode…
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
        // base64 encode�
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

          // DEV
        // $consid    = "3833";
        // $secretKey = "5fYBAB8B02";

        // PROD
        $consid    = "13408";
        $secretKey = "8qQ879FE35";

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
        /**
          Sending record to API Aplicares (for INSERT)
         */
        $dataEncode = json_encode($data);
        // curl_setopt($ch, CURLOPT_URL, "https://dvlp.bpjs-kesehatan.go.id:8888/aplicaresws/rest/bed/create/0173R043");
        curl_setopt($ch, CURLOPT_URL, "https://apijkn.bpjs-kesehatan.go.id/aplicaresws/rest/bed/create/0173R043");
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataEncode);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $content = curl_exec($ch);
        $err     = curl_error($ch);

        print_r($err);
        // print_r($content);
        $dataa = json_decode($content);
        // close cURL resource, and free up system resources
        curl_close($ch);

        $obj =[
            'data'=>$content,
            'code'=>$dataa->metadata->code,
        ];



        return $obj;
    }
    public function updateAplicares($data)
    {
         // DEV
        // $consid    = "3833";
        // $secretKey = "5fYBAB8B02";

        // PROD
        $consid    = "13408";
        $secretKey = "8qQ879FE35";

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
        /**
          Sending record to API Aplicares (for INSERT)
         */
        $dataEncode = json_encode($data);
        // curl_setopt($ch, CURLOPT_URL, "https://dvlp.bpjs-kesehatan.go.id:8888/aplicaresws/rest/bed/update/0173R043");
        curl_setopt($ch, CURLOPT_URL, "https://apijkn.bpjs-kesehatan.go.id/aplicaresws/rest/bed/update/0173R043");
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataEncode);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $content = curl_exec($ch);
        $err     = curl_error($ch);

        print_r($err);
        // print_r($content);
        $dataa = json_decode($content);
        // close cURL resource, and free up system resources
        curl_close($ch);

        $obj =[
            'data'=>$content,
            'code'=>$dataa->metadata->code,
        ];



        return $obj;
    }
    public function deleteAplicares($data)
    {
        // DEV
        // $consid    = "3833";
        // $secretKey = "5fYBAB8B02";

        // PROD
        $consid    = "13408";
        $secretKey = "8qQ879FE35";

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
        /**
          Sending record to API Aplicares (for INSERT)
         */
        $dataEncode = json_encode($data);
        // curl_setopt($ch, CURLOPT_URL, "https://dvlp.bpjs-kesehatan.go.id:8888/aplicaresws/rest/bed/delete/0173R043");
        curl_setopt($ch, CURLOPT_URL, "https://apijkn.bpjs-kesehatan.go.id/aplicaresws/rest/bed/delete/0173R043");
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataEncode);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $content = curl_exec($ch);
        $err     = curl_error($ch);

        print_r($err);
        // print_r($content);
        $dataa = json_decode($content);
        // close cURL resource, and free up system resources
        curl_close($ch);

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
