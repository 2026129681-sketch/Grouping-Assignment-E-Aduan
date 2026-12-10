<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Complaint;

class StoreComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'location_id' => ['required', 'exists:locations,id'],
            'room'        => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'priority'    => ['required', Rule::in(Complaint::PRIORITIES)],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'phone'       => ['required', 'string', 'max:30'],
            'attachment'  => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'location_id.required' => 'Sila pilih nama lokasi.',
            'room.required'        => 'Sila nyatakan blok / aras / no. bilik.',
            'category_id.required' => 'Sila pilih kategori kerosakan.',
            'title.required'       => 'Sila isi tajuk ringkas kerosakan.',
            'description.required' => 'Sila isi keterangan kerosakan.',
            'description.min'      => 'Keterangan mestilah sekurang-kurangnya 10 aksara.',
            'phone.required'       => 'Sila isi no. telefon.',
            'attachment.mimes'     => 'Lampiran mestilah fail JPG, PNG atau PDF.',
            'attachment.max'       => 'Saiz lampiran tidak boleh melebihi 2MB.',
        ];
    }
}
