<?php

namespace App\Observers;

use App\Models\Sale;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class SaleObserver
{

    public function created(Sale $sale)
    {
        $user = Auth::user()->name ?? 'System';

        ActivityLog::create([
            'user' => $user,
            'action' => 'created',
            'module' => 'sale',
            'description' => $user.' recorded a new Sale #'.$sale->id
        ]);
    }
}