<?php

namespace LaravelSferaLibrary\Exceptions;

use Illuminate\Http\JsonResponse;
use LaravelSferaLibrary\Http\ApiResponse;

class DbDataProviderException extends \Exception
{
    /**
     * @return JsonResponse
     */
    public function render()
    {
        return ApiResponse::handleException($this);
    }
}
