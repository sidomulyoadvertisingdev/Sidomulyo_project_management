<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWorkScheduleRequest extends FormRequest
{
    public function authorize() {
        // gate handling in controller; still allow auth
        return auth()->check();
    }

    public function rules() {
        return [
            'user_id' => 'required|exists:users,id',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i',
            'allow_attendance_during_break' => 'nullable|boolean',
            'active' => 'nullable|boolean'
        ];
    }
}
