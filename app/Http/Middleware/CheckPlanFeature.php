<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPlanFeature
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $featureSlug): Response
    {
        $user = $request->user();
        
        if (!$user || !$user->company) {
            return redirect()->route('login');
        }

        $company = $user->company;

        if (!$company->hasActiveSubscription()) {
            return redirect()->route('subscription.billing')->with('error', 'Your subscription has expired. Please renew to continue.');
        }

        if (!$company->hasFeature($featureSlug)) {
            return redirect()->route('subscription.billing')->with('error', 'Please upgrade your plan to access this feature.');
        }

        return $next($request);
    }
}
