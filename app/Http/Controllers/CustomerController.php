<?php

namespace App\Http\Controllers;

use App\Repository\CustomerRepository;
use App\Service\CustomerService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private CustomerService $customerService;

    public function __construct(CustomerService $customerService)
    {
        $this->customerService = $customerService;
    }
    
    public function index()
    {
        return $this->customerService->listCustomers();
    }
    
    public function store(Request $request)
    {
        return $this->customerService->createRepository($request->all());
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return $this->customerService->getCustomer($id);
    }

    public function update(Request $request, string $uuid)
    {
        return $this->customerService->updateCustomer($uuid, $request->all());
    }

    public function destroy(string $uuid)
    {
        $this->customerService->deleteCustomer($uuid);

        return response()->json(['message' => 'Deleted successfully'], 200);
    }

    public function restore(string $uuid)
    {
        return $this->customerService->restoreCustomer($uuid);
    }
}
