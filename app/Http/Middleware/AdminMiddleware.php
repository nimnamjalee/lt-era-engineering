<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // User login වෙලා නැත්නම් Login page එකට යවන්න
        if (!auth()->check()) {
            return redirect()->route('admin.login');
        }

        // Login වෙලා ඉන්නේ Admin කෙනෙක්ද බලන්න
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
