<?php

namespace App\Http\Middleware;

use App\Contracts\VideoSessionServiceContract;
use App\Exceptions\VideoSessionException;
use Closure;
use Illuminate\Http\Request;

class ValidateVideoSession
{
    public function handle(Request $request, Closure $next)
    {
        try {
            $session = app(VideoSessionServiceContract::class)
                ->validate(
                    $request->route('session'),
                    $request->ip(),
                    $request->userAgent()
                );
            $request->attributes->set('videoSession', $session);
            return $next($request);
        }catch (VideoSessionException $exception){
            \Log::warning("Video session expired or  invalid: {$request->route('session')}");
            abort($exception->getCode(), $exception->getMessage());
        }
    }
}
