<?php

namespace App\Http\Traits;

trait SatuSehatTraits
{
    public function requestAuthSatuSehat()
    {
        try{
            $url = config('satusehat.oauth').'accesstoken?grant_type=client_credentials';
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

    public function requestPostSatuSehat($suburl, $body)
    {
        $url = config('satusehat.base_url');
        $auth = $this->requestAuthSatuSehat();
        dd($url.$suburl);
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => '{{base_url}}/Organization',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>'{
                "resourceType": "Organization",
                "active": true,
                "identifier": [
                    {
                        "use": "official",
                        "system": "http://sys-ids.kemkes.go.id/organization/1000079374",
                        "value": "Pos Imunisasi LUBUK BATANG"
                    }
                ],
                "type": [
                    {
                        "coding": [
                            {
                                "system": "http://terminology.hl7.org/CodeSystem/organization-type",
                                "code": "dept",
                                "display": "Hospital Department"
                            }
                        ]
                    }
                ],
                "name": "Pos Imunisasi",
                "telecom": [
                    {
                        "system": "phone",
                        "value": "+6221-783042654",
                        "use": "work"
                    },
                    {
                        "system": "email",
                        "value": "rs-satusehat@gmail.com",
                        "use": "work"
                    },
                    {
                        "system": "url",
                        "value": "www.rs-satusehat@gmail.com",
                        "use": "work"
                    }
                ],
                "address": [
                    {
                        "use": "work",
                        "type": "both",
                        "line": [
                            "Jalan Jati Asih"
                        ],
                        "city": "Jakarta",
                        "postalCode": "55292",
                        "country": "ID",
                        "extension": [
                            {
                                "url": "https://fhir.kemkes.go.id/r4/StructureDefinition/administrativeCode",
                                "extension": [
                                    {
                                        "url": "province",
                                        "valueCode": "31"
                                    },
                                    {
                                        "url": "city",
                                        "valueCode": "3171"
                                    },
                                    {
                                        "url": "district",
                                        "valueCode": "317101"
                                    },
                                    {
                                        "url": "village",
                                        "valueCode": "31710101"
                                    }
                                ]
                            }
                        ]
                    }
                ],
                "partOf": {
                    "reference": "Organization/10000004"
                }
            }',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer {{token}}'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return json_decode($response);

    }

    public function requestGetSatuSehat($suburl, $params)
    {
        try {
            $url = config('satusehat.base_url');
            $auth = $this->requestAuthSatuSehat();
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $url.$suburl.'?'.$params,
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
            $statusError['data'] = $e;
            return response()->json($statusError, 400);
        }
    }

}
