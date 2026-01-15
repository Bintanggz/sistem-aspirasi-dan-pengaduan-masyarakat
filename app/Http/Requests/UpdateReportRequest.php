<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Admin dan Petugas bisa mengupdate laporan
     */
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isPetugas());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => 'sometimes|required|in:submitted,verified,in_process,completed',
            'assigned_to' => 'sometimes|nullable|exists:users,id',
            'action_notes' => 'sometimes|nullable|string',
            'completion_proof_image' => 'sometimes|nullable|image|mimes:jpeg,jpg,png|max:2048',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status wajib diisi.',
            'status.in' => 'Status yang dipilih tidak valid.',
            'assigned_to.exists' => 'Petugas yang dipilih tidak valid.',
            'completion_proof_image.image' => 'File yang diupload harus berupa gambar.',
            'completion_proof_image.mimes' => 'Gambar harus berformat JPG, JPEG, atau PNG.',
            'completion_proof_image.max' => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}
