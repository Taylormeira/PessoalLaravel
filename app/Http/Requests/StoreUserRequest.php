<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
            "name" => "required",
            "email" => "required|email|unique:users,email", 
            "password" => "required|string|min:6|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{6,}$/",
        ];
    }
    
    public function messages(){
        return [
            // NAME
            'name.required' => 'O nome é obrigatório.',

            // EMAIL
            'email.required' => 'O e-mail é obrigatório.',
            'email.email'    => 'Informe um e-mail válido.',
            'email.unique'   => 'Este e-mail já está sendo utilizado por outro usuário.',

            // PASSWORD
            'password.required' => 'A senha é obrigatória.',
            'password.string'   => 'A senha deve ser um texto válido.',
            'password.min'      => 'A senha deve ter no mínimo 6 caracteres.',
            'password.regex'    => 'A senha deve conter pelo menos: uma letra minúscula, uma letra maiúscula e um número.',
        
        ];
    }
}
