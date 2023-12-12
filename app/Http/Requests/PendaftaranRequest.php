<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PendaftaranRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'nama'              => 'required_without:pasien_id',
            'ktp'               => 'required_without:pasien_id|numeric|digits:16',
            'alamat'            => 'required_without:pasien_id',
            'agama'             => 'required_without:pasien_id',
            'golongan_darah'    => 'required_without:pasien_id',
            'tanggal_lahir'     => 'required_without:pasien_id',
            'kelamin'           => 'required_without:pasien_id',
            'status_pernikahan' => 'required_without:pasien_id',
            'keluhan'           => 'required_unless:instalasi_id,5',
            'instalasi_id'      => 'required',
            'alergi'            => 'required_without:pasien_id',
            'igd_type'          => 'required_if:instalasi_id,1',
            'unit_id'           => 'required_unless:instalasi_id,1,3,4,5',
            'ras_id'            => 'required_without:pasien_id',
        ];
    }
}
