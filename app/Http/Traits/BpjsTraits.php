<?php

namespace App\Http\Traits;

trait BpjsTraits
{
    public function requestGetBpjs($suburl)
    {
        try{
            $url = config('bpjs.base_url') . $suburl;
            $xTimestamp = $this->craeteTimestamp();
            $res = $this->httpRequestGet($url);
            return $this->responseDataBpjs(json_decode($res), $xTimestamp);
        } catch (\Exception $e) {
            $statusError['flag'] = 'RSUD Middleware Webservice';
            $statusError['result'] = 'Communication Errors With BPJS Kesehatan Webservice';
            $statusError['data'] = $e;
            return response()->json($statusError, 400);
        }
    }

    public function requestPostBpjsICare($suburl, $request)
    {
        try{
            $xTimestamp = $this->craeteTimestamp();
            $ch = curl_init();
            $body = json_encode($request);
            curl_setopt($ch, CURLOPT_URL, $suburl);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.13) Gecko/20080311 Firefox/2.0.0.13');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                [
                    'Content-Type: Application/json',
                    'Accept: application/json',
                    'X-cons-id:' . config('bpjs.cons_id'),
                    'X-timestamp:' . $xTimestamp,
                    'X-signature:' . $this->createSign($xTimestamp, config('bpjs.cons_id')),
                    'user_key:' .config('bpjs.user_key')
                ]
            );
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
            $output = curl_exec($ch);
            curl_close($ch);
            return $this->responseDataBpjs(json_decode($output), $xTimestamp);
        } catch (\Exception $e) {
            $statusError['flag'] = 'RSUD Middleware Webservice';
            $statusError['result'] = 'Communication Errors With BPJS Kesehatan Webservice';
            $statusError['data'] = $e;
            return response()->json($statusError, 400);
        }
    }

    public function requestPostBpjs($suburl, $request)
    {
        try{
            $xTimestamp = $this->craeteTimestamp();
            $ch = curl_init();
            $body = json_encode($request);
            curl_setopt($ch, CURLOPT_URL, config('bpjs.base_url').$suburl);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.13) Gecko/20080311 Firefox/2.0.0.13');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                [
                    'Content-Type: Application/x-www-form-urlencoded',
                    'Accept: application/json',
                    'X-cons-id:' . config('bpjs.cons_id'),
                    'X-timestamp:' . $xTimestamp,
                    'X-signature:' . $this->createSign($xTimestamp, config('bpjs.cons_id')),
                    'user_key:' .config('bpjs.user_key')
                ]
            );
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
            $output = curl_exec($ch);
            curl_close($ch);
            return $this->responseDataBpjs(json_decode($output), $xTimestamp);
        } catch (\Exception $e) {
            $statusError['flag'] = 'RSUD Middleware Webservice';
            $statusError['result'] = 'Communication Errors With BPJS Kesehatan Webservice';
            $statusError['data'] = $e;
            return response()->json($statusError, 400);
        }
    }

    public function requestPutBpjs($suburl, $request)
    {
        try{
            $xTimestamp = $this->craeteTimestamp();
            $ch = curl_init();
            $body = json_encode($request);
            curl_setopt($ch, CURLOPT_URL, config('bpjs.base_url').$suburl);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.13) Gecko/20080311 Firefox/2.0.0.13');
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                [
                    'Content-Type: Application/x-www-form-urlencoded',
                    'Accept: application/json',
                    'X-HTTP-Method-Override: PUT',
                    'X-cons-id:' . config('bpjs.cons_id'),
                    'X-timestamp:' . $xTimestamp,
                    'X-signature:' . $this->createSign($xTimestamp, config('bpjs.cons_id')),
                    'user_key:' .config('bpjs.user_key')
                ]
            );
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
            $output = curl_exec($ch);
            curl_close($ch);
            return $this->responseDataBpjs(json_decode($output), $xTimestamp);
        } catch (\Exception $e) {
            $statusError['flag'] = 'RSUD Middleware Webservice';
            $statusError['result'] = 'Communication Errors With BPJS Kesehatan Webservice';
            $statusError['data'] = $e;
            return response()->json($statusError, 400);
        }
    }

    public function requestDeleteBpjs($suburl, $request)
    {
        try{
            $xTimestamp = $this->craeteTimestamp();
            $ch = curl_init();
            $body = json_encode($request);
            curl_setopt($ch, CURLOPT_URL, config('bpjs.base_url').$suburl);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.13) Gecko/20080311 Firefox/2.0.0.13');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                [
                    'Content-Type: Application/x-www-form-urlencoded',
                    'Accept: application/json',
                    'X-cons-id:' . config('bpjs.cons_id'),
                    'X-timestamp:' . $xTimestamp,
                    'X-signature:' . $this->createSign($xTimestamp, config('bpjs.cons_id')),
                    'user_key:' .config('bpjs.user_key')
                ]
            );
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
            $output = curl_exec($ch);
            curl_close($ch);
            return $this->responseDataBpjs(json_decode($output), $xTimestamp);
        } catch (\Exception $e) {
            $statusError['flag'] = 'RSUD Middleware Webservice';
            $statusError['result'] = 'Communication Errors With BPJS Kesehatan Webservice';
            $statusError['data'] = $e;
            return response()->json($statusError, 400);
        }
    }

    private function responseDataBpjs($res, $xTimestamp)
    {
        $statusResponse['flag']     = 'BPJS Kesehatan Webservice';
        $statusResponse['code']     = $res->metaData->code;
        $statusResponse['message']  = $res->metaData->message;
        $statusResponse['data']     = ($res->response == null) ? $res->response  : $this->decodeResponse($res->response, $this->createKeyForDecode($xTimestamp));
        return $statusResponse;
    }

    private function craeteTimestamp()
    {
        date_default_timezone_set('UTC');
        $tStamp = strval(time()-strtotime('1970-01-01 00:00:00'));
        return $tStamp;
    }

    private function createSign($tStamp, $dataPar)
    {
        $data = $dataPar;
        $secretKey = config('bpjs.cons_pwd');

        $signature = hash_hmac('sha256', $data."&".$tStamp, $secretKey, true);
        // base64 encode�
        $encodedSignature = base64_encode($signature);
        return $encodedSignature;
    }

    private function createKeyForDecode($tStamp)
    {
        $consid = config('bpjs.cons_id');
        $conspwd = config('bpjs.cons_pwd');
        return $consid.$conspwd.$tStamp;
    }

    private function decodeResponse($value, $key)
    {
        $data = $this->stringDecrypt($key, $value);
        $data = $this->decompress($data);
        return json_decode($data, true);
    }

    private function stringDecrypt($key, $string)
    {
        $encrypt_method = 'AES-256-CBC';
        $key_hash = hex2bin(hash('sha256', $key));
        $iv = substr(hex2bin(hash('sha256', $key)), 0, 16);
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key_hash, OPENSSL_RAW_DATA, $iv);
        return $output;
    }

    private function decompress($string){
        return \LZCompressor\LZString::decompressFromEncodedURIComponent($string);
    }

    private function httpRequestGet($url)
    {
        try{
            $xTimestamp = $this->craeteTimestamp();
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.13) Gecko/20080311 Firefox/2.0.0.13');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                [
                    'Content-Type: application/json',
                    'Accept: application/json',
                    'X-cons-id:' . config('bpjs.cons_id'),
                    'X-timestamp:' . $xTimestamp,
                    'X-signature:' . $this->createSign($xTimestamp, config('bpjs.cons_id')),
                    'user_key:' .config('bpjs.user_key')
                ]
            );
            $output = curl_exec($ch);

            if ($output === false) {
                throw new \Exception(curl_error($ch), curl_errno($ch));
            }

            curl_close($ch);
            return $output;
        } catch (\Exception $e){
            $statusError['flag'] = 'RSUD Middleware Webservice';
            $statusError['result'] = 'Communication Errors With BPJS Kesehatan Webservice';
            $statusError['data'] = $e->getMessage();
            return response()->json($statusError, 400);
        }
    }

    private function checkIgnature()
    {
        $xTimestamp = $this->craeteTimestamp();
        $output = [
            'Content-Type: application/json',
            'Accept: application/json',
            'X-cons-id:' . config('bpjs.cons_id'),
            'X-timestamp:' . $xTimestamp,
            'X-signature:' . $this->createSign($xTimestamp, config('bpjs.cons_id')),
            'user_key:' .config('bpjs.user_key')
        ];
        return $output;
    }
}
