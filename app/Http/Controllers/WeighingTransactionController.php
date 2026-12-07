<?php

namespace App\Http\Controllers;

use App\Http\Requests\Weighing\CreateManualWeighingRequest;
use App\Http\Requests\Weighing\StoreWeighingRequest;
use App\Models\MCompany;
use App\Models\MMaterial;
use App\Models\TTransaction;
use App\Services\ActivityLogService;
use App\Services\IdGeneratorService;
use App\Support\DateHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class WeighingTransactionController extends Controller
{
    public function __construct(
        protected IdGeneratorService $idGenerator,
        protected ActivityLogService $activityLog
    ) {}

    public function index(): Response
    {
        $today = date('Y.m.d');
        $todayDate = date('d-m-Y');

        $currentData = $this->findOrCreateDraftTransaction($today);

        $dataNotComplete = TTransaction::with('company:CompanyID,CompanyName')
            ->where('Status', 'open')
            ->where('Void', 0)
            ->orderBy('id', 'desc')
            ->orderBy('dtRecord', 'desc')
            ->get()
            ->map(fn (TTransaction $t) => $this->formatOpenRow($t));

        return Inertia::render('Weighing/Index', [
            'menu' => 'weighing',
            'todayDate' => $todayDate,
            'currentData' => [
                'id' => $currentData->id,
                'TransactionID' => $currentData->TransactionID,
                'TransactionDate' => $currentData->TransactionDate,
            ],
            'dataNotComplete' => $dataNotComplete,
            'companies' => $this->companyOptions(),
            'materials' => $this->materialOptions(),
        ]);
    }

    public function indexTwo(): Response
    {
        $dataNotComplete = TTransaction::with('company:CompanyID,CompanyName')
            ->where('Status', 'open')
            ->where('Void', 0)
            ->orderBy('id', 'desc')
            ->orderBy('dtRecord', 'desc')
            ->get()
            ->map(fn (TTransaction $t) => $this->formatOpenRow($t));

        return Inertia::render('Weighing/IndexTwo', [
            'menu' => 'weighing',
            'todayDate' => date('d-m-Y'),
            'dataNotComplete' => $dataNotComplete,
            'companies' => $this->companyOptions(),
            'materials' => $this->materialOptions(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Weighing/Add', [
            'menu' => 'weighing',
            'todayDate' => date('d-m-Y'),
            'companies' => $this->companyOptions(),
            'materials' => $this->materialOptions(),
        ]);
    }

    public function createStore(CreateManualWeighingRequest $request): JsonResponse
    {
        $date = DateHelper::parseDisplayDate($request->input('TransactionDate'));
        $todayPrefix = $date->format('Y.m.d');
        $datetime = $date->format('Y-m-d H:i:s');

        $new = new TTransaction();
        $new->TransactionID = 'new';
        $new->TransactionDate = $datetime;
        $new->TransactionDateOut = $datetime;
        $new->TruckNo = strtoupper((string) $request->input('TruckNo'));
        $new->CompanyID = $request->input('CompanyID');
        $new->MaterialID = $request->input('MaterialID');
        $new->DriverName = $request->input('DriverName');
        $new->Remark1 = $request->input('Remark1');
        $new->Gross = (float) $request->input('Gross');
        $new->Tare = (float) $request->input('Tare');
        $new->Nett = (float) $request->input('Nett');
        $new->Status = 'close';

        if (Auth::check()) {
            $new->UserRecord = (string) Auth::id();
        }

        $new->save();

        $new->TransactionID = $this->idGenerator->generateTransactionId((int) $new->id, $todayPrefix);
        $new->save();

        return response()->json([
            'status' => 'success',
            'message' => 'data created',
            'saved_data' => $new,
        ]);
    }

    public function store(StoreWeighingRequest $request): JsonResponse
    {
        $data = [
            'status' => 'failed',
            'message' => 'failed to save data',
            'saved_data' => null,
            'new_data' => null,
        ];

        $saveData = TTransaction::where('TransactionID', $request->input('TransactionID'))->first();
        if (!$saveData) {
            return response()->json($data);
        }

        $companyName = MCompany::where('CompanyID', $request->input('CompanyID'))->value('CompanyName') ?? '-';
        $materialName = MMaterial::where('MaterialID', $request->input('MaterialID'))->value('MaterialName') ?? '-';

        $userId = Auth::id();
        $actorName = Auth::user()?->name ?? '';
        $log = $actorName;

        if (empty($saveData->Status)) {
            $saveData->Status = 'open';
            $saveData->TransactionDate = date('Y-m-d H:i:s');
            $saveData->Gross = (float) $request->input('Gross', 0);
            if ($userId) {
                $saveData->UserRecord = (string) $userId;
            }
            $log .= ' melakukan penimbangan 1. PERUSAHAAN : ' . $companyName
                . ', MATERIAL : ' . $materialName
                . '. Gross : ' . number_format($saveData->Gross, 2, ',', '.') . ' Kg';
        } else {
            $saveData->Status = 'close';
            $saveData->TransactionDateOut = date('Y-m-d H:i:s');
            $saveData->Tare = (float) $request->input('Tare', 0);
            $saveData->Nett = (float) $request->input('Nett', 0);
            if ($userId) {
                $saveData->UserModified = (string) $userId;
            }
            $log .= ' melakukan penimbangan 2. PERUSAHAAN : ' . $companyName
                . ', MATERIAL : ' . $materialName
                . '. Tare : ' . number_format($saveData->Tare, 2, ',', '.')
                . ' Kg | Nett : ' . number_format($saveData->Nett, 2, ',', '.') . ' Kg';
        }

        $saveData->TruckNo = strtoupper((string) $request->input('TruckNo'));
        $saveData->CompanyID = $request->input('CompanyID');
        $saveData->MaterialID = $request->input('MaterialID');
        $saveData->DriverName = $request->input('DriverName');
        $saveData->Remark1 = $request->input('Remark1');

        if ($saveData->save()) {
            $nextDraft = $this->findOrCreateDraftTransaction(date('Y.m.d'));
            $data['new_data'] = $nextDraft;
            $data['saved_data'] = $saveData;
            $data['status'] = 'success';
            $data['message'] = 'data saved';

            $this->activityLog->record($log, $userId);
        }

        return response()->json($data);
    }

    public function show(Request $request): JsonResponse
    {
        $findData = TTransaction::leftJoin('m_company', 'm_company.CompanyID', '=', 't_transaction.CompanyID')
            ->leftJoin('m_material', 'm_material.MaterialID', '=', 't_transaction.MaterialID')
            ->where('t_transaction.TransactionID', $request->input('TransactionID'))
            ->where('t_transaction.Void', 0)
            ->select('t_transaction.*', 'm_material.MaterialName', 'm_company.CompanyName')
            ->first();

        return response()->json([
            'data_sent' => $request->all(),
            'status' => $findData ? 'success' : 'failed',
            'message' => $findData ? 'success find data' : 'failed to find data',
            'data' => $findData,
        ]);
    }

    public function showByTruckNum(Request $request): JsonResponse
    {
        $findData = TTransaction::leftJoin('m_company', 'm_company.CompanyID', '=', 't_transaction.CompanyID')
            ->leftJoin('m_material', 'm_material.MaterialID', '=', 't_transaction.MaterialID')
            ->where('t_transaction.TruckNo', $request->input('TruckNo'))
            ->where('t_transaction.Status', 'open')
            ->where('t_transaction.Void', 0)
            ->select('t_transaction.*', 'm_material.MaterialName', 'm_company.CompanyName')
            ->orderBy('t_transaction.id', 'DESC')
            ->first();

        return response()->json([
            'data_sent' => $request->all(),
            'status' => $findData ? 'success' : 'failed',
            'message' => $findData ? 'success find data' : 'failed to find data',
            'data' => $findData,
        ]);
    }

    public function checkByTruckNum(Request $request): JsonResponse
    {
        $count = TTransaction::where('TruckNo', $request->input('TruckNo'))
            ->where('Status', 'open')
            ->where('Void', 0)
            ->count();

        return response()->json([
            'data_sent' => $request->all(),
            'status' => 'success',
            'message' => 'success count data',
            'data_count' => $count,
        ]);
    }

    public function findCompany(Request $request): JsonResponse
    {
        $term = trim((string) $request->input('q', ''));
        if ($term === '') {
            return response()->json([]);
        }

        $items = MCompany::where('CompanyName', 'like', "%{$term}%")
            ->limit(15)
            ->get(['CompanyID', 'CompanyName'])
            ->map(fn ($c) => ['id' => $c->CompanyID, 'text' => $c->CompanyName]);

        return response()->json($items);
    }

    public function findMaterial(Request $request): JsonResponse
    {
        $term = trim((string) $request->input('q', ''));
        if ($term === '') {
            return response()->json([]);
        }

        $items = MMaterial::where('MaterialName', 'like', "%{$term}%")
            ->limit(15)
            ->get(['MaterialID', 'MaterialName'])
            ->map(fn ($m) => ['id' => $m->MaterialID, 'text' => $m->MaterialName]);

        return response()->json($items);
    }

    public function getNotComplete(): JsonResponse
    {
        $rows = TTransaction::leftJoin('m_company', 'm_company.CompanyID', '=', 't_transaction.CompanyID')
            ->where('t_transaction.Status', 'open')
            ->where('t_transaction.Void', 0)
            ->orderBy('t_transaction.id', 'desc')
            ->orderBy('t_transaction.dtRecord', 'desc')
            ->select('t_transaction.*', 'm_company.CompanyName')
            ->get();

        return response()->json([
            'status' => $rows->isEmpty() ? 'failed' : 'success',
            'message' => $rows->isEmpty() ? 'failed fetch data' : 'success fetch data',
            'data' => $rows->isEmpty() ? null : $rows,
        ]);
    }

    public function getWeighingData(Request $request): JsonResponse
    {
        $searchMonth = $request->input('search_month');
        $truckNo = $request->input('TruckNo');

        $query = TTransaction::leftJoin('m_company', 'm_company.CompanyID', '=', 't_transaction.CompanyID')
            ->whereNotNull('t_transaction.Status')
            ->where('t_transaction.Void', 0)
            ->orderBy('t_transaction.id', 'desc')
            ->orderBy('t_transaction.dtRecord', 'desc')
            ->select('t_transaction.*', 'm_company.CompanyName');

        if (!empty($searchMonth)) {
            $monthFormatted = date('Y-m', strtotime('01-' . $searchMonth));
            $query->where('t_transaction.TransactionDateOut', 'like', $monthFormatted . '%');
        }

        if (!empty($truckNo)) {
            $query->where('t_transaction.TruckNo', 'like', "%{$truckNo}%");
        }

        $rows = $query->get();

        return response()->json([
            'status' => $rows->isEmpty() ? 'failed' : 'success',
            'message' => $rows->isEmpty() ? 'failed fetch data' : 'success fetch data',
            'data' => $rows->isEmpty() ? null : $rows,
        ]);
    }

    protected function findOrCreateDraftTransaction(string $datePrefix): TTransaction
    {
        $draft = TTransaction::where(function ($q) {
            $q->where('Status', '')->where('Void', 0);
        })
            ->orWhereNull('Status')
            ->orWhereNull('Gross')
            ->orderBy('id', 'desc')
            ->orderBy('dtRecord', 'desc')
            ->first();

        if ($draft) {
            $draft->TransactionDate = date('Y-m-d H:i:s');
            $draft->save();
            return $draft;
        }

        $draft = new TTransaction();
        $draft->TransactionID = 'new';
        $draft->TransactionDate = date('Y-m-d H:i:s');
        $draft->Gross = 0;
        $draft->Tare = 0;
        $draft->Nett = 0;
        $draft->save();

        $draft->TransactionID = $this->idGenerator->generateTransactionId((int) $draft->id, $datePrefix);
        $draft->save();

        return $draft;
    }

    protected function formatOpenRow(TTransaction $t): array
    {
        return [
            'id' => $t->id,
            'TransactionID' => $t->TransactionID,
            'TransactionDate' => $t->TransactionDate,
            'TransactionDateFormatted' => $t->TransactionDate ? date('d M Y', strtotime($t->TransactionDate)) : '-',
            'TruckNo' => $t->TruckNo,
            'CompanyName' => $t->company?->CompanyName ?? '[invalid company]',
            'Gross' => (float) $t->Gross,
        ];
    }

    protected function companyOptions(): array
    {
        return MCompany::orderBy('CompanyName', 'asc')
            ->get(['CompanyID', 'CompanyName'])
            ->map(fn ($c) => ['value' => $c->CompanyID, 'label' => $c->CompanyName])
            ->all();
    }

    protected function materialOptions(): array
    {
        return MMaterial::orderBy('MaterialName', 'asc')
            ->get(['MaterialID', 'MaterialName'])
            ->map(fn ($m) => ['value' => $m->MaterialID, 'label' => $m->MaterialName])
            ->all();
    }
}
