<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyCheck
{
    /**
     * Handle an incoming request.
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next): Response
    {
        $goAhead = true;
        if ($request->hasHeader('KEY')) {
            //if the request has header
            $requestKey = $request->header('KEY');
            if ($requestKey != config('constant.api_key')) {
                //if both values dont match then
                $goAhead = false;
            }
        } else {
            $goAhead = false;
        }

        if (! $goAhead) {
            return response()->json([
                'status' => false,
                'message' => 'Key not found',
            ]);
        }

        return $next($request);
    }
}
