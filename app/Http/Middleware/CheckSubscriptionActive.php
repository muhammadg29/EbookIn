<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscriptionActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $hasActive = $user->subscriptions()
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->exists();

        if (! $hasActive) {
            return redirect()->route('user.subscribe')
                ->with('warning', 'Subscription Anda tidak aktif. Silakan subscribe untuk melanjutkan membaca.');
        }

        return $next($request);
    }
}
