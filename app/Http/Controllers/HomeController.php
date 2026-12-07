<?php

namespace App\Http\Controllers;

use App\Models\Logs;
use App\Models\MCompany;
use App\Models\MMaterial;
use App\Models\TTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $thisMonth = date('Y-m');

        $countMaterial = MMaterial::count();
        $countCompany = MCompany::count();
        $countUser = User::count();

        $countTransThisMonth = TTransaction::where('Void', 0)
            ->where('Status', 'close')
            ->where('TransactionDate', 'like', $thisMonth . '%')
            ->count();

        $countTrans = TTransaction::where('Void', 0)
            ->where('Status', 'close')
            ->count();

        $countTransUncomplete = TTransaction::where('Void', 0)
            ->where('Status', 'open')
            ->count();

        $logs = Logs::with('user:id,name')
            ->orderBy('id', 'desc')
            ->limit(15)
            ->get()
            ->map(fn (Logs $log) => [
                'id' => $log->id,
                'logs' => $log->logs,
                'user_name' => $log->user?->name ?? 'System',
                'created_at' => $log->created_at?->format('d M Y H:i'),
            ]);

        $materialChart = $this->buildDistributionChart(
            'MaterialID',
            'm_material',
            'MaterialID',
            'MaterialName'
        );

        $companyChart = $this->buildDistributionChart(
            'CompanyID',
            'm_company',
            'CompanyID',
            'CompanyName'
        );

        return Inertia::render('Dashboard/Index', [
            'menu' => 'dashboard',
            'stats' => [
                'count_material' => $countMaterial,
                'count_company' => $countCompany,
                'count_user' => $countUser,
                'count_trans_this_month' => $countTransThisMonth,
                'count_trans' => $countTrans,
                'count_trans_uncomplete' => $countTransUncomplete,
            ],
            'logs' => $logs,
            'materialChart' => $materialChart,
            'companyChart' => $companyChart,
        ]);
    }

    /**
     * Menghitung distribusi 6 teratas + "Lainnya" tanpa bergantung pada user-variable MySQL.
     *
     * @return array<int, array{label: string, count: int}>
     */
    protected function buildDistributionChart(string $fkCol, string $joinTable, string $joinPk, string $nameCol): array
    {
        $rows = DB::table('t_transaction as t')
            ->leftJoin("{$joinTable} as m", "m.{$joinPk}", '=', "t.{$fkCol}")
            ->whereNotNull('t.Status')
            ->where('t.Status', '!=', '')
            ->where('t.Void', 0)
            ->groupBy("t.{$fkCol}", "m.{$nameCol}")
            ->selectRaw("COALESCE(m.{$nameCol}, '[Lainnya]') as label, COUNT(*) as data_count")
            ->orderByDesc('data_count')
            ->get();

        $top = $rows->take(6)->map(fn ($r) => [
            'label' => (string) $r->label,
            'count' => (int) $r->data_count,
        ])->values()->all();

        $othersCount = (int) $rows->skip(6)->sum('data_count');
        if ($othersCount > 0) {
            $top[] = [
                'label' => 'Lainnya',
                'count' => $othersCount,
            ];
        }

        return $top;
    }
}
