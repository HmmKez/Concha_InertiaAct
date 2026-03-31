<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class StoreBackLink
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('get') && !$request->ajax()) {
            session(['back_link' => url()->current()]);
        }
        return $next($request);
    }
}