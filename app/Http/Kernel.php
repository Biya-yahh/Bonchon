protected $routeMiddleware = [
    // ... other middleware
    'check.status' => \App\Http\Middleware\CheckUserStatus::class,
];