<?php

namespace LaravelSferaLibrary\Exceptions;

use Illuminate\Support\Arr;
use LaravelSferaLibrary\Http\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Validation\Validator;

class ValidationException extends \Exception
{
    protected Validator $validator;

    public function __construct(Validator $validator)
    {
        $this->validator = $validator;

        parent::__construct('Validation error: '.implode(",", $validator->messages()->all()));
    }

    /**
     * @return array
     */
    public function getErrors() : array
    {
        $this->validator->passes(); // Triggering the validator to show the latest messages
        $result = [];
        $errors = $this->validator->errors()->toArray();

        foreach ($errors as $path => $error) {
            Arr::set($result, $path, $error);
        }

        return $result;
    }

    /**
     * @return JsonResponse
     */
    public function render()
    {
        return ApiResponse::errorResponse(422, ['validation_errors' => $this->getErrors()]);
    }
}
