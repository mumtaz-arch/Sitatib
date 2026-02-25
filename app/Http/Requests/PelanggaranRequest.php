<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PelanggaranRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'siswa_id' => ['required', 'exists:siswa,id'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ];

        // If jenis_pelanggaran_id is 'lainnya', require custom fields
        if ($this->input('jenis_pelanggaran_id') === 'lainnya') {
            $rules['jenis_pelanggaran_id'] = ['required'];
            $rules['custom_pelanggaran'] = ['required', 'string', 'max:255'];
            $rules['custom_poin'] = ['required', 'integer', 'min:1', 'max:100'];
        } else {
            $rules['jenis_pelanggaran_id'] = ['required', 'exists:jenis_pelanggaran,id'];
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'siswa_id.required' => 'Siswa wajib dipilih.',
            'siswa_id.exists' => 'Siswa tidak valid.',
            'jenis_pelanggaran_id.required' => 'Jenis pelanggaran wajib dipilih.',
            'jenis_pelanggaran_id.exists' => 'Jenis pelanggaran tidak valid.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh lebih dari hari ini.',
            'keterangan.max' => 'Keterangan maksimal 1000 karakter.',
            'custom_pelanggaran.required' => 'Nama pelanggaran wajib diisi.',
            'custom_pelanggaran.max' => 'Nama pelanggaran maksimal 255 karakter.',
            'custom_poin.required' => 'Poin wajib diisi.',
            'custom_poin.integer' => 'Poin harus berupa angka.',
            'custom_poin.min' => 'Poin minimal 1.',
            'custom_poin.max' => 'Poin maksimal 100.',
        ];
    }
}
