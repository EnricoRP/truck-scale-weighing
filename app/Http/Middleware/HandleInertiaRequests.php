<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'user_level' => (int) $user->user_level,
                    'role_label' => $user->role_label,
                ] : null,
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'warning' => fn () => $request->session()->get('warning'),
                'info' => fn () => $request->session()->get('info'),
            ],
            'csrf_token' => csrf_token(),
            'ws_config' => [
                'ws_server' => config('values.ws_server'),
                'ws_port' => config('values.ws_port'),
                'ws_path' => config('values.ws_path', '/websocket'),
                'plc_http_url' => config('values.plc_http_url'),
            ],
        ];
    }
}
