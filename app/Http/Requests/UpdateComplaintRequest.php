<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ownership and Pending status are checked in the controller
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'room'        => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
        ];
    }
}
