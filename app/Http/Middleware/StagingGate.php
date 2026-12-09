<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Non-production safety: tells search engines not to index, and (when STAGING_BASIC_AUTH="user:pass"
 * is set) puts the whole site behind a browser password prompt.
 */
class StagingGate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->isProduction()) {
            return $next($request);
        }

        $creds = (string) config('gilbey.staging_basic_auth');
        if ($creds !== '' && ! app()->runningUnitTests()) {
            [$user, $pass] = array_pad(explode(':', $creds, 2), 2, '');
            $ok = hash_equals($user, (string) $request->getUser()) && hash_equals($pass, (string) $request->getPassword());
            if (! $ok) {
                return response('Staging site: authorization required.', 401, ['WWW-Authenticate' => 'Basic realm="Gilbey staging"']);
            }
        }

        $response = $next($request);
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}
