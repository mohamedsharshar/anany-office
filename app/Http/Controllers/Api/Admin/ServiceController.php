<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Services\StoreServiceRequest;
use App\Http\Requests\Admin\Services\UpdateServiceRequest;
use App\Http\Resources\Admin\ServiceResource;
use App\Models\Service;
use App\Services\Service\ServiceService;
use App\Traits\ApiResponse;

class ServiceController extends Controller
{
    use ApiResponse;

    protected ServiceService $serviceService;

    public function __construct(ServiceService $serviceService)
    {
        $this->serviceService = $serviceService;
    }

    public function index()
    {
        $services = $this->serviceService->getAll();
        return $this->successResponse(ServiceResource::collection($services));
    }

    public function store(StoreServiceRequest $request)
    {
        $service = $this->serviceService->create($request->validated());
        return $this->successResponse(new ServiceResource($service), 'Service created successfully', 201);
    }

    public function show(Service $service)
    {
        return $this->successResponse(new ServiceResource($service));
    }

    public function update(UpdateServiceRequest $request, Service $service)
    {
        $updatedService = $this->serviceService->update($service, $request->validated());
        return $this->successResponse(new ServiceResource($updatedService), 'Service updated successfully');
    }

    public function destroy(Service $service)
    {
        $this->serviceService->delete($service);
        return $this->successResponse(null, 'Service deleted successfully');
    }
}
