<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


    namespace App\Http\Requests;

    use Illuminate\Foundation\Http\FormRequest;

    class UpdateUsuarioRequest extends FormRequest
    {
        public function authorize(): bool
        {
            return true;
        }

        public function rules(): array
        {
            return [
                'nome' => 'required|string|max:150',
                'email' => 'required|email|unique:usuarios,email,' . $this->id,
                'datanasc' => 'nullable|date',
                'senha' => 'nullable|string|min:6',
            ];
        }
    }


