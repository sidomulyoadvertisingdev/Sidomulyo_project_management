<?php

namespace App\Http\Requests\Absensi;

use Illuminate\Foundation\Http\FormRequest;

class StoreViolationRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'user_id'   => 'required|exists:users,id',
            'level'     => 'required|in:ringan,sedang,berat',
            'type'      => 'required|string',
            'chronology' => 'nullable|string',
            'evidence'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'action'    => 'required|string',
            'responsible' => 'nullable|string',
        ];
    }
}
