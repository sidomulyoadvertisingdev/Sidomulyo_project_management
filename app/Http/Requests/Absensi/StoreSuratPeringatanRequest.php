<?php

namespace App\Http\Requests\Absensi;

use Illuminate\Foundation\Http\FormRequest;

class StoreSuratPeringatanRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'violation_id' => 'required|exists:violations,id',
            'level' => 'required|in:SP1,SP2,SP3',
            'nomor_sp' => 'nullable|string',
        ];
    }
}
