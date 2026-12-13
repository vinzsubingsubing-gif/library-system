<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\{Arr, Str};
use Illuminate\Support\Facades\Log;

class LogSuspiciousInput
{
    public function handle($request, Closure $next)
    {
        $pattern = '/(<script|onerror\s*=|onload\s*=|javascript:|union\s+select|\bor\b\s+\d+=\d+|sleep\(|\.\.\/|\/etc\/passwd)/i';

        foreach (Arr::dot($request->except(['password', 'password_confirmation', 'current_password', '_token'])) as $key => $val) {
            if (is_string($val) && preg_match($pattern, $val)) {
                Log::channel('security')->warning('Suspicious input', [
                    'field'   => $key,
                    'value'   => Str::limit($val, 200),
                    'ip'      => $request->ip(),
                    'user_id' => optional($request->user())->id,
                    'url'     => $request->fullUrl(),
                ]);
            }
        }
        return $next($request);
    }
}
