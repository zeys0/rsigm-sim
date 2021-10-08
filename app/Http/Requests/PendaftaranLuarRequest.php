<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'tanggal_lahir'     => ['required_without:pasien_id', 'date'],
            'kelamin'           => 'required_without:pasien_id',
            'telp'              => 'required_without:pasien_id',
            'faskes_perujuk'    => 'required',
            'dokter_perujuk'    => 'required',
            'jenis_pemeriksaan_radiologi' => 'required_if:jenis_instalasi_luar,Radiologi',
            'unit_id_luar' => 'required_if:jenis_instalasi_luar,RawatJalan',
            'ktp'               => ['required_without:pasien_id',
                                    Rule::unique('pasien','ktp')->where(function ($query) {
                                        return $query->where('pasien_type', 'pasien_luar');
                                    })]
        ];
    }

    /**
     * Send messages
     * 
     * @return array
     */
    public function messages()
    {
        return [
            'nama.required_without'             => 'Kolom nama harus diisi',
            'alamat.required_without'           => 'Kolom alamat harus diisi',
            'tanggal_lahir.required_without'    => 'Kolom tanggal lahir harus diisi',
            'tanggal_lahir.date'                => 'Kolom tanggal harus berupa tanggal',
            'kelamin.required_without'          => 'Kolom jenis kelamin harus diisi',
            'telp.required_without'             => 'Kolom telepon harus diisi',
            'faskes_perujuk.required'   => 'Kolom fakses perujuk harus diisi',
            'dokter_perujuk.required'   => 'Kolom dokter perujuk harus diisi',
            'jenis_pemeriksaan_radiologi.required_if' => 'Kolom jenis pemeriksaan radiologi harus diisi',
            'unit_id_luar.required_if'     => 'Kolom jenis instalasi rawat jalan harus diisi',
            'ktp.required_without'              => 'Kolom ktp harus diisi',
            'ktp.unique'              => 'Pasien sudah terdaftar'
        ];
    }
}
