<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckReferer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $referer = $request->headers->get('referer');

        if ($referer) {
            $allowed_base_domains = ['eschool.iq', 'eschool.creativeadvtech.ml', 'localhost']; // Add your base domains here

            $referer_domain = parse_url($referer, PHP_URL_HOST);

            $isAllowed = false;
            foreach ($allowed_base_domains as $base_domain) {
                if (str_ends_with($referer_domain, $base_domain)) {
                    $isAllowed = true;
                    break;
                }
            }

            if (!$isAllowed) {
                // If the referer is not a subdomain or one of the base domains, block the request
                return response('Invalid referer', 403); // Forbidden
            }
        }

        return $next($request);
    }
}
