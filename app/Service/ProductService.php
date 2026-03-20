<?php

namespace App\Service;

use App\Repository\ProductRepository;
use App\Http\Resources\ProductResource;

class ProductService
{
    private ProductRepository $productRepository;

    public function __construct(ProductRepository $productRepository) 
    {
        $this->productRepository = $productRepository;
    }

    public function listProducts(int $perPage = 15)
    {
        $collection = $this->productRepository->paginate($perPage);
        return ProductResource::collection($collection);
    }

    public function createProducts(array $payload)
    {
         if (!isset($payload['name']) || !isset($payload['price'])) {
        throw new \Exception("Name and Price are required");
    }

    $model = $this->productRepository->create($payload);

    return new ProductResource($model);
    }

    public function getProducts(string $uuid)
    {
        $model = $this->productRepository->findByUuid($uuid);
        return new ProductResource($model);
    }

    public function getProductsByField(string $field, $value)
    {
        $model = $this->productRepository->findByField($field, $value);
        return new ProductResource($model);
    }

    public function updateProducts(string $uuid, array $payload)
    {
        $model = $this->productRepository->update($uuid, $payload);
        return new ProductResource($model);
    }

    public function deleteProducts(string $uuid)
    {
        $this->productRepository->delete($uuid);
        return true;
    }

    public function restoreProducts(string $uuid)
    {
        $model = $this->productRepository->restore($uuid);
        return new ProductResource($model);
    }
}