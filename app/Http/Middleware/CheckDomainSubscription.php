<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\Response;

class CheckDomainSubscription
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = 'dentherapistmsia.com';

        $cacheKey = 'subscription_status_' . $host;
        
        $subscription = Cache::remember($cacheKey, now()->addDay(), function () use ($host) {
            try {
                // Connect to the master database to verify the domain
                return DB::connection('master_db')
                    ->table('custom_subscriptions')
                    ->where('domain', $host)
                    ->first();
            } catch (\Exception $e) {
                // If it can't connect to master DB, log error and fail safely
                \Log::error('Cross-DB Connection Error: ' . $e->getMessage());
                abort(500, 'Unable to verify domain subscription status.');
            }
        });

        // 1. If the domain isn't in the master system at all
        if (!$subscription) {
            return response()->view('errors.suspended', ['domain' => $host], 403);
        }

        // 2. Check Expiration and Active Status
        $expirationDate = Carbon::parse($subscription->expiration_date);

        // 3. If status is not active or date is in the past, show suspended page
        if ($subscription->status !== 'active' || $expirationDate->isPast()) {
            return response()->view('errors.suspended', ['domain' => $host], 403);
        }

        // 4. If everything is fine, proceed to load the client site
        return $next($request);
    }
}