<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class BaseRequest extends FormRequest
{
    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors();

        $response = (object) config('responses.api.unprocessable_entity');
        $response->data = $errors;

        $response = response()->json($response, 422);

        throw new HttpResponseException($response);
    }
}
