<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Service;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $customers = Customer::all();
        return response()->json($customers);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);
        $customer = Customer::create($request->only([
            'name', 'phone', 'email', 'address'
        ]));

        return response()->json([
            'message' => 'Customer created successfully',
            'customer' => $customer
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
      {
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }
        return response()->json($customer);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

         $customer->update($request->only([
            'name', 'phone', 'email', 'address'
        ]));

        return response()->json([
            'message' => 'Customer updated successfully',
            'customer' => $customer
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        //
        $customer->delete();
        return response()->json(['message' => 'Customer deleted successfully']);
    }
    public function outstandingDebts()
    {
        $sales = Sale::with('customer')
            ->where('balance', '>', 0)
            ->get()
            ->map(function ($sale) {
                return [
                    'id' => 'sale_' . $sale->id,
                    'customer_name' => $sale->customer->name ?? 'N/A',
                    'type' => 'Sale',
                    'amount' => $sale->total,
                    'paid_amount' => $sale->paid_amount,
                    'balance' => $sale->balance,
                    'due_date' => $sale->due_date,
                    'date' => $sale->sales_date
                ];
            });
    
        $services = Service::with('customer')
            ->where('balance', '>', 0)
            ->get()
            ->map(function ($service) {
                return [
                    'id' => 'service_' . $service->id,
                    'customer_name' => $service->customer->name ?? 'N/A',
                    'type' => 'Service',
                    'amount' => $service->amount,
                    'paid_amount' => $service->paid_amount,
                    'balance' => $service->balance,
                    'due_date' => $service->due_date,
                    'date' => $service->service_date
                ];
            });
    
        $debts = $sales->merge($services)->values();
    
        return response()->json($debts);
    }
}
