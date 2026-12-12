<?php

declare(strict_types=1);

namespace App\Http\Requests\Login;

use App\Http\Requests\Base\BaseRequest;
use App\Rules\PasswordInput;

class Login extends BaseRequest
{
    public function rules(): array
    {
        return ['phone_number' => ['required', 'string', 'max:20'], 'password' => [new PasswordInput, 'required', 'string', 'max:255']];
    }
}
