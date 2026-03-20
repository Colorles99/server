<?php

namespace App\Http\Controllers;

use App\Service\ProductService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    private ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index(Request $request)
    {
        return $this->productService->listProducts($request->input('per_page', 15));
    }

    public function store(Request $request)
    {
        return $this->productService->createProducts($request->all());
    }

    public function show(string $uuid)
    {
        return $this->productService->getProducts($uuid);
    }

    public function update(Request $request, string $uuid)
    {
        return $this->productService->updateProducts($uuid, $request->all());
    }

    public function destroy(string $uuid)
    {
        $this->productService->deleteProducts($uuid);
        return response()->json(['message' => 'Deleted successfully'], 200);
    }
    
    public function restore(string $uuid)
    {
        return $this->productService->restoreProducts($uuid);
    }
}