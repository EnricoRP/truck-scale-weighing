<?php

namespace App\Http\Controllers;

use App\Http\Requests\Master\ChangePasswordRequest;
use App\Http\Requests\Master\UserRequest;
use App\Http\Resources\Master\UserResource;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function __construct(protected ActivityLogService $activityLog) {}

    public function index(Request $request): Response
    {
        $perPage = (int) $request->input('per_page', 15);
        $search = trim((string) ($request->input('search') ?: $request->input('keyword', '')));

        $query = User::orderBy('id', 'desc');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate($perPage)->withQueryString();

        return Inertia::render('Master/User/Index', [
            'menu' => 'user',
            'data' => UserResource::collection($users)->response()->getData(true),
            'filters' => [
                'search' => $search,
                'per_page' => $perPage,
            ],
        ]);
    }

    public function create(?int $id = null): Response|RedirectResponse
    {
        $user = null;
        if (!empty($id)) {
            $found = User::find($id);
            if (!$found) {
                return redirect()->route('user')->with('error', 'Data user tidak ditemukan.');
            }
            $user = (new UserResource($found))->resolve();
        }

        return Inertia::render('Master/User/Form', [
            'menu' => 'user',
            'isEdit' => !empty($id),
            'user' => $user,
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $isEdit = $request->input('is_edit') === 'true' || $request->boolean('is_edit');
        $actorName = Auth::user()?->name ?? '';

        if ($isEdit) {
            $user = User::find($request->input('id_key'));
            if (!$user) {
                return redirect()->route('user')->with('error', 'Data user tidak ditemukan.');
            }

            $user->name = $request->input('name');
            $user->user_level = (int) $request->input('user_level');
            $user->email = $request->input('email');
            $user->save();

            $this->activityLog->record(
                "{$actorName} melakukan pengeditan data Master User. ID : {$user->id}",
                Auth::id()
            );

            return redirect()->route('user')->with('success', 'Data user berhasil diperbarui.');
        }

        $user = User::create([
            'name' => $request->input('name'),
            'user_level' => (int) $request->input('user_level'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
        ]);

        $this->activityLog->record(
            "{$actorName} melakukan penambahan data Master User. ID : {$user->id}",
            Auth::id()
        );

        return redirect()->route('user')->with('success', 'Data user berhasil ditambahkan.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = User::find($request->input('id'));
        if (!$user) {
            return redirect()->back()->with('error', 'Data user tidak ditemukan.');
        }

        $deletedId = $user->id;
        $user->delete();

        $actorName = Auth::user()?->name ?? '';
        $this->activityLog->record(
            "{$actorName} melakukan penghapusan data Master User. ID : {$deletedId}",
            Auth::id()
        );

        return redirect()->route('user')->with('success', 'Data user berhasil dihapus.');
    }

    public function changePassword(): Response|RedirectResponse
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        return Inertia::render('Master/User/ChangePassword', [
            'menu' => 'user',
            'user' => (new UserResource($user))->resolve(),
        ]);
    }

    public function changePasswordSave(ChangePasswordRequest $request): RedirectResponse
    {
        $user = User::find($request->input('id'));
        if (!$user) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        $targetRoute = Auth::user()?->isSuperadmin() ? 'user' : (Auth::user()?->isOperator() ? 'weighing' : 'home');
        return redirect()->route($targetRoute)->with('success', 'Password berhasil diubah.');
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $user = User::find($request->input('id'));
        if (!$user) {
            return redirect()->route('user')->with('error', 'Data tidak ditemukan.');
        }

        $user->password = Hash::make($user->email);
        $user->save();

        return redirect()->route('user')->with('success', 'Password berhasil direset. Password sama dengan username.');
    }
}
