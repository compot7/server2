<?php

namespace App\Http\Middleware;

use App\Models\Path;
use Closure;
use Illuminate\Http\Request;

class StatMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $path = new Path;
        $path->url = $request->url();
        $path->save();

        return $next($request);
    }
}
