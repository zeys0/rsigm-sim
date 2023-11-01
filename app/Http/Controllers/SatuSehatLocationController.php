<?php

namespace App\Http\Controllers;

use App\Http\Traits\SatuSehatTraits;
use App\Location;
use App\Services\SatuSehatLocationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class SatuSehatLocationController extends Controller
{
    use SatuSehatTraits;

    public function index()
    {
        // $id = 'cd44f2ea-b185-4dec-b650-2d82ad33e401';
        // $body = '';
        // $getData = $this->requestGetLocationSatuSehat('Location/'.$id, '');
        // $postData = $this->requestPostLocationSatuSehat('Location', $body);


        $typeList = [
            [
                'id' => 0,
                'code' => '',
                'display' => 'Select an option'
            ],
            [
                'id' => 1,
                'code' => 'wi',
                'display' => 'Wing'
            ],
            [
                'id' => 2,
                'code' => 'wa',
                'display' => 'Ward'
            ],
            [
                'id' => 3,
                'code' => 'lvl',
                'display' => 'Level'
            ],
            [
                'id' => 4,
                'code' => 'co',
                'display' => 'Corridor'
            ],
            [
                'id' => 5,
                'code' => 'ro',
                'display' => 'Room'
            ],
            [
                'id' => 6,
                'code' => 'bd',
                'display' => 'Bed'
            ],
            [
                'id' => 7,
                'code' => 've',
                'display' => 'Vehicle'
            ],
            [
                'id' => 8,
                'code' => 'ho',
                'display' => 'House'
            ],
            [
                'id' => 9,
                'code' => 'ca',
                'display' => 'Cabinet'
            ],
            [
                'id' => 10,
                'code' => 'rd',
                'display' => 'Road'
            ],
            [
                'id' => 11,
                'code' => 'area',
                'display' => 'Area'
            ],
            [
                'id' => 12,
                'code' => 'jdn',
                'display' => 'Jurisdiction '
            ],
        ];
        return view('pages.satu_sehat_lokasi.data_lokasi', compact('typeList'));
    }

    public function store(Request $request, SatuSehatLocationService $satuSehatLocationService)
    {
        if ($request->type == 'wi') {
            $display = 'Wing';
        } elseif ($request->type == 'wa') {
            $display = 'Ward';
        } elseif ($request->type == 'lvl') {
            $display = 'Level';
        } elseif ($request->type == 'co') {
            $display = 'Corridor';
        } elseif ($request->type == 'ro') {
            $display = 'Room';
        } elseif ($request->type == 'bd') {
            $display = 'Bed';
        } elseif ($request->type == 've') {
            $display = 'Vehicle';
        } elseif ($request->type == 'ho') {
            $display = 'House';
        } elseif ($request->type == 'ca') {
            $display = 'Cabinet';
        } elseif ($request->type == 'rd') {
            $display = 'Road';
        } elseif ($request->type == 'area') {
            $display = 'Area';
        } elseif ($request->type == 'jdn') {
            $display = 'Jurisdiction';
        }

        $data = $request->all();
        $postData = $this->requestPostLocationSatuSehat($data, $display);
        $validator = Validator::make(
            $request->all(),
            [
                'nama' => 'required',
                'status' => 'required',
                'type' => 'required',
            ],
            [
                'name.required' => 'Nama wajib diisi',
                'status.required' => 'Status wajib diisi',
                'type.required' => 'Tipe Fisik wajib diisi',
            ]
        );

        if ($validator->fails()) {
            return $res = [
                'status' => false,
                'title' => $validator->getMessageBag()->first(),
            ];
        }

        $saveData = array(
            "id" => $postData->id,
            "nama"  => $request->nama,
            "status" => $request->status,
            "description" => $request->desc,
            "code" => $request->type,
            'reference' => $request->reference
        );

        $res = $satuSehatLocationService->create($saveData);
        return response()->json($res);
    }

    public function getData()
    {
        $location = Location::get();
        return DataTables::of($location)
            ->addColumn(
                'action',
                function ($data) {
                    return '<div class="btn-group">
                                <button id="btn-ubah" class="btn btn-xs btn-warning"
                                    data-id="'    . $data->reference_id    . '"
                                    data-name="'    . $data->name    . '"
                                    data-status="'    . $data->status    . '"
                                    data-description="'    . $data->description    . '"
                                    data-type="'    . $data->code    . '"
                                    data-reference="'    . $data->reference    . '"
                                    ><i class="icon-note"></i></button>
                            </div>';
                }
            )
            ->addIndexColumn()
            ->make(true);
    }

    public function update(Request $request, SatuSehatLocationService $satuSehatLocationService)
    {
        if ($request->type == 'wi') {
            $display = 'Wing';
        } elseif ($request->type == 'wa') {
            $display = 'Ward';
        } elseif ($request->type == 'lvl') {
            $display = 'Level';
        } elseif ($request->type == 'co') {
            $display = 'Corridor';
        } elseif ($request->type == 'ro') {
            $display = 'Room';
        } elseif ($request->type == 'bd') {
            $display = 'Bed';
        } elseif ($request->type == 've') {
            $display = 'Vehicle';
        } elseif ($request->type == 'ho') {
            $display = 'House';
        } elseif ($request->type == 'ca') {
            $display = 'Cabinet';
        } elseif ($request->type == 'rd') {
            $display = 'Road';
        } elseif ($request->type == 'area') {
            $display = 'Area';
        } elseif ($request->type == 'jdn') {
            $display = 'Jurisdiction';
        }

        $data = $request->all();
        $postData = $this->requestPutLocationSatuSehat($data, $display);

        $validator = Validator::make(
            $request->all(),
            [
                'nama' => 'required',
                'status' => 'required',
                'type' => 'required',
            ],
            [
                'nama.required' => 'Nama wajib diisi',
                'status.required' => 'Status wajib diisi',
                'type.required' => 'Tipe Fisik wajib diisi',
            ]
        );

        if ($validator->fails()) {
            return $res = [
                'status' => false,
                'title' => $validator->getMessageBag()->first(),
            ];
        }

        $res = $satuSehatLocationService->update($request);
        return response()->json($res);
    }

}
