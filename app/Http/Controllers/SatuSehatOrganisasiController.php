<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\SatuSehatOrganisasi;
use App\Services\SatuSehatOrganisasiService;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use App\Http\Traits\SatuSehatTraits;

class SatuSehatOrganisasiController extends Controller
{
    use SatuSehatTraits;

    public function index()
    {
        $id = '33b5f5a7-e54e-4496-abf5-04b68a39a84e';
        $body = '';
        // $getData = $this->requestGetSatuSehat('Organization/'.$id, '');
        $postData = $this->requestPostSatuSehat('Organization', $body);

        // dd($getData);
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
                'internalCode' => 'required',
                'reference' => 'required',
                'type' => 'required',
            ],
            [
                'name.required' => 'Nama wajib diisi',
                'internalCode.required' => 'Kode internal wajib diisi',
                'reference.required' => 'Id Referensi wajib diisi',
                'type.required' => 'Tipe organisasi wajib diisi',
            ]
        );

        if ($validator->fails()) {
            return $res = [
                'status' => false,
                'title' => $validator->getMessageBag()->first(),
            ];
        }

        $res = $satuSehatOrganisasiService->create($request);
        return response()->json($res);
    }

    public function data()
    {
        $dataOrganisasi = SatuSehatOrganisasi::get();
        // dd($dataOrganisasi);
        return Datatables::of($dataOrganisasi)
            ->addColumn(
                'action',
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning"
                                    data-id="'      . $data->id      . '"
                                    data-name="'    . $data->nama    . '"
                                    data-internalcode="'    . $data->kode_internal    . '"
                                    data-reference="'    . $data->referensi_id    . '"
                                    data-phone="'    . $data->telepon    . '"
                                    data-email="'    . $data->email    . '"
                                    data-website="'    . $data->website    . '"
                                    data-type="'    . $data->tipe    . '"
                                    ><i class="icon-note"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function update(Request $request, SatuSehatOrganisasiService $satuSehatOrganisasiService)
    {
        // dd($request);
        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required',
                'internalCode' => 'required',
                'reference' => 'required',
                'type' => 'required',
            ],
            [
                'name.required' => 'Nama wajib diisi',
                'internalCode.required' => 'Kode internal wajib diisi',
                'reference.required' => 'Id Referensi wajib diisi',
                'type.required' => 'Tipe organisasi wajib diisi',
            ]
        );

        if ($validator->fails()) {
            return $res = [
                'status' => false,
                'title' => $validator->getMessageBag()->first(),
            ];
        }

        $res = $satuSehatOrganisasiService->update($request);
        return response()->json($res);
    }
}
