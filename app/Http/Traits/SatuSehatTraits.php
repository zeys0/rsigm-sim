<?php

namespace App\Http\Traits;

trait SatuSehatTraits
{
    public function requestAuthSatuSehat()
    {
        try{
            $url = config('satusehat.oauth').'/'.'accesstoken?grant_type=client_credentials';
            $client_id = config('satusehat.client_id');
            $client_secret = config('satusehat.client_secret');
            // $url = 'https://api-satusehat-dev.dto.kemkes.go.id/oauth2/v1/accesstoken?grant_type=client_credentials';
            // $client_id = '3Zq4ZUiA7x7l7Hf1I7CdyxlEmlX1a8ZXMasCdsNhLcAnCizA';
            // $client_secret = 'GXQHu6lZLSM9VPXrOeExVIpJNE75VpQ17eaSpZEttdOdpA4j8YtHBFA8zDGfC6tP';

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => 'client_id='.$client_id.'&client_secret='.$client_secret,
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/x-www-form-urlencoded'
                ),
            ));

            $response = curl_exec($curl);
            curl_close($curl);

            return json_decode($response);
        } catch (\Exception $e) {
            $statusError['flag'] = 'RSUD Middleware Webservice';
            $statusError['result'] = 'Communication Errors With Satu Sehat Webservice';
            $statusError['data'] = $e;
            return response()->json($statusError, 400);
        }
    }

    public function requestPostSatuSehat($suburl, $request)
    {
        try {
            $body = json_encode($request);
            $url = config('satusehat.base_url');
            $auth = $this->requestAuthSatuSehat();
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => $url.'/'.$suburl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => $body,

                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Authorization: Bearer '.$auth->access_token
                ),
            ));

            $response = curl_exec($curl);
            curl_close($curl);
            return json_decode($response);
        } catch (\Exception $e) {
            $statusError['flag'] = 'Middleware Webservice';
            $statusError['result'] = 'Communication Errors With Satu Sehat Webservice';
            $statusError['data'] = $e;
            return response()->json($statusError, 400);
        }

    }

    public function requestGetSatuSehat($suburl, $params)
    {
        try {
            $url = config('satusehat.base_url');
            $auth = $this->requestAuthSatuSehat();
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $url.'/'.$suburl.'?'.$params,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Authorization: Bearer '.$auth->access_token
                ),
            ));

            $response = curl_exec($curl);
            curl_close($curl);
            return json_decode($response);

        } catch (\Exception $e) {
            $statusError['flag'] = 'Middleware Webservice';
            $statusError['result'] = 'Communication Errors With Satu Sehat Webservice';
            $statusError['data'] = $e;
            return response()->json($statusError, 400);
        }
    }

    public function requestUpdateSatuSehat($suburl, $request, $id)
    {
        try {
            $body = json_encode($request);
            $url = config('satusehat.base_url');
            $auth = $this->requestAuthSatuSehat();
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => $url.$suburl.'/'.$id,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'PUT',
                CURLOPT_POSTFIELDS => $body,

                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Authorization: Bearer '.$auth->access_token
                ),
            ));

            $response = curl_exec($curl);
            curl_close($curl);

            return json_decode($response);
        } catch (\Exception $e) {
            $statusError['flag'] = 'Middleware Webservice';
            $statusError['result'] = 'Communication Errors With Satu Sehat Webservice';
            $statusError['data'] = $e;
            return response()->json($statusError, 400);
        }

    }


    public function requestPostLocationSatuSehat($body, $display)
    {
        $url = config('satusehat.base_url');
        $auth = $this->requestAuthSatuSehat();
        $curl = curl_init();
        $postData = array(
            "resourceType"  => "Location",
            "status" =>  $body['status'],
            "name" =>  $body['nama'],
            "description" => $body['desc'],
            "physicalType" => array(
                "coding" => array(
                    array(
                        "system" => "http://terminology.hl7.org/CodeSystem/location-physical-type",
                        "code" => $body['type'],
                        "display" => $display,
                    )
                ),
            ),
            "managingOrganization" => array(
                "reference" => $body['reference']
            )
        );

        $postDataJson = json_encode($postData);

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url.'/'.'Location',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $postDataJson,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer '.$auth->access_token
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        return json_decode($response);

    }

    public function requestGetLocationSatuSehat($suburl, $params)
    {
        try {
            $url = config('satusehat.base_url');
            $auth = $this->requestAuthSatuSehat();
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $url.'/'.$suburl.'?'.$params,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_HTTPHEADER => array(
                    'Authorization: Bearer '.$auth->access_token
                ),
            ));
            $response = curl_exec($curl);
            curl_close($curl);
            return json_decode($response);

        } catch (\Exception $e) {
            $statusError['flag'] = 'RSUD Middleware Webservice';
            $statusError['result'] = 'Communication Errors With Satu Sehat Webservice';
            $statusError['data'] = $e->getMessage();
            return response()->json($statusError, 400);
        }
    }

    public function requestPutLocationSatuSehat($body, $display)
    {
        $url = config('satusehat.base_url');
        $auth = $this->requestAuthSatuSehat();
        $curl = curl_init();

        $postData = array(
            "resourceType"  => "Location",
            "id" => $body['id'],
            "status" =>  $body['status'],
            "name" =>  $body['nama'],
            "description" => $body['desc'],
            "physicalType" => array(
                "coding" => array(
                    array(
                        "system" => "http://terminology.hl7.org/CodeSystem/location-physical-type",
                        "code" => $body['type'],
                        "display" => $display,
                    )
                ),
            ),
            "managingOrganization" => array(
                "reference" => $body['reference']
            )
        );

        $postDataJson = json_encode($postData);

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url.'/'.'Location'.'/'.$body['id'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_POSTFIELDS => $postDataJson,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer '.$auth->access_token
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
        return json_decode($response);

    }

    public function retryService($uuid)
    {
        // retry
        $url = config('satusehat.service');
        $data = json_encode(array('uuid' => $uuid));
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,// your preferred url
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => array(
                // Set here requred headers
                "content-type: application/json",
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        return json_decode($response);
    }

}
