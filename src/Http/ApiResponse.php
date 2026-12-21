<?php

namespace LaravelSferaLibrary\Http;

use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use LaravelSferaLibrary\Exceptions\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ApiResponse
{
    /**
     * @param bool $success
     * @param null $data
     * @return JsonResponse
     */
    public static function response($data = null, bool $success = true) : JsonResponse
    {
        return static::rawResponse(200, ['success' => $success, 'data' => $data]);
    }

    /**
     * @param null $data
     * @param bool $success
     * @param string $nextUrl
     * @return JsonResponse
     */
    public static function lsaaResponse($data = null, bool $success = true, ?string $nextUrl = null) : JsonResponse
    {
        $headers = [];

        if (!empty($nextUrl)) {
            $headers['X-Next-Url'] = $nextUrl;
        }

        return static::rawResponse(200, ['success' => $success, 'data' => $data], $headers);
    }

    /**
     * @param int $statusCode
     * @param array|null $errors
     * @param string $message
     * @param string|null $exceptionClass
     * @param array|null $trace
     * @return JsonResponse
     */
    public static function errorResponse(
        int $statusCode = 500,
        ?array $errors = null,
        string $message = '',
        ?string $exceptionClass = null,
        ?array $trace = null
    ) : JsonResponse
    {
        $result = ['success' => false, 'errors' => $errors, 'message' => $message];

        if($trace){
            $result['trace'] = $trace;
        }
        if($exceptionClass){
            $result['exception'] = $exceptionClass;
        }

        return static::rawResponse($statusCode, $result);
    }

    /**
     * @param string $message
     * @return JsonResponse
     */
    public static function notFoundResponse(string $message = '') : JsonResponse
    {
        return static::errorResponse(404, null, $message);
    }

    /**
     * @param int $statusCode
     * @param string|array|object $data
     * @param array $headers
     * @return JsonResponse
     */
    public static function rawResponse(int $statusCode, $data, array $headers = []) : JsonResponse
    {
        $headers["Access-Control-Expose-Headers"] = [
            'X-Pagination-Current-Page',
            'X-Pagination-Page-Count',
            'X-Pagination-Per-Page',
            'X-Pagination-Total-Count',
            'X-Next-Url'
        ];
        return response()->json($data, $statusCode, $headers);
    }

    /**
     * @param \Throwable $e
     * @return JsonResponse
     */
    public static function handleException(\Throwable $e)
    {
        $isDebug = false;

        if(config('app.debug')){
            if($ips = config('app.debug_ips')){
                $isDebug = (isset($_SERVER['REMOTE_ADDR']) and in_array($_SERVER['REMOTE_ADDR'], $ips));
            } else {
                $isDebug = true;
            }
        }

        return static::errorResponse(
            static::resolveHttpCode($e),
            method_exists($e, 'errors')  ? $e->errors() : null,
            static::resolveExceptionMessage($e),
            $isDebug ? get_class($e) : null,
            $isDebug ? $e->getTrace() : null
        );
    }

    /**
     * @param \Throwable $e
     * @return int
     */
    protected static function resolveHttpCode(\Throwable $e) : int
    {
        $code = 500;

        if ($e instanceof NotFoundHttpException) {
            $code = 404;
        } elseif ($e instanceof \Illuminate\Validation\ValidationException or $e instanceof ValidationException) {
            $code = 422;
        } elseif (strpos($e->getMessage(), 'Routing/Controller.php')) {
            $code = 400;
        }

        return $code;
    }

    /**
     * @param \Throwable $e
     * @return string
     */
    protected static function resolveExceptionMessage(\Throwable $e) : string
    {
        if ($e instanceof QueryException) {
            $message = 'SQL exception';
        } else {
            $message = $e->getMessage();
        }

        return $message;
    }
}
