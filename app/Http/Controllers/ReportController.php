<?php

namespace App\Http\Controllers;

use App\Exports\StandardTransactionReportExport;
use App\Exports\TruckScaleKirikoExport;
use App\Models\MCompany;
use App\Models\MMaterial;
use App\Models\TTransaction;
use App\Models\TTransactionDataHistory;
use App\Services\ActivityLogService;
use App\Services\TransactionHistoryService;
use App\Support\DateHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function __construct(
        protected TransactionHistoryService $historyService,
        protected ActivityLogService $activityLog
    ) {}

    public function printReceipt(Request $request)
    {
        $tx = TTransaction::with(['company:CompanyID,CompanyName', 'material:MaterialID,MaterialName', 'userAdd:id,name'])
            ->where('TransactionID', $request->input('id'))
            ->first();

        if (!$tx) {
            return response('data not found!', 404);
        }

        $tx->printCount = (int) $tx->printCount + 1;
        $editReason = trim((string) $request->input('EditReason', ''));
        $tx->EditReason = $editReason !== '' ? $editReason : '-';
        $tx->save();

        if ($tx->printCount > 1) {
            $tx->EditReasonType = 'cetak ulang';
            $tx->save();
            $this->historyService->writeHistory($tx, $tx);
        }

        $actorName = Auth::user()?->name ?? '';
        $reasonText = $editReason !== '' ? 'ALASAN : ' . $editReason : '';
        $this->activityLog->record(
            "{$actorName} melakukan print slip ke-{$tx->printCount} : {$tx->TransactionID}. {$reasonText}",
            Auth::id()
        );

        if ($request->input('ret') === 'json') {
            return response()->json([
                'status' => 'success',
                'data_model' => $tx,
                'view' => view('receipt.receipt_ajax', ['data_model' => $tx])->render(),
            ]);
        }

        return view('receipt.receipt_popup', ['data_model' => $tx]);
    }

    public function daily(Request $request): Response
    {
        $range = DateHelper::parseRange($request->input('date_out_start'), $request->input('date_out_end'));
        $perPage = (int) $request->input('per_page', 15);

        $query = TTransaction::with(['company:CompanyID,CompanyName', 'material:MaterialID,MaterialName', 'userAdd:id,name', 'userEdit:id,name'])
            ->where('Void', 0)
            ->whereBetween('TransactionDateOut', [$range['start'], $range['end']]);

        $weighingCount = (clone $query)->count();
        $totalNetto = (float) (clone $query)->sum('Nett');

        $rows = $query->orderBy('id', 'desc')
            ->orderBy('dtRecord', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        $rows->getCollection()->transform(fn (TTransaction $t) => $this->transformTransactionRow($t));

        return Inertia::render('Report/Daily', [
            'menu' => 'report',
            'title' => 'Laporan Harian',
            'dateRange' => $range['range_label'],
            'weighingCount' => $weighingCount,
            'totalNetto' => $totalNetto,
            'data' => $rows,
            'filters' => [
                'date_out_start' => $range['start_input'],
                'date_out_end' => $range['end_input'],
                'per_page' => $perPage,
            ],
        ]);
    }

    public function weighingOne(Request $request): Response
    {
        $perPage = (int) $request->input('per_page', 15);

        $query = TTransaction::with(['company:CompanyID,CompanyName', 'material:MaterialID,MaterialName', 'userAdd:id,name'])
            ->where('Void', 0)
            ->where('Status', 'open');

        $weighingCount = (clone $query)->count();

        $rows = $query->orderBy('id', 'desc')
            ->orderBy('dtRecord', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        $rows->getCollection()->transform(fn (TTransaction $t) => $this->transformTransactionRow($t));

        return Inertia::render('Report/WeighingOne', [
            'menu' => 'report',
            'title' => 'Laporan Kendaraan Belum Timbangan 2',
            'weighingCount' => $weighingCount,
            'data' => $rows,
            'companies' => MCompany::orderBy('CompanyName')->get(['CompanyID', 'CompanyName'])->map(fn ($c) => ['value' => $c->CompanyID, 'label' => $c->CompanyName])->all(),
            'materials' => MMaterial::orderBy('MaterialName')->get(['MaterialID', 'MaterialName'])->map(fn ($m) => ['value' => $m->MaterialID, 'label' => $m->MaterialName])->all(),
            'filters' => ['per_page' => $perPage],
        ]);
    }

    public function weighingOneRefresh(): JsonResponse
    {
        $query = TTransaction::with(['company:CompanyID,CompanyName', 'material:MaterialID,MaterialName', 'userAdd:id,name'])
            ->where('Void', 0)
            ->where('Status', 'open');

        $weighingCount = (clone $query)->count();
        $rows = $query->orderBy('id', 'desc')
            ->orderBy('dtRecord', 'desc')
            ->paginate(15)
            ->withPath('/report-weighing-1');

        $rows->getCollection()->transform(fn (TTransaction $t) => $this->transformTransactionRow($t));

        return response()->json([
            'status' => 'success',
            'weighing_count' => $weighingCount,
            'data' => $rows,
        ]);
    }

    public function weighingOneEdit(Request $request): JsonResponse
    {
        $tx = TTransaction::leftJoin('m_company', 'm_company.CompanyID', '=', 't_transaction.CompanyID')
            ->leftJoin('m_material', 'm_material.MaterialID', '=', 't_transaction.MaterialID')
            ->where('t_transaction.TransactionID', $request->input('TransactionID'))
            ->select('t_transaction.*', 'm_material.MaterialName', 'm_company.CompanyName')
            ->first();

        return response()->json([
            'status' => $tx ? 'success' : 'failed',
            'message' => $tx ? 'success find data' : 'failed to find data',
            'data_model' => $tx,
        ]);
    }

    public function weighingOneStore(Request $request): JsonResponse
    {
        $saveData = TTransaction::where('TransactionID', $request->input('TransactionID'))->first();
        if (!$saveData) {
            return response()->json(['status' => 'failed', 'message' => 'failed to save data']);
        }

        $previousSnapshot = clone $saveData;
        $saveData->Gross = (float) $request->input('Gross', 0);
        $saveData->Tare = (float) $request->input('Tare', 0);
        $saveData->Nett = (float) $request->input('Nett', 0);
        if (Auth::check()) {
            $saveData->UserModified = (string) Auth::id();
        }
        $saveData->TruckNo = strtoupper((string) $request->input('TruckNo'));
        $saveData->CompanyID = $request->input('CompanyID');
        $saveData->MaterialID = $request->input('MaterialID');
        $saveData->DriverName = $request->input('DriverName');
        $saveData->Remark1 = $request->input('Remark1');
        $saveData->EditReason = $request->input('EditReason');

        if ($saveData->save()) {
            $actorName = Auth::user()?->name ?? '';
            $this->activityLog->record(
                "{$actorName} melakukan edit data transaksi dari laporan : {$saveData->TransactionID}",
                Auth::id()
            );
            $this->historyService->writeHistory($saveData, $previousSnapshot);

            return response()->json([
                'status' => 'success',
                'message' => 'data saved',
                'saved_data' => $saveData,
            ]);
        }

        return response()->json(['status' => 'failed', 'message' => 'failed to save data']);
    }

    public function perCompany(Request $request): Response
    {
        $range = DateHelper::parseRange($request->input('date_out_start'), $request->input('date_out_end'));
        $perPage = (int) $request->input('per_page', 15);
        $companyIds = array_values(array_filter((array) $request->input('CompanyID', [])));

        $query = TTransaction::with(['company:CompanyID,CompanyName', 'material:MaterialID,MaterialName', 'userAdd:id,name', 'userEdit:id,name'])
            ->where('Void', 0)
            ->whereBetween('TransactionDateOut', [$range['start'], $range['end']]);

        $title2 = '';
        if (!empty($companyIds)) {
            $query->whereIn('CompanyID', $companyIds);
            $names = MCompany::whereIn('CompanyID', $companyIds)->pluck('CompanyName')->all();
            $title2 = implode(', ', $names);
        }

        $weighingCount = (clone $query)->count();
        $totalNetto = (float) (clone $query)->sum('Nett');

        $rows = $query->orderBy('id', 'desc')
            ->orderBy('dtRecord', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        $rows->getCollection()->transform(fn (TTransaction $t) => $this->transformTransactionRow($t));

        return Inertia::render('Report/PerCompany', [
            'menu' => 'report',
            'title' => 'Laporan Penimbangan per Perusahaan',
            'title2' => $title2,
            'dateRange' => $range['range_label'],
            'weighingCount' => $weighingCount,
            'totalNetto' => $totalNetto,
            'data' => $rows,
            'companies' => MCompany::orderBy('CompanyName')->get(['CompanyID', 'CompanyName'])->map(fn ($c) => ['value' => $c->CompanyID, 'label' => $c->CompanyName])->all(),
            'filters' => [
                'CompanyID' => $companyIds,
                'date_out_start' => $range['start_input'],
                'date_out_end' => $range['end_input'],
                'per_page' => $perPage,
            ],
        ]);
    }

    public function perMaterial(Request $request): Response
    {
        $range = DateHelper::parseRange($request->input('date_out_start'), $request->input('date_out_end'));
        $perPage = (int) $request->input('per_page', 15);
        $materialIds = array_values(array_filter((array) $request->input('MaterialID', [])));

        $query = TTransaction::with(['company:CompanyID,CompanyName', 'material:MaterialID,MaterialName', 'userAdd:id,name', 'userEdit:id,name'])
            ->where('Void', 0)
            ->whereBetween('TransactionDateOut', [$range['start'], $range['end']]);

        $title2 = '';
        if (!empty($materialIds)) {
            $query->whereIn('MaterialID', $materialIds);
            $names = MMaterial::whereIn('MaterialID', $materialIds)->pluck('MaterialName')->all();
            $title2 = implode(', ', $names);
        }

        $weighingCount = (clone $query)->count();
        $totalNetto = (float) (clone $query)->sum('Nett');

        $rows = $query->orderBy('id', 'desc')
            ->orderBy('dtRecord', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        $rows->getCollection()->transform(fn (TTransaction $t) => $this->transformTransactionRow($t));

        return Inertia::render('Report/PerMaterial', [
            'menu' => 'report',
            'title' => 'Laporan Penimbangan per Material',
            'title2' => $title2,
            'dateRange' => $range['range_label'],
            'weighingCount' => $weighingCount,
            'totalNetto' => $totalNetto,
            'data' => $rows,
            'materials' => MMaterial::orderBy('MaterialName')->get(['MaterialID', 'MaterialName'])->map(fn ($m) => ['value' => $m->MaterialID, 'label' => $m->MaterialName])->all(),
            'filters' => [
                'MaterialID' => $materialIds,
                'date_out_start' => $range['start_input'],
                'date_out_end' => $range['end_input'],
                'per_page' => $perPage,
            ],
        ]);
    }

    public function editTransaction(Request $request): Response
    {
        $range = DateHelper::parseRange($request->input('date_out_start'), $request->input('date_out_end'));
        $perPage = (int) $request->input('per_page', 15);

        $query = TTransaction::join('t_transactionhistory', 't_transactionhistory.TransactionID', '=', 't_transaction.TransactionID')
            ->leftJoin('users', 'users.id', '=', 't_transactionhistory.UserModified')
            ->where('t_transaction.Void', 0)
            ->whereNotNull('t_transaction.EditReason')
            ->whereBetween('t_transactionhistory.dtModified', [$range['start'], $range['end']]);

        $weighingCount = (clone $query)->count();

        $rows = $query->orderBy('t_transactionhistory.id', 'desc')
            ->orderBy('t_transactionhistory.dtModified', 'desc')
            ->select('t_transactionhistory.*', 'users.name')
            ->paginate($perPage)
            ->withQueryString();

        return Inertia::render('Report/EditTransaction', [
            'menu' => 'report',
            'title' => 'Laporan Koreksi Data',
            'dateRange' => $range['range_label'],
            'weighingCount' => $weighingCount,
            'data' => $rows,
            'filters' => [
                'date_out_start' => $range['start_input'],
                'date_out_end' => $range['end_input'],
                'per_page' => $perPage,
            ],
        ]);
    }

    public function historyEdit(Request $request): Response
    {
        $range = DateHelper::parseRange($request->input('date_out_start'), $request->input('date_out_end'));
        $perPage = (int) $request->input('per_page', 15);

        $query = TTransaction::leftJoin('t_transactionhistory', 't_transactionhistory.TransactionID', '=', 't_transaction.TransactionID')
            ->leftJoin('users as user', 'user.id', '=', 't_transactionhistory.UserModified')
            ->whereNotNull('t_transaction.EditReasonType')
            ->whereBetween('t_transaction.TransactionDateOut', [$range['start'], $range['end']]);

        $weighingCount = (clone $query)->distinct('t_transaction.TransactionID')->count('t_transaction.TransactionID');

        $rows = $query->orderBy('t_transaction.id', 'desc')
            ->orderBy('t_transaction.dtRecord', 'desc')
            ->select('t_transaction.*', 't_transactionhistory.dtModified as edit_time', 'user.name as userEdit_name')
            ->groupBy('t_transaction.TransactionID')
            ->paginate($perPage)
            ->withQueryString();

        return Inertia::render('Report/HistoryEdit', [
            'menu' => 'report',
            'title' => 'Laporan History Koreksi/Pengeditan',
            'dateRange' => $range['range_label'],
            'weighingCount' => $weighingCount,
            'data' => $rows,
            'filters' => [
                'date_out_start' => $range['start_input'],
                'date_out_end' => $range['end_input'],
                'per_page' => $perPage,
            ],
        ]);
    }

    public function getDataHistory(Request $request): JsonResponse
    {
        $rows = TTransactionDataHistory::leftJoin('m_company', 'm_company.CompanyID', '=', 't_transaction_data_history.CompanyID')
            ->leftJoin('m_material', 'm_material.MaterialID', '=', 't_transaction_data_history.MaterialID')
            ->leftJoin('users as userAdd', 'userAdd.id', '=', 't_transaction_data_history.UserRecord')
            ->leftJoin('users as user', 'user.id', '=', 't_transaction_data_history.user_id')
            ->where('t_transaction_data_history.TransactionID', $request->input('TransactionID'))
            ->select(
                't_transaction_data_history.*',
                'm_company.CompanyName',
                'm_material.MaterialName',
                'userAdd.name as userAdd_name',
                'userAdd.name as userEdit_name',
                'user.name as user_name'
            )
            ->get();

        return response()->json([
            'status' => $rows->isEmpty() ? 'failed' : 'success',
            'message' => $rows->isEmpty() ? 'failed to get data' : 'successfully get data',
            'data' => $rows->isEmpty() ? null : $rows,
        ]);
    }

    public function truckScaleKiriko(): Response
    {
        return Inertia::render('Report/TruckScaleKiriko', [
            'menu' => 'report',
            'title' => 'Export Excel Laporan KIRIKO-Truck Scale',
            'defaultDate' => date('Y-m-d'),
        ]);
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $range = DateHelper::parseRange($request->input('date_out_start'), $request->input('date_out_end'));
        $report = (string) $request->input('report', 'daily');

        $titleMap = [
            'daily' => 'Laporan Harian',
            'weighingOne' => 'Laporan Belum Timbang 2',
            'perCompany' => 'Laporan Per Perusahaan',
            'perMaterial' => 'Laporan Per Material',
            'editTransaction' => 'Laporan Koreksi Data',
        ];

        $title = $titleMap[$report] ?? 'Laporan Harian';
        $filename = 'TRUCK_SCALE_' . $title;
        if ($request->filled('date_out_start') && $request->filled('date_out_end')) {
            $filename .= $request->input('date_out_start') === $request->input('date_out_end')
                ? '_' . $request->input('date_out_end')
                : '_' . $request->input('date_out_start') . ' - ' . $request->input('date_out_end');
        }

        if ($report === 'editTransaction') {
            $query = TTransaction::join('t_transactionhistory', 't_transactionhistory.TransactionID', '=', 't_transaction.TransactionID')
                ->leftJoin('users', 'users.id', '=', 't_transactionhistory.UserModified')
                ->where('t_transaction.Void', 0)
                ->whereNotNull('t_transaction.EditReason')
                ->whereBetween('t_transactionhistory.dtModified', [$range['start'], $range['end']]);

            $count = (clone $query)->count();
            $rows = $query->orderBy('t_transactionhistory.id', 'desc')
                ->orderBy('t_transactionhistory.dtModified', 'desc')
                ->select('t_transactionhistory.*', 'users.name')
                ->get();
            $totalNetto = 0.0;
        } else {
            $query = TTransaction::query()->where('t_transaction.Void', 0);

            if ($report === 'weighingOne') {
                $query->where('t_transaction.Status', 'open');
            } else {
                $query->whereBetween('t_transaction.TransactionDateOut', [$range['start'], $range['end']]);

                $companyIds = is_array($request->input('CompanyID'))
                    ? array_filter($request->input('CompanyID'))
                    : array_filter(explode(',', (string) $request->input('CompanyID', '')));
                if (!empty($companyIds)) {
                    $query->whereIn('t_transaction.CompanyID', $companyIds);
                }

                $materialIds = is_array($request->input('MaterialID'))
                    ? array_filter($request->input('MaterialID'))
                    : array_filter(explode(',', (string) $request->input('MaterialID', '')));
                if (!empty($materialIds)) {
                    $query->whereIn('t_transaction.MaterialID', $materialIds);
                }
            }

            $count = (clone $query)->count();
            $totalNetto = (float) (clone $query)->sum('t_transaction.Nett');

            $rows = $query->leftJoin('m_material', 'm_material.MaterialID', '=', 't_transaction.MaterialID')
                ->leftJoin('m_company', 'm_company.CompanyID', '=', 't_transaction.CompanyID')
                ->leftJoin('users as u1', 'u1.id', '=', 't_transaction.UserRecord')
                ->leftJoin('users as u2', 'u2.id', '=', 't_transaction.UserModified')
                ->orderBy('t_transaction.id', 'asc')
                ->orderBy('t_transaction.dtRecord', 'asc')
                ->select([
                    't_transaction.TransactionID',
                    DB::raw('DATE_FORMAT(t_transaction.TransactionDate,"%d/%m/%Y %H:%i") as Masuk'),
                    DB::raw('DATE_FORMAT(t_transaction.TransactionDateOut,"%d/%m/%Y %H:%i") as Keluar'),
                    't_transaction.printCount',
                    't_transaction.TruckNo',
                    'm_company.CompanyName',
                    'm_material.MaterialName',
                    't_transaction.DriverName',
                    't_transaction.Remark1',
                    't_transaction.Gross',
                    't_transaction.Tare',
                    't_transaction.Nett',
                    'u1.name as userAdd',
                    'u2.name as userEdit',
                ])
                ->get();
        }

        $actorName = Auth::user()?->name ?? '';
        $this->activityLog->record(
            "{$actorName} melakukan export {$title} {$range['start']} s/d {$range['end']}",
            Auth::id()
        );

        return Excel::download(
            new StandardTransactionReportExport(
                $rows,
                $title,
                $range['start'],
                $range['end'],
                $count,
                $totalNetto,
                $report
            ),
            $filename . '.xlsx'
        );
    }

    public function exportTruckScaleKiriko(Request $request): BinaryFileResponse
    {
        $range = DateHelper::parseRange($request->input('date_out_start'), $request->input('date_out_end'));
        $endDateOnly = date('Y-m-d', strtotime($range['end']));
        $dataList = collect(DB::select('call sp_rpt_pivot_truckscale(?)', [$endDateOnly]));
        $dataDateLabel = date('d-F-Y', strtotime($range['end']));

        return Excel::download(
            new TruckScaleKirikoExport($dataList, $range['start'], $range['end'], $dataDateLabel),
            'OUTGOING RETURNABLE MATERIAL.xlsx'
        );
    }

    protected function transformTransactionRow(TTransaction $t): array
    {
        return [
            'id' => $t->id,
            'TransactionID' => $t->TransactionID,
            'TransactionDate' => $t->TransactionDate ? date('d-m-Y H:i', strtotime($t->TransactionDate)) : '-',
            'TransactionDateOut' => $t->TransactionDateOut ? date('d-m-Y H:i', strtotime($t->TransactionDateOut)) : '-',
            'TruckNo' => $t->TruckNo,
            'CompanyID' => $t->CompanyID,
            'CompanyName' => $t->company?->CompanyName,
            'MaterialID' => $t->MaterialID,
            'MaterialName' => $t->material?->MaterialName,
            'Remark1' => $t->Remark1,
            'Gross' => (float) $t->Gross,
            'Tare' => (float) $t->Tare,
            'Nett' => (float) $t->Nett,
            'DriverName' => $t->DriverName,
            'printCount' => (int) $t->printCount,
            'user_add_name' => $t->userAdd?->name,
            'user_edit_name' => $t->userEdit?->name,
        ];
    }
}
