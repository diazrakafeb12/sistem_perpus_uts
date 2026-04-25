protected $routeMiddleware = [
    'auth' => \App\Http\Middleware\Authenticate::class,
    'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

    // ini tambahan kamu
    'role' => \App\Http\Middleware\RoleMiddleware::class,
];