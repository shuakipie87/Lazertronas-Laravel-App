<?php namespace App\Http\Middleware;

use Closure;
use Auth;

class AdminMiddleware
{

    /**
     * Run the request filter.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/admin');
        }
        return $next($request);
    }

}