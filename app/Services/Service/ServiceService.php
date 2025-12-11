<?php

namespace App\Services\Service;

use App\Models\Service;
use App\Repositories\ServiceRepository;

class ServiceService
{
    protected ServiceRepository $repository;

    public function __construct(ServiceRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        return $this->repository->all();
    }

    public function create(array $data)
    {
        return $this->repository->create($data);
    }

    public function update(Service $service, array $data)
    {
        return $this->repository->update($service, $data);
    }

    public function delete(Service $service)
    {
        return $this->repository->delete($service);
    }
}
