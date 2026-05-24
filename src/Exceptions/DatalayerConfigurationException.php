<?php

namespace LaravelSferaLibrary\Exceptions;

use Illuminate\Http\JsonResponse;
use LaravelSferaLibrary\Http\ApiResponse;

class DatalayerConfigurationException extends \Exception
{
    /**
     * @return JsonResponse
     */
    public function render()
    {
        return ApiResponse::handleException($this);
    }
}
