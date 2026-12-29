<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminCreatePermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => 'required|exists:students,id',
            'description' => 'required|string',
            'proof'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'start'       => 'required|date',
            'end'         => 'required|date|after_or_equal:start',
            'status'      => 'required|in:izin,sakit',
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'Siswa harus dipilih.',
            'student_id.exists'   => 'Siswa tidak ditemukan.',
            'description.required' => 'Keterangan harus diisi.',
            'proof.image'  => 'Bukti harus berupa gambar.',
            'proof.mimes'  => 'Bukti harus berupa jpeg, png, jpg, gif, atau svg.',
            'proof.max'    => 'Ukuran file tidak boleh lebih dari 2MB.',
            'start.required' => 'Tanggal mulai harus diisi.',
            'end.required'   => 'Tanggal akhir harus diisi.',
            'end.after_or_equal' => 'Tanggal akhir harus sama dengan atau setelah tanggal mulai.',
            'status.required' => 'Status harus dipilih.',
            'status.in'       => 'Status hanya boleh izin atau sakit.',
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        session()->flash('showAdminCreateModal', true);
        throw new \Illuminate\Validation\ValidationException(
            $validator,
            redirect()->back()->withErrors($validator, 'adminCreate')
        );
    }
}
