
protected $routeMiddleware = [
    // ...
    'perm' => \App\Http\Middleware\EnsurePermission::class,
];
