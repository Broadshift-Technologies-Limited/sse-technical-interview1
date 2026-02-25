<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ChangePasswordRateLimit
{
    public function handle(Request $request, Closure $next)
    {
        
    }
}