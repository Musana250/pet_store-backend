<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = \App\Models\Service::with('customer')->get();
    
        return response()->json($services);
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
        $data = $request->validate([
            'service_name' => 'required|string',
            'customer_id' => 'nullable|exists:customers,id',
            'amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'service_date' => 'required|date',
            'due_date' => 'nullable|date',
        ]);
    
        $data['balance'] = $data['amount'] - $data['paid_amount'];
    
        if ($data['balance'] <= 0) {
            $data['balance'] = 0;
            $data['due_date'] = null;
        }
    
        $service = Service::create($data);
    
        return response()->json($service, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        $service = Service::find($id);
        if (!$service) {
            return response()->json(['message' => 'Service not found'], 404);
        }
        return response()->json($service);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $service = Service::find($id);
        if (!$service) {
            return response()->json(['message' => 'Service not found'], 404);
        }

        $request->validate([
            'service_name' => 'required|string',
            'customer_id' => 'nullable|exists:customers,id',
            'amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'service_date' => 'required|date',
            'due_date' => 'nullable|date',
        ]);

        $service->update($request->only([
            'service_name', 'customer_id', 'amount', 'paid_amount', 'balance', 'due_date', 'service_date', 'description'
        ]));

        return response()->json([
            'message' => 'Service updated successfully',
            'service' => $service
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
       $service = Service::find($id);
        if (!$service) {
            return response()->json(['message' => 'Service not found'], 404);
        }

        $service->delete();

        return response()->json(['message' => 'Service deleted successfully']);
    }
}
