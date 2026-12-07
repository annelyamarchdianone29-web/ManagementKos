<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateKamarRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    protected function prepareForValidation(): void
    {
        $this->merge(['nomor_kamar' => trim((string) $this->nomor_kamar)]);   // trim() seperti di PHP lama
    }

    public function rules(): array
    {
        return [
            'nomor_kamar'  => ['required', 'string', 'max:50','unique:m_kamar,nomor_kamar'],
            'harga'        => ['required', 'integer', 'min:0'],
            'status_kamar' => ['required', 'in:0,1'],
            'is_active'    => ['required', 'in:0,1'],
        ];
    }

    public function messages(): array
    {
        return [
            'nomor_kamar.unique' => 'Nomor kamar sudah terdaftar!',
        ];
    }
}
