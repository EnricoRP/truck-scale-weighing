<?php

namespace App\Http\Controllers;

use App\Http\Requests\Master\MaterialRequest;
use App\Http\Resources\Master\MaterialResource;
use App\Models\MMaterial;
use App\Services\ActivityLogService;
use App\Services\IdGeneratorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class MaterialController extends Controller
{
    public function __construct(
        protected IdGeneratorService $idGenerator,
        protected ActivityLogService $activityLog
    ) {}

    public function index(Request $request): Response
    {
        $perPage = (int) $request->input('per_page', 15);
        $search = trim((string) ($request->input('search') ?: $request->input('keyword', '')));

        $query = MMaterial::orderBy('id', 'desc');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('MaterialID', 'like', "%{$search}%")
                  ->orWhere('MaterialName', 'like', "%{$search}%")
                  ->orWhere('Type', 'like', "%{$search}%")
                  ->orWhere('Category', 'like', "%{$search}%");
            });
        }

        $materials = $query->paginate($perPage)->withQueryString();

        return Inertia::render('Master/Material/Index', [
            'menu' => 'material',
            'data' => MaterialResource::collection($materials)->response()->getData(true),
            'filters' => [
                'search' => $search,
                'per_page' => $perPage,
            ],
        ]);
    }

    public function create(?string $id = null): Response|RedirectResponse
    {
        $material = null;
        $nextId = '';

        if (!empty($id)) {
            $found = MMaterial::with(['userAdd:id,name', 'userEdit:id,name'])
                ->where('MaterialID', $id)
                ->first();

            if (!$found) {
                return redirect()->route('material')->with('error', 'Data material tidak ditemukan.');
            }

            $material = (new MaterialResource($found))->resolve();
        } else {
            $nextAi = $this->idGenerator->getNextAutoIncrement('m_material');
            if ($nextAi) {
                $nextId = $this->idGenerator->generateMasterCode($nextAi, ['M', 'N']);
            }
        }

        return Inertia::render('Master/Material/Form', [
            'menu' => 'material',
            'isEdit' => !empty($id),
            'nextId' => $nextId,
            'material' => $material,
        ]);
    }

    public function store(MaterialRequest $request): RedirectResponse
    {
        $isEdit = $request->input('is_edit') === 'true' || $request->boolean('is_edit');
        $idKey = $request->input('id_key');
        $userId = Auth::id();
        $userName = Auth::user()?->name ?? '';

        if ($isEdit) {
            $material = MMaterial::where('MaterialID', $idKey)->first();
            if (!$material) {
                return redirect()->route('material')->with('error', 'Data material tidak ditemukan.');
            }

            $material->MaterialName = $request->input('MaterialName');
            $material->Type = $request->input('Type');
            $material->Category = $request->input('Category');
            $material->Remark = $request->input('Remark');
            if ($userId) {
                $material->UserModified = (string) $userId;
            }
            $material->save();

            $this->activityLog->record(
                "{$userName} melakukan pengeditan data Master Material. ID : {$material->MaterialID}",
                $userId
            );

            return redirect()->route('material')->with('success', 'Data material berhasil diperbarui.');
        }

        $material = new MMaterial();
        $material->MaterialID = (string) mt_rand();
        $material->MaterialName = $request->input('MaterialName');
        $material->Type = $request->input('Type');
        $material->Category = $request->input('Category');
        $material->Remark = $request->input('Remark');
        if ($userId) {
            $material->UserRecord = (string) $userId;
        }
        $material->save();

        $material = MMaterial::where('id', $material->id)->first();
        $material->MaterialID = $this->idGenerator->generateMasterCode((int) $material->id, ['M', 'N']);
        $material->save();

        $this->activityLog->record(
            "{$userName} melakukan penambahan data Master Material. ID : {$material->MaterialID}",
            $userId
        );

        return redirect()->route('material')->with('success', 'Data material berhasil ditambahkan.');
    }

    public function show(string $id): Response|RedirectResponse
    {
        $material = MMaterial::with(['userAdd:id,name', 'userEdit:id,name'])
            ->where('MaterialID', $id)
            ->first();

        if (!$material) {
            return redirect()->route('material')->with('error', 'Data material tidak ditemukan.');
        }

        return Inertia::render('Master/Material/Show', [
            'menu' => 'material',
            'material' => (new MaterialResource($material))->resolve(),
        ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $material = MMaterial::where('MaterialID', $request->input('id'))->first();
        if (!$material) {
            return redirect()->back()->with('error', 'Data material tidak ditemukan.');
        }

        $deletedId = $material->MaterialID;
        $material->delete();

        $userName = Auth::user()?->name ?? '';
        $this->activityLog->record(
            "{$userName} melakukan penghapusan data Master Material. ID : {$deletedId}",
            Auth::id()
        );

        return redirect()->route('material')->with('success', "Data material [{$deletedId}] berhasil dihapus.");
    }

    public function findCategory(Request $request): JsonResponse
    {
        $term = trim((string) $request->input('q', ''));
        if ($term === '') {
            return response()->json([]);
        }

        $items = MMaterial::where('Category', 'like', "%{$term}%")
            ->select('Category')
            ->groupBy('Category')
            ->limit(15)
            ->get()
            ->map(fn ($row) => ['id' => $row->Category, 'text' => $row->Category]);

        return response()->json($items);
    }

    public function findType(Request $request): JsonResponse
    {
        $term = trim((string) $request->input('q', ''));
        if ($term === '') {
            return response()->json([]);
        }

        $items = MMaterial::where('Type', 'like', "%{$term}%")
            ->select('Type')
            ->groupBy('Type')
            ->limit(15)
            ->get()
            ->map(fn ($row) => ['id' => $row->Type, 'text' => $row->Type]);

        return response()->json($items);
    }
}
