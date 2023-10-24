<?php

namespace App\Http\Controllers;

use App\Location;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class SatuSehatLokasiController extends Controller
{
    // public function token()
    // {
    //     $token = SatuSehatToken::where('environment', getenv('SATUSEHAT_ENV'))->orderBy('created_at', 'desc')
    //         ->where('created_at', '>', now()->subMinutes(50))->first();

    //     if ($token) {
    //         return $token->token;
    //     }

    //     $client = new Client();

    //     $headers = [
    //         'Content-Type' => 'application/x-www-form-urlencoded',
    //     ];
    //     $options = [
    //         'form_params' => [
    //             'client_id' => '3Zq4ZUiA7x7l7Hf1I7CdyxlEmlX1a8ZXMasCdsNhLcAnCizA',
    //             'client_secret' => 'GXQHu6lZLSM9VPXrOeExVIpJNE75VpQ17eaSpZEttdOdpA4j8YtHBFA8zDGfC6tP',
    //         ],
    //     ];

    //     // Create session
    //     $url = 'https://api-satusehat-dev.dto.kemkes.go.id/oauth2/v1'.'/accesstoken?grant_type=client_credentials';
    //     $request = new \GuzzleHttp\Psr7\Request('POST', $url, $headers);

    //     try {
    //         $res = $client->sendAsync($request, $options)->wait();
    //         $contents = json_decode($res->getBody()->getContents());

    //         if (isset($contents->access_token)) {
    //             SatusehatToken::create([
    //                 'environment' => getenv('SATUSEHAT_ENV'),
    //                 'token' => $contents->access_token,
    //             ]);

    //             return $contents->access_token;
    //         } else {
    //             return null;
    //         }
    //     } catch (ClientException $e) {
    //         $res = json_decode($e->getResponse()->getBody()->getContents());
    //         $issue_information = $res->issue[0]->details->text;

    //         return $issue_information;
    //     }
    // }


    public function getById()
    {
    $access_token = $this->token();

    $client = new Client();
    $headers = [
        'Authorization' => 'Bearer ' . $access_token,
    ];

    $url = getenv('BASE_URL') . '/' . 'Location' . '/' . 'cd44f2ea-b185-4dec-b650-2d82ad33e401';
    $request = new Request('GET', $url, $headers);

    try {
        $res = $client->send($request);
        $statusCode = $res->getStatusCode();
        $response = json_decode($res->getBody()->getContents());
        if ($response->resourceType == 'OperationOutcome') {
            $id = 'Error ' . $statusCode;
        }

        return [$statusCode, $response];
    } catch (\GuzzleHttp\Exception\ClientException $e) {
        $statusCode = $e->getResponse()->getStatusCode();
        $res = json_decode($e->getResponse()->getBody()->getContents());

        return [$statusCode, $res];
    }
}

    // public function createLocation()
    // {
    //     $requestBody = [
    //         "resourceType" => "Location",
    //         "status"    => "active",
    //         "name"  =>  "Ruang A3 Rawat Jalan",
    //         "physicalType"  => {
    //             "coding" => [
    //                 {
    //                     "system": "http://terminology.hl7.org/CodeSystem/location-physical-type",
    //                     "code": "ro",
    //                     "display": "Room"
    //                 }
    //             ]
    //         },
    //         "managingOrganization" => {
    //             "reference" => "Organization/33b5f5a7-e54e-4496-abf5-04b68a39a84e"
    //         }
    //     ];
    // }

    public function index()
    {
        return view('pages.satu_sehat_lokasi.data_lokasi');
    }

    public function getData(Request $req)
    {
        $location = Location::get();

        return DataTables::of($location)
        ->addColumn(
            'action',
            function($data){
                return '<div class="btn-group">
                    <button id="btn-ubah" class="btn btn-xs btn-warning"
                    data-id="'       . $data->id           . '"
                    data-name="'     . $data->name   . '"
                    data-status="'    . $data->status   . '"
                    data-desc="'   . $data->description   . '"
                    ><i class="icon-note"></i></button>
                </div>';
            }
        )
        ->addIndexColumn()
            ->make(true);
    }
}
