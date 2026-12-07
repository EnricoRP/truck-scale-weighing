<?php

namespace App\Http\Controllers;

use App\Http\Requests\Weighing\EditWeighingRequest;
use App\Models\MCompany;
use App\Models\MMaterial;
use App\Models\TTransaction;
use App\Services\ActivityLogService;
use App\Services\TransactionHistoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class WeighingAdjustmentController extends Controller
{
    public function __construct(
        protected TransactionHistoryService $historyService,
        protected ActivityLogService $activityLog
    ) {}

    public function editList(Request $request): Response
    {
        $perPage = (int) $request->input('per_page', 15);
        $today = date('Y-m-d');
        $thisMonth = date('Y-m');

        $rawStart = $request->input('date_out_start', '');
        $rawEnd = $request->input('date_out_end', '');
        $truckNo = trim((string) $request->input('TruckNo', ''));

        $query = TTransaction::with(['company:CompanyID,CompanyName', 'material:MaterialID,MaterialName', 'userAdd:id,name', 'userEdit:id,name'])
            ->whereNotNull('Status')
            ->where('Status', '!=', '')
            ->where('Void', 0);

        if ($rawStart !== '' || $rawEnd !== '') {
            $start = $rawStart !== '' ? date('Y-m-d', strtotime($rawStart)) . ' 00:00:00' : $today . ' 00:00:00';
            $end = $rawEnd !== '' ? date('Y-m-d', strtotime($rawEnd)) . ' 23:59:59' : $today . ' 23:59:59';
            $query->whereBetween('TransactionDateOut', [$start, $end]);
        } else {
            $query->where('TransactionDateOut', 'like', $thisMonth . '%');
        }

        if ($truckNo !== '') {
            $query->where('TruckNo', 'like', "%{$truckNo}%");
        }

        $transactions = $query->orderBy('id', 'desc')
            ->orderBy('dtRecord', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        $transactions->getCollection()->transform(fn (TTransaction $t) => [
            'id' => $t->id,
            'TransactionID' => $t->TransactionID,
            'TransactionDate' => $t->TransactionDate ? date('d-m-Y H:i', strtotime($t->TransactionDate)) : '-',
            'TransactionDateOut' => $t->TransactionDateOut ? date('d-m-Y H:i', strtotime($t->TransactionDateOut)) : '-',
            'TruckNo' => $t->TruckNo,
            'CompanyName' => $t->company?->CompanyName,
            'MaterialName' => $t->material?->MaterialName,
            'Remark1' => $t->Remark1,
            'Gross' => (float) $t->Gross,
            'Tare' => (float) $t->Tare,
            'Nett' => (float) $t->Nett,
            'Status' => $t->Status,
            'user_add_name' => $t->userAdd?->name,
            'user_edit_name' => $t->userEdit?->name,
        ]);

        return Inertia::render('Weighing/EditList', [
            'menu' => 'weighing',
            'data' => $transactions,
            'filters' => [
                'date_out_start' => $rawStart,
                'date_out_end' => $rawEnd,
                'TruckNo' => $truckNo,
                'per_page' => $perPage,
            ],
        ]);
    }

    public function edit(Request $request, ?string $transactionId = null): Response|RedirectResponse
    {
        $txId = $transactionId ?: $request->input('TransactionID');
        if (empty($txId)) {
            return redirect()->route('weighing.editList')->with('error', 'Transaction ID tidak boleh kosong.');
        }

        $thisMonth = date('Y-m');

        $dataNotComplete = TTransaction::with('company:CompanyID,CompanyName')
            ->whereNotNull('Status')
            ->where('Status', '!=', '')
            ->where('Void', 0)
            ->where('TransactionDateOut', 'like', $thisMonth . '%')
            ->orderBy('id', 'desc')
            ->orderBy('dtRecord', 'desc')
            ->get()
            ->map(fn (TTransaction $t) => [
                'id' => $t->id,
                'TransactionID' => $t->TransactionID,
                'TransactionDate' => $t->TransactionDate ? date('d M Y', strtotime($t->TransactionDate)) : '-',
                'TruckNo' => $t->TruckNo,
                'CompanyName' => $t->company?->CompanyName ?? '[invalid company]',
                'Gross' => (float) $t->Gross,
            ]);

        return Inertia::render('Weighing/Edit', [
            'menu' => 'weighing',
            'TransactionID' => $txId,
            'todayDate' => date('d-m-Y'),
            'dataNotComplete' => $dataNotComplete,
            'companies' => MCompany::orderBy('CompanyName', 'asc')
                ->get(['CompanyID', 'CompanyName'])
                ->map(fn ($c) => ['value' => $c->CompanyID, 'label' => $c->CompanyName])
                ->all(),
            'materials' => MMaterial::orderBy('MaterialName', 'asc')
                ->get(['MaterialID', 'MaterialName'])
                ->map(fn ($m) => ['value' => $m->MaterialID, 'label' => $m->MaterialName])
                ->all(),
        ]);
    }

    public function editStore(EditWeighingRequest $request): JsonResponse
    {
        $transactionId = $request->input('TransactionID');
        $button = $request->input('button');

        $saveData = TTransaction::where('TransactionID', $transactionId)->first();
        if (!$saveData) {
            return response()->json([
                'status' => 'failed',
                'message' => 'failed to save data',
                'saved_data' => null,
            ]);
        }

        $previousSnapshot = clone $saveData;
        $companyName = MCompany::where('CompanyID', $request->input('CompanyID'))->value('CompanyName') ?? '-';
        $materialName = MMaterial::where('MaterialID', $request->input('MaterialID'))->value('MaterialName') ?? '-';

        $userId = Auth::id();
        $actorName = Auth::user()?->name ?? '';
        $editReason = $request->input('EditReason');

        $log = $actorName;
        if ($button === 'weighing1') {
            $log .= ' melakukan KOREKSI penimbangan 1. PERUSAHAAN : ' . $companyName
                . ', MATERIAL : ' . $materialName
                . '. ALASAN KOREKSI : ' . $editReason
                . '. Gross : ' . number_format((float) $request->input('Gross', 0), 2, ',', '.') . ' Kg';
        } elseif ($button === 'weighing2') {
            $saveData->Status = 'close';
            $log .= ' melakukan KOREKSI penimbangan 2. PERUSAHAAN : ' . $companyName
                . ', MATERIAL : ' . $materialName
                . '. ALASAN KOREKSI : ' . $editReason
                . '. Tare : ' . number_format((float) $request->input('Tare', 0), 2, ',', '.')
                . ' Kg | Nett : ' . number_format((float) $request->input('Nett', 0), 2, ',', '.') . ' Kg';
        } else {
            $log .= ' melakukan KOREKSI KETERANGAN. PERUSAHAAN : ' . $companyName
                . ', MATERIAL : ' . $materialName
                . '. ALASAN KOREKSI : ' . $editReason;
        }

        if ($button !== 'weighing_note') {
            $saveData->Gross = (float) $request->input('Gross', 0);
            $saveData->Tare = (float) $request->input('Tare', 0);
            $saveData->Nett = (float) $request->input('Nett', 0);
        }

        $saveData->TruckNo = strtoupper((string) $request->input('TruckNo'));
        $saveData->CompanyID = $request->input('CompanyID');
        $saveData->MaterialID = $request->input('MaterialID');
        $saveData->DriverName = $request->input('DriverName');
        $saveData->EditReason = $editReason;
        $saveData->EditReasonType = 'koreksi data';
        $saveData->Remark1 = $request->input('Remark1');
        if ($userId) {
            $saveData->UserModified = (string) $userId;
        }

        if ($saveData->save()) {
            $this->historyService->writeHistory($saveData, $previousSnapshot);
            $this->activityLog->record($log, $userId);

            return response()->json([
                'status' => 'success',
                'message' => 'data saved',
                'saved_data' => $saveData,
            ]);
        }

        return response()->json([
            'status' => 'failed',
            'message' => 'failed to save data',
            'saved_data' => null,
        ]);
    }

    public function editCancelWeighing2(Request $request): JsonResponse
    {
        $saveData = TTransaction::where('TransactionID', $request->input('TransactionID'))->first();
        if (!$saveData) {
            return response()->json([
                'status' => 'failed',
                'message' => 'failed to save data',
                'saved_data' => null,
            ]);
        }

        $previousSnapshot = clone $saveData;
        $userId = Auth::id();
        $actorName = Auth::user()?->name ?? '';
        $editReason = $request->input('EditReason');

        $log = $actorName . ' melakukan BATAL TIMBANG 2. ALASAN KOREKSI : ' . $editReason
            . '. Gross : ' . number_format((float) $request->input('Gross', 0), 2, ',', '.') . ' Kg';

        $saveData->Status = 'open';
        $saveData->Tare = 0;
        $saveData->Nett = 0;
        $saveData->EditReason = $editReason;
        $saveData->EditReasonType = 'batal timbang 2';
        if ($userId) {
            $saveData->UserModified = (string) $userId;
        }

        if ($saveData->save()) {
            $this->historyService->writeHistory($saveData, $previousSnapshot);
            $this->activityLog->record($log, $userId);

            return response()->json([
                'status' => 'success',
                'message' => 'data saved',
                'saved_data' => $saveData,
            ]);
        }

        return response()->json([
            'status' => 'failed',
            'message' => 'failed to save data',
            'saved_data' => null,
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $findData = TTransaction::where('TransactionID', $request->input('TransactionID'))->first();
        if (!$findData) {
            return response()->json([
                'status' => 'failed',
                'message' => 'failed to delete data',
                'data' => null,
            ]);
        }

        $previousSnapshot = clone $findData;
        $editReason = $request->input('EditReason');

        $findData->Void = 1;
        if (!empty($editReason)) {
            $findData->EditReason = $editReason;
            $findData->EditReasonType = 'hapus data';
        } else {
            $editReason = '-';
        }

        if ($findData->save()) {
            $userId = Auth::id();
            $actorName = Auth::user()?->name ?? '';
            $log = "{$actorName} melakukan HAPUS data transaksi. ALASAN : {$editReason}. ID : {$findData->TransactionID}";

            $this->activityLog->record($log, $userId);
            $this->historyService->writeHistory($findData, $previousSnapshot);

            return response()->json([
                'status' => 'success',
                'message' => 'success to delete data',
                'data' => $findData,
            ]);
        }

        return response()->json([
            'status' => 'failed',
            'message' => 'failed to delete data',
            'data' => null,
        ]);
    }
}
