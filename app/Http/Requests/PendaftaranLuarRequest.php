<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PendaftaranLuarRequest extends FormRequest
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
            'alamat'            => 'required_without:pasien_id',
            'tanggal_lahir'     => 'required_without:pasien_id',
            'kelamin'           => 'required_without:pasien_id',
            'telp'              => 'required_without:pasien_id',
            'faskes_perujuk'    => 'required',
            'dokter_perujuk'    => 'required',
            'jenis_pemeriksaan_radiologi' => 'required',
            'ktp'               => 'required_without:pasien_id|unique:master_pasien_luar,ktp,' . $this->pasien_id
        ];
    }
}
