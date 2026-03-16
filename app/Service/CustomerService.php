<?php

namespace App\Service;

use App\Repository\CustomerRepository;
use App\Http\Resources\CustomerResource;

class CustomerService
{
    private CustomerRepository $customerRepository;

    public function __construct(CustomerRepository $customerRepository) 
    {
        $this->customerRepository = $customerRepository;
    }

    public function listCustomers(int $perPage = 15)
    {
        $collection = $this->customerRepository->paginate($perPage);
        return CustomerResource::collection($collection);
    }

    public function createCustomers(array $payload)
    {
        if (!isset($payload['name']) || !is_string($payload['name'])) {
            throw new \Exception("Name is required and must be a string");
        }
    
        if (!isset($payload['email'])) {
            throw new \Exception("Email is required");
        }
    
        if (strpos($payload['email'], '@') === false) {
            throw new \Exception("Email must contain '@'");
        }
    
        if (!filter_var($payload['email'], FILTER_VALIDATE_EMAIL)) {
            throw new \Exception("Invalid email format");
        }
    
        $model = $this->customerRepository->create($payload);
    
        return new CustomerResource($model);

    }

    public function getCustomers(string $uuid)
    {
        $model = $this->customerRepository->findByUuid($uuid);
        return new CustomerResource($model);
    }

    public function getCustomersByField(string $field, $value)
    {
        $model = $this->customerRepository->findByField($field, $value);
        return new CustomerResource($model);
    }

    public function updateCustomers(string $uuid, array $payload)
    {
        $model = $this->customerRepository->update($uuid, $payload);
        return new CustomerResource($model);
    }

    public function deleteCustomers(string $uuid)
    {
        $this->customerRepository->delete($uuid);
        return true;
    }

    public function restoreCustomers(string $uuid)
    {
        $model = $this->customerRepository->restore($uuid);
        return new CustomerResource($model);
    }
}