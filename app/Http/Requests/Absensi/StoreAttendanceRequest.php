<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttendanceRequest extends FormRequest
{
    public function authorize() {
        return auth()->check();
    }

    public function rules() {
        return [
            'type' => 'required|in:masuk,pulang,izin,sakit',
            'photo' => 'nullable|file|mimes:jpg,jpeg,png|max:5120',
            'photo_base64' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'notes' => 'nullable|string|max:500'
        ];
    }
}
