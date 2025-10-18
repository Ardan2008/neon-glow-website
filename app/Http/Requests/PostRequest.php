<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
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
        return [
        'title' => ['required', 'regex:/^[A-Za-z\s]+$/'], // hanya huruf dan spasi
        'body' => ['required', 'min:10'],
        ];
    }

    public function messages()
    {
        return [
        'title.regex' => 'Title tidak boleh mengandung angka atau simbol.',
        'title.required' => 'Kolom title wajib diisi.',
        'body.required' => 'Kolom body wajib diisi.',
        'body.min' => 'Body minimal terdiri dari 10 karakter.',
        ];
    }
}
