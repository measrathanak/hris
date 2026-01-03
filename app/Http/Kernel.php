'api' => [
    \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
    'throttle:api',
    \Illuminate\Routing\Middleware\SubstituteBindings::class,
],
'auth' => \App\Http\Middleware\Authenticate::class,
'permission' => \App\Http\Middleware\PermissionMiddleware::class,


