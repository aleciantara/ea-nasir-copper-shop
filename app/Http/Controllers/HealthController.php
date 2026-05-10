<?php

namespace App\Http\Controllers;

class HealthController extends Controller
{
    public function show(): array
    {
        return [
            'status' => 'ok',
            'app' => config('app.name'),
            'env' => config('app.env'),
            'time' => now()->toIso8601String(),
        ];
    }
}
