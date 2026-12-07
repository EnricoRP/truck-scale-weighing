<?php

namespace App\Http\Controllers;

use App\Models\Logs;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ActivityController extends Controller
{
    public function index(Request $request): Response
    {
        $perPage = (int) $request->input('per_page', 50);
        $search = trim((string) $request->input('search', ''));

        $query = Logs::with('user:id,name')->orderBy('id', 'desc');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('logs', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $logs = $query->paginate($perPage)->withQueryString();

        $logs->getCollection()->transform(fn (Logs $log) => [
            'id' => $log->id,
            'user_name' => $log->user?->name ?? '-',
            'logs' => $log->logs,
            'created_at' => $log->created_at?->format('H:i, d F Y'),
        ]);

        return Inertia::render('Activity/Index', [
            'menu' => 'dashboard',
            'data' => $logs,
            'filters' => [
                'search' => $search,
                'per_page' => $perPage,
            ],
        ]);
    }
}
