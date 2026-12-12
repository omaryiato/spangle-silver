<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use App\Http\Requests\Base\BaseRequest;
use App\Rules\PasswordInput;

class SignupRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'user_name' => ['required', 'string', 'max:255', 'unique:users,user_name'],
            'email_address' => ['nullable', 'email', 'max:255', 'unique:users,email_address'],
            'phone_number' => ['bail', 'required', 'string', 'max:20', 'unique:users,phone_number'],
            'password' => [new PasswordInput, 'required', 'string', 'min:8', 'max:255', 'confirmed'],
            'user_type' => ['prohibited'], 'status' => ['prohibited'],
        ];
    }
}
