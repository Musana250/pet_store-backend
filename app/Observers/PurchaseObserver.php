<?php

namespace App\Observers;

use App\Models\Purchase;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class PurchaseObserver
{

    public function created(Purchase $purchase)
    {
        $user = Auth::user()->name ?? 'System';

        ActivityLog::create([
            'user' => $user,
            'action' => 'created',
            'module' => 'purchase',
            'description' => $user.' added a new Purchase #'.$purchase->id
        ]);
    }
}