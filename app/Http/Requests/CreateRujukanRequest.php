<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateRujukanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'log_pendaftaran_id'        => 'required',
            'pasien_id'                 => 'required',
            'riwayat_pasien_asal_id'    => 'required',
            'dokter_asal_id'            => 'required',
            'description'               => 'required',
            'master_unit'               => 'required'
        ];
    }
}
