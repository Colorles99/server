<?php

namespace App\Repository;

use App\Models\Customer;

class CustomerRepository
{
    public function find($id)
{
    return Customer::findOrFail($id);
}
public function findByUuid(string $uuid)
{
    return Customer ::where('uuid', $uuid)->firstOrFail();
}
public function paginate(int $perPage = 15)
    {
        return Customer::latest()->paginate($perPage);
    }
public function create(array $payload)
    {
        return Customer::create($payload);
    }

public function update($uuid, array $payload)
{
    $model = $this->findByUuid($uuid);
    $model->update($payload);

    return $model;
}

public function delete(string $uuid)
    {
        $model = $this->findByUuid($uuid);

        return $model->delete();
    }
    // public function getAll()
    // {
    //     return Customer::all();
    // }

    // public function create(array $data)
    // {
    //     return Customer::create($data);
    // }
    
    // // You can add find, update, and delete methods here later
}