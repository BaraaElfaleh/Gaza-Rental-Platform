<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CacheResponse
{
    private const VERSION_KEY = 'response_cache:version';

    public function handle(Request $request, Closure $next, int $ttl = 300): Response
    {
        // Only guest GET requests: logged-in pages are private
        if (! $request->isMethod('GET') || $request->user() || $this->hasFlashData($request)) {
            return $next($request);
        }

        $key = 'response_cache:'.Cache::get(self::VERSION_KEY, 0).':'.sha1(implode('|', [
            $request->fullUrl(),
            app()->getLocale(),
            $request->expectsJson() ? 'json' : 'html',
        ]));

        if ($cached = Cache::get($key)) {
            return response($cached['content'], 200, [
                'Content-Type' => $cached['type'],
                'X-Cache' => 'HIT',
            ]);
        }

        $response = $next($request);

        if ($this->isCacheable($request, $response)) {
            Cache::put($key, [
                'content' => $response->getContent(),
                'type' => $response->headers->get('Content-Type', 'text/html; charset=UTF-8'),
            ], $ttl);

            $response->headers->set('X-Cache', 'MISS');
        }

        return $response;
    }

    /** Makes every cached response stale. Old entries expire by their TTL. */
    public static function flush(): void
    {
        Cache::increment(self::VERSION_KEY);
    }

    private function hasFlashData(Request $request): bool
    {
        return $request->hasSession()
            && ($request->session()->get('_flash.old', []) !== []
                || $request->session()->get('_flash.new', []) !== []);
    }

    private function isCacheable(Request $request, Response $response): bool
    {
        $content = $response->getContent();

        if ($response->getStatusCode() !== 200 || $content === false || $this->hasFlashData($request)) {
            return false;
        }

        // A page with a CSRF token belongs to one visitor, never share it
        return ! ($request->hasSession() && str_contains($content, (string) $request->session()->token()));
    }
}
