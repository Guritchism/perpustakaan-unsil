<?php

namespace App\Http\Middleware;

use App\Services\VisitorService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    protected VisitorService $visitorService;

    public function __construct(VisitorService $visitorService)
    {
        $this->visitorService = $visitorService;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Track only successful GET requests returning HTML responses
        if ($request->isMethod('GET') 
            && $response->getStatusCode() === 200 
            && str_contains(strtolower($response->headers->get('Content-Type') ?? ''), 'text/html')
            && !$request->is('admin*')
            && !$request->is('livewire*')
            && !$request->is('api*')
            && !$request->is('storage*')
            && !$request->is('login')
            && !$request->is('logout')
            && !$request->is('password-reset*')
            && !$request->routeIs('up') // health check
        ) {
            // Check for file extensions (avoiding tracking assets or files that bypass web group but hit laravel)
            $path = $request->getPathInfo();
            $extension = pathinfo($path, PATHINFO_EXTENSION);
            
            if (empty($extension)) {
                $lastTracked = session('last_tracked_visit');
                $interval = config('services.visitor.track_interval', 900);

                if (!$lastTracked || (time() - $lastTracked) >= $interval) {
                    $this->visitorService->recordVisit($request->ip(), $request->userAgent());
                    session(['last_tracked_visit' => time()]);
                }
            }
        }

        return $response;
    }
}
