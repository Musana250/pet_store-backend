<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Service;

class DashboardController extends Controller
{
    public function salesChart()
    {
    $sales = Sale::select(
        DB::raw('DATE(created_at) as date'),
        DB::raw('SUM(total) as total')
    )
    ->where('created_at', '>=', Carbon::now()->subDays(7))
    ->groupBy('date')
    ->orderBy('date')
    ->get();

    return response()->json($sales);
}

public function topProducts()
{
    $products = Sale::select(
        'product_id',
        DB::raw('SUM(quantity) as total_sold')
    )
    ->with('product')
    ->groupBy('product_id')
    ->orderByDesc('total_sold')
    ->limit(5)
    ->get()
    ->map(function ($item) {
        return [
            'product_id' => $item->product_id,
            'name' => $item->product->name,
            'total_sold' => (int) $item->total_sold,
            'remaining_qty' => (int) $item->product->quantity,
        ];
    });

    return response()->json($products);
}

public function recentActivities()
{
    $sales = Sale::latest()->take(3)->get()->map(function ($sale) {
        return [
            "type" => "sale",
            "message" => "New sale recorded",
            "date" => $sale->created_at
        ];
    });

    $purchases = Purchase::latest()->take(3)->get()->map(function ($purchase) {
        return [
            "type" => "purchase",
            "message" => "Stock purchased",
            "date" => $purchase->created_at
        ];
    });

    $services = Service::latest()->take(3)->get()->map(function ($service) {
        return [
            "type" => "service",
            "message" => "Service completed",
            "date" => $service->created_at
        ];
    });

    $activities = $sales
        ->merge($purchases)
        ->merge($services)
        ->sortByDesc('date')
        ->values();

    return response()->json($activities);
}
}
