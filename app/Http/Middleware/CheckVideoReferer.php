<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckVideoReferer
{
    public function handle(Request $request, Closure $next)
    {
        $referer = $request->header('referer');
        $currentHost = $request->getHost();
        if (!$referer) {
            return response('Direct access not allowed', 403);
        }
        $refererHost = parse_url($referer, PHP_URL_HOST);

        if ($refererHost !== $currentHost) {
            return response('Hotlinking not allowed', 403);
        }

        return $next($request);
    }
}
