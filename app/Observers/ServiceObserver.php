<?php

namespace App\Observers;

use App\Models\Service;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ServiceObserver
{

    public function created(Service $service)
    {
        $user = Auth::user()->name ?? 'System';

        ActivityLog::create([
            'user' => $user,
            'action' => 'created',
            'module' => 'service',
            'description' => $user.' created Service #'.$service->id
        ]);
    }
}