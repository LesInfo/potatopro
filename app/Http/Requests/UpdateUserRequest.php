<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


    namespace App\Http\Requests;

    use Illuminate\Foundation\Http\FormRequest;

    class UpdateUserRequest extends FormRequest
    {
        public function authorize(): bool
        {
            return true;
        }

        public function rules(): array
        {
            return [
                'name' => 'required|string|max:150',
                'email' => 'required|email|unique:users,email,' . $this->id,
                'date_of_birth' => 'nullable|date',
                'password' => 'nullable|string|min:6',

            ];
        }
    }


