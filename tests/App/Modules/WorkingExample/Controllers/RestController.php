<?php

namespace Tests\App\Modules\WorkingExample\Controllers;

use Illuminate\Http\JsonResponse;
use LaravelSferaLibrary\DataLayer\Factory;
use LaravelSferaLibrary\Exceptions\NotFoundException;
use LaravelSferaLibrary\Exceptions\ValidationException;
use LaravelSferaLibrary\Http\ApiRequest;
use LaravelSferaLibrary\Http\ApiResponse;
use LaravelSferaLibrary\Http\Controller;
use LaravelSferaLibrary\Rest\RestService;
use Tests\App\Services\DataLayer\Entities\PostEntity;

class RestController extends Controller
{
    /**
     * @var RestService
     */
    protected RestService $service;

    /**
     * RestController constructor.
     * @param Factory $factory
     * @param array $endpointsMap
     * @param string $alias
     */
    public function __construct(Factory $factory, array $endpointsMap, string $alias)
    {
        $this->service = new RestService($factory->repository($endpointsMap[$alias]));
    }


    /**
     * @param int $id
     * @return JsonResponse
     * @throws NotFoundException
     */
    public function read(int $id) : JsonResponse
    {
        $entity = $this->service->read($id);

        if(!$entity){
            //Same that ApiResponse::notFoundResponse(404) BUT exception option will work same way everywhere
            throw new NotFoundException();
        }

        return ApiResponse::response($entity);
    }

    /**
     * @param ApiRequest $request
     * @return JsonResponse
     * @throws ValidationException
     */
    public function create(ApiRequest $request) : JsonResponse
    {
        //OR $service->createByEntity(OnlyForTestEntity::fromArray($data));
        $entity = $this->service->createByArray($this->getDataFromRequest($request));

        return ApiResponse::response($entity);
    }

    /**
     * @param ApiRequest $request
     * @param int $id
     * @return JsonResponse
     * @throws NotFoundException
     * @throws ValidationException
     */
    public function update(ApiRequest $request, int $id) : JsonResponse
    {
        $userEntity = $this->service->updateByArray($id, $this->getDataFromRequest($request));

        return ApiResponse::response($userEntity);
    }

    /**
     * @param int $id
     * @return JsonResponse
     */
    public function delete(int $id) : JsonResponse
    {
        return ApiResponse::response(null, $this->service->delete($id));
    }

    /**
     * @param ApiRequest $request
     * @return array
     */
    protected function getDataFromRequest(ApiRequest $request) : array
    {
        return $request->all();
    }
}
