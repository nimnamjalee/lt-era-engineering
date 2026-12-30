<?php

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TrackWebsiteVisitors
{
    public function handle(Request $request, Closure $next): Response
    {
        // Continue request first.
        $response = $next($request);

        // Track only normal website page visits.
        if (
            !$request->isMethod('GET') ||
            $request->expectsJson() ||
            $request->ajax() ||
            $response->getStatusCode() >= 400
        ) {
            return $response;
        }

        // Do not count admin users.
        if (Auth::check() && Auth::user()->is_admin) {
            return $response;
        }

        // Do not track admin pages.
        if ($request->is('admin') || $request->is('admin/*')) {
            return $response;
        }

        // Do not track framework or technical routes.
        if (
            $request->is('login') ||
            $request->is('register') ||
            $request->is('up') ||
            $request->is('sanctum/*')
        ) {
            return $response;
        }

        // Get or create a visitor ID.
        $visitorId = $request->cookie('website_visitor_id');

        if (!$visitorId || !Str::isUuid($visitorId)) {
            $visitorId = (string) Str::uuid();
        }

        // Store page visit.
        SiteVisit::create([
            'visitor_id' => hash('sha256', $visitorId),
            'page' => '/' . ltrim($request->path(), '/'),
            'ip_address' => $request->ip(),
            'user_agent' => substr(
                (string) $request->userAgent(),
                0,
                5000
            ),
            'referer' => $request->headers->get('referer')
                ? substr($request->headers->get('referer'), 0, 2000)
                : null,
        ]);

        // Save visitor ID in browser for one year.
        $response->headers->setCookie(
            cookie(
                'website_visitor_id',
                $visitorId,
                60 * 24 * 365,
                '/',
                null,
                $request->isSecure(),
                true,
                false,
                'lax'
            )
        );

        return $response;
    }
}
