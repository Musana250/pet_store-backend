<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ProductObserver
{

    public function created(Product $product)
    {
        $user = Auth::user()->name ?? 'System';

        ActivityLog::create([
            'user' => $user,
            'action' => 'created',
            'module' => 'product',
            'description' => $user.' created Product '.$product->name
        ]);
    }

    public function updated(Product $product)
    {
        $user = Auth::user()->name ?? 'System';

        ActivityLog::create([
            'user' => $user,
            'action' => 'updated',
            'module' => 'product',
            'description' => $user.' updated Product '.$product->name
        ]);
    }

    public function deleted(Product $product)
    {
        $user = Auth::user()->name ?? 'System';

        ActivityLog::create([
            'user' => $user,
            'action' => 'deleted',
            'module' => 'product',
            'description' => $user.' deleted Product '.$product->name
        ]);
    }
}