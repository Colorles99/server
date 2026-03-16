<?php

namespace App\Http\Controllers;

use App\Service\CustomerService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CustomerController extends Controller
{
    private CustomerService $customerService;

    public function __construct(CustomerService $customerService)
    {
        $this->customerService = $customerService;
    }

    public function index(Request $request)
    {
        return $this->customerService->listCustomers($request->input('per_page', 15));
    }

    public function store(Request $request)
    {
        return $this->customerService->createCustomers($request->all());
    }

    public function show(string $uuid)
    {
        return $this->customerService->getCustomers($uuid);
    }

    public function update(Request $request, string $uuid)
    {
        return $this->customerService->updateCustomers($uuid, $request->all());
    }

    public function destroy(string $uuid)
    {
        $this->customerService->deleteCustomers($uuid);
        return response()->json(['message' => 'Deleted successfully'], 200);
    }
    
    public function restore(string $uuid)
    {
        return $this->customerService->restoreCustomers($uuid);
    }
}