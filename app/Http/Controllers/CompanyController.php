<?php

namespace App\Http\Controllers;

use App\Http\Requests\Master\CompanyRequest;
use App\Http\Resources\Master\CompanyResource;
use App\Models\MCompany;
use App\Services\ActivityLogService;
use App\Services\IdGeneratorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CompanyController extends Controller
{
    public function __construct(
        protected IdGeneratorService $idGenerator,
        protected ActivityLogService $activityLog
    ) {}

    public function index(Request $request): Response
    {
        $perPage = (int) $request->input('per_page', 15);
        $search = trim((string) ($request->input('search') ?: $request->input('keyword', '')));

        $query = MCompany::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('CompanyID', 'like', "%{$search}%")
                  ->orWhere('CompanyName', 'like', "%{$search}%")
                  ->orWhere('CompanyAddress', 'like', "%{$search}%")
                  ->orWhere('CompanyCity', 'like', "%{$search}%")
                  ->orWhere('CompanyCountry', 'like', "%{$search}%")
                  ->orWhere('CompanyInitial', 'like', "%{$search}%");
            });
        }

        if (DB::connection()->getDriverName() === 'mysql' || DB::connection()->getDriverName() === 'mariadb') {
            $query->orderByRaw('CAST(CompanyID AS UNSIGNED) DESC')
                  ->orderBy('CompanyID', 'DESC');
        } else {
            $query->orderBy('id', 'DESC');
        }

        $companies = $query->paginate($perPage)->withQueryString();

        return Inertia::render('Master/Company/Index', [
            'menu' => 'company',
            'data' => CompanyResource::collection($companies)->response()->getData(true),
            'filters' => [
                'search' => $search,
                'per_page' => $perPage,
            ],
        ]);
    }

    public function create(?string $id = null): Response|RedirectResponse
    {
        $company = null;
        $nextId = '';

        if (!empty($id)) {
            $found = MCompany::with(['userAdd:id,name', 'userEdit:id,name'])
                ->where('CompanyID', $id)
                ->first();

            if (!$found) {
                return redirect()->route('company')->with('error', 'Data perusahaan tidak ditemukan.');
            }

            $company = (new CompanyResource($found))->resolve();
        } else {
            $nextAi = $this->idGenerator->getNextAutoIncrement('m_company');
            if ($nextAi) {
                $nextId = $this->idGenerator->generateMasterCode($nextAi, ['C', 'C.2']);
            }
        }

        return Inertia::render('Master/Company/Form', [
            'menu' => 'company',
            'isEdit' => !empty($id),
            'nextId' => $nextId,
            'company' => $company,
        ]);
    }

    public function store(CompanyRequest $request): RedirectResponse
    {
        $isEdit = $request->input('is_edit') === 'true' || $request->boolean('is_edit');
        $idKey = $request->input('id_key');
        $userId = Auth::id();
        $userName = Auth::user()?->name ?? '';

        if ($isEdit) {
            $company = MCompany::where('CompanyID', $idKey)->first();
            if (!$company) {
                return redirect()->route('company')->with('error', 'Data perusahaan tidak ditemukan.');
            }

            $company->CompanyName = $request->input('CompanyName');
            $company->CompanyAddress = $request->input('CompanyAddress');
            $company->CompanyCity = $request->input('CompanyCity');
            $company->CompanyCountry = $request->input('CompanyCountry');
            $company->CompanyInitial = $request->input('CompanyInitial');
            $company->Remark = $request->input('Remark');
            if ($userId) {
                $company->UserModified = (string) $userId;
            }
            $company->save();

            $this->activityLog->record(
                "{$userName} melakukan pengeditan data Master Perusahaan/Supplier. ID : {$company->CompanyID}",
                $userId
            );

            return redirect()->route('company')->with('success', 'Data perusahaan berhasil diperbarui.');
        }

        $company = new MCompany();
        $company->CompanyID = (string) mt_rand();
        $company->CompanyName = $request->input('CompanyName');
        $company->CompanyAddress = $request->input('CompanyAddress');
        $company->CompanyCity = $request->input('CompanyCity');
        $company->CompanyCountry = $request->input('CompanyCountry');
        $company->CompanyInitial = $request->input('CompanyInitial');
        $company->Remark = $request->input('Remark');
        if ($userId) {
            $company->UserRecord = (string) $userId;
        }
        $company->save();

        $company = MCompany::where('id', $company->id)->first();
        $company->CompanyID = $this->idGenerator->generateMasterCode((int) $company->id, ['C', 'C.2']);
        $company->save();

        $this->activityLog->record(
            "{$userName} melakukan penambahan data Master Perusahaan/Supplier. ID : {$company->CompanyID}",
            $userId
        );

        return redirect()->route('company')->with('success', 'Data perusahaan berhasil ditambahkan.');
    }

    public function show(string $id): Response|RedirectResponse
    {
        $company = MCompany::with(['userAdd:id,name', 'userEdit:id,name'])
            ->where('CompanyID', $id)
            ->first();

        if (!$company) {
            return redirect()->route('company')->with('error', 'Data perusahaan tidak ditemukan.');
        }

        return Inertia::render('Master/Company/Show', [
            'menu' => 'company',
            'company' => (new CompanyResource($company))->resolve(),
        ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $company = MCompany::where('CompanyID', $request->input('id'))->first();
        if (!$company) {
            return redirect()->back()->with('error', 'Data perusahaan tidak ditemukan.');
        }

        $deletedId = $company->CompanyID;
        $company->delete();

        $userName = Auth::user()?->name ?? '';
        $this->activityLog->record(
            "{$userName} melakukan penghapusan data Master Perusahaan/Supplier. ID : {$deletedId}",
            Auth::id()
        );

        return redirect()->route('company')->with('success', "Data perusahaan [{$deletedId}] berhasil dihapus.");
    }

    public function findCompanyCity(Request $request): JsonResponse
    {
        $term = trim((string) $request->input('q', ''));
        if ($term === '') {
            return response()->json([]);
        }

        $items = MCompany::where('CompanyCity', 'like', "%{$term}%")
            ->select('CompanyCity')
            ->groupBy('CompanyCity')
            ->limit(15)
            ->get()
            ->map(fn ($row) => ['id' => $row->CompanyCity, 'text' => $row->CompanyCity]);

        return response()->json($items);
    }

    public function findCompanyCountry(Request $request): JsonResponse
    {
        $term = trim((string) $request->input('q', ''));
        if ($term === '') {
            return response()->json([]);
        }

        $items = MCompany::where('CompanyCountry', 'like', "%{$term}%")
            ->select('CompanyCountry')
            ->groupBy('CompanyCountry')
            ->limit(15)
            ->get()
            ->map(fn ($row) => ['id' => $row->CompanyCountry, 'text' => $row->CompanyCountry]);

        return response()->json($items);
    }
}
