<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class BaseFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return $this->customAttributes();
    }

    /**
     * Custom attributes for validation messages (to be overridden in child classes)
     */
    protected function customAttributes(): array
    {
        return [];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return array_merge($this->defaultMessages(), $this->customMessages());
    }

    /**
     * Default validation messages
     */
    protected function defaultMessages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'email' => ':attribute harus berupa email yang valid.',
            'unique' => ':attribute sudah terdaftar.',
            'exists' => ':attribute tidak ditemukan.',
            'min' => [
                'string' => ':attribute minimal :min karakter.',
                'numeric' => ':attribute minimal :min.',
            ],
            'max' => [
                'string' => ':attribute maksimal :max karakter.',
                'numeric' => ':attribute maksimal :max.',
            ],
            'numeric' => ':attribute harus berupa angka.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'string' => ':attribute harus berupa teks.',
            'boolean' => ':attribute harus berupa ya atau tidak.',
            'date' => ':attribute harus berupa tanggal yang valid.',
            'after' => ':attribute harus setelah :date.',
            'before' => ':attribute harus sebelum :date.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
            'alpha_spaces' => ':attribute hanya boleh berisi huruf dan spasi.',
            'alpha_dash_only' => ':attribute hanya boleh berisi huruf, tanda hubung, dan underscore.',
            'alpha_num_spaces' => ':attribute hanya boleh berisi huruf, angka, dan spasi.',
            'number_no_minus' => ':attribute harus berupa angka positif.',
            'mimes' => ':attribute harus berupa file: :values.',
            'max' => [
                'file' => 'Ukuran :attribute maksimal :max kilobytes.',
            ],
        ];
    }

    /**
     * Custom validation messages (to be overridden in child classes)
     */
    protected function customMessages(): array
    {
        return [];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator)
    {
        if ($this->expectsJson()) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => [
                        'title' => 'Validasi Gagal',
                        'body' => 'Silakan periksa kembali input Anda.',
                    ],
                    'errors' => $validator->errors(),
                ], 422)
            );
        }

        parent::failedValidation($validator);
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        // Trim string inputs
        $this->merge(array_map(function ($value) {
            return is_string($value) ? trim($value) : $value;
        }, $this->all()));
    }
}
