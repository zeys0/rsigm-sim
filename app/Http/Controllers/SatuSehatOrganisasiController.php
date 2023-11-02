<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\SatuSehatOrganisasi;
use App\Services\SatuSehatOrganisasiService;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use App\Http\Traits\SatuSehatTraits;
use Composer\XdebugHandler\Status;
use Illuminate\Support\Arr;

class SatuSehatOrganisasiController extends Controller
{
    use SatuSehatTraits;

    public function index()
    {
        $typeList = [
            [
                'id' => 0,
                'code' => '',
                'display' => 'Select an option'
            ],
            [
                'id' => 1,
                'code' => 'prov',
                'display' => 'Healthcare Provider'
            ],
            [
                'id' => 2,
                'code' => 'dept',
                'display' => 'Hospital Department'
            ],
            [
                'id' => 3,
                'code' => 'team',
                'display' => 'Organizational Team'
            ],
            [
                'id' => 4,
                'code' => 'govt',
                'display' => 'Government'
            ],
            [
                'id' => 5,
                'code' => 'ins',
                'display' => 'Insurance Company'
            ],
            [
                'id' => 6,
                'code' => 'pay',
                'display' => 'Payer'
            ],
            [
                'id' => 7,
                'code' => 'edu',
                'display' => 'Educational Institute'
            ],
            [
                'id' => 8,
                'code' => 'reli',
                'display' => 'Religious Institution'
            ],
            [
                'id' => 9,
                'code' => 'crs',
                'display' => 'Clinical Research Sponsor'
            ],
            [
                'id' => 10,
                'code' => 'cg',
                'display' => 'Community Group'
            ],
            [
                'id' => 11,
                'code' => 'bus',
                'display' => 'Non-Healthcare Business or Corporation'
            ],
            [
                'id' => 12,
                'code' => 'other',
                'display' => 'Other'
            ],
        ];
        return view('pages.satusehat.form_organisasi', compact('typeList'));
    }

    public function store(Request $request, SatuSehatOrganisasiService $satuSehatOrganisasiService)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required',
                'reference' => 'required',
                'type' => 'required',
                'status' => 'required',
            ],
            [
                'name.required' => 'Nama wajib diisi',
                'reference.required' => 'Id Referensi wajib diisi',
                'type.required' => 'Tipe organisasi wajib diisi',
                'status.required' => 'Status organisasi wajib diisi',
            ]
        );

        if ($validator->fails()) {
            return $res = [
                'status' => false,
                'title' => $validator->getMessageBag()->first(),
            ];
        }

        switch($request->type) {
            case('prov'):
                $display = 'Healthcare Provider';
                break;
            case('dept'):
                $display = 'Hospital Department';
                break;
            case('team'):
                $display = 'Organizational Team';
                break;
            case('govt'):
                $display = 'Government';
                break;
            case('ins'):
                $display = 'Insurance Company';
                break;
            case('pay'):
                $display = 'Payer';
                break;
            case('edu'):
                $display = 'Educational Institute';
                break;
            case('reli'):
                $display = 'Religious Institution';
                break;
            case('crs'):
                $display = 'Clinical Research Sponsor';
                break;
            case('cg'):
                $display = 'Community Group';
                break;
            case('bus'):
                $display = 'Non-Healthcare Business or Corporation';
                break;
            default:
                $display = 'Other';
        }

        $status = ($request->status === 'active') ? true : false;

        $requestBody = array(
            "resourceType" => "Organization",
            "active" => $status,
            "type" => array(
                array(
                    "coding" => array(
                        array(
                            "system" => "http://terminology.hl7.org/CodeSystem/organization-type",
                            "code" => $request->type,
                            "display" => $display
                        )
                    )
                )
            ),
            "name" => $request->name,
            "partOf" => array(
                "reference" => "Organization/".$request->reference
            )
        );
        $postData = $this->requestPostSatuSehat('Organization', $requestBody);
        $id_organisasi = $postData->id;

        $res = $satuSehatOrganisasiService->create($request, $id_organisasi);
        return response()->json($res);
    }

    public function data()
    {
        $dataOrganisasi = SatuSehatOrganisasi::get();
        return Datatables::of($dataOrganisasi)
            ->addColumn(
                'action',
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning"
                                    data-id="'      . $data->id      . '"
                                    data-organizationid="'      . $data->organisasi_id      . '"
                                    data-name="'    . $data->nama    . '"
                                    data-reference="'    . $data->referensi_id    . '"
                                    data-type="'    . $data->tipe    . '"
                                    data-status="'    . $data->status    . '"
                                    ><i class="icon-note"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function update(Request $request, SatuSehatOrganisasiService $satuSehatOrganisasiService)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required',
                'reference' => 'required',
                'type' => 'required',
                'status' => 'required',
            ],
            [
                'name.required' => 'Nama wajib diisi',
                'reference.required' => 'Id Referensi wajib diisi',
                'type.required' => 'Tipe organisasi wajib diisi',
                'status.required' => 'Status organisasi wajib diisi',
            ]
        );

        if ($validator->fails()) {
            return $res = [
                'status' => false,
                'title' => $validator->getMessageBag()->first(),
            ];
        }

        switch($request->type) {
            case('prov'):
                $display = 'Healthcare Provider';
                break;
            case('dept'):
                $display = 'Hospital Department';
                break;
            case('team'):
                $display = 'Organizational Team';
                break;
            case('govt'):
                $display = 'Government';
                break;
            case('ins'):
                $display = 'Insurance Company';
                break;
            case('pay'):
                $display = 'Payer';
                break;
            case('edu'):
                $display = 'Educational Institute';
                break;
            case('reli'):
                $display = 'Religious Institution';
                break;
            case('crs'):
                $display = 'Clinical Research Sponsor';
                break;
            case('cg'):
                $display = 'Community Group';
                break;
            case('bus'):
                $display = 'Non-Healthcare Business or Corporation';
                break;
            default:
                $display = 'Other';
        }

        $status = ($request->status === 'active') ? true : false;

        $id_organisasi = $request->organisasi_id;

        $requestBody = array(
            "resourceType" => "Organization",
            "id" => $id_organisasi,
            "active" => $status,
            "type" => array(
                array(
                    "coding" => array(
                        array(
                            "system" => "http://terminology.hl7.org/CodeSystem/organization-type",
                            "code" => $request->type,
                            "display" => $display
                        )
                    )
                )
            ),
            "name" => $request->name,
            "partOf" => array(
                "reference" => "Organization/".$request->reference
            )
        );
        $updateData = $this->requestUpdateSatuSehat('Organization', $requestBody, $id_organisasi);

        $res = $satuSehatOrganisasiService->update($request);
        return response()->json($res);
    }
}
