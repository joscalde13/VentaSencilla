<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Sale;
use App\Support\Money;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $period = $request->query('periodo', 'todo');
        if (! in_array($period, ['hoy', 'semana', 'mes', 'todo'], true)) {
            abort(400, 'Período no válido.');
        }

        $today = now()->startOfDay();
        $start = match ($period) {
            'hoy' => $today,
            'semana' => $today->copy()->startOfWeek(CarbonInterface::MONDAY),
            'mes' => $today->copy()->startOfMonth(),
            default => null,
        };
        $end = match ($period) {
            'hoy' => $today,
            'semana' => $today->copy()->endOfWeek(CarbonInterface::SUNDAY),
            'mes' => $today->copy()->endOfMonth(),
            default => null,
        };

        $purchases = Purchase::query();
        $sales = Sale::query();
        if ($start && $end) {
            $purchases->whereDate('purchase_date', '>=', $start->toDateString())->whereDate('purchase_date', '<=', $end->toDateString());
            $sales->whereDate('delivery_date', '>=', $start->toDateString())->whereDate('delivery_date', '<=', $end->toDateString());
        }

        $invested = $this->sumCents($purchases);
        $sold = $this->sumCents($sales);
        [$weeks, $mostSold, $mostProducts] = $this->weeklySummary($request);

        return view('dashboard', compact('period', 'invested', 'sold', 'weeks', 'mostSold', 'mostProducts'));
    }

    private function sumCents(Builder $query): int
    {
        $integerType = in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true) ? 'SIGNED' : 'BIGINT';

        return (int) $query->selectRaw("COALESCE(SUM(CAST(ROUND(total * 100, 0) AS {$integerType})), 0) as cents")->value('cents');
    }

    private function weeklySummary(Request $request): array
    {
        $weeks = [];
        $emptyWeek = ['invested' => 0, 'sold' => 0, 'quantity' => 0];

        foreach (Purchase::query()->select('purchase_date', 'total')->cursor() as $purchase) {
            $key = CarbonImmutable::parse($purchase->purchase_date)->startOfWeek(CarbonInterface::MONDAY)->toDateString();
            $weeks[$key] ??= $emptyWeek;
            $weeks[$key]['invested'] += Money::cents($purchase->total);
        }

        foreach (Sale::query()->select('delivery_date', 'total', 'quantity')->cursor() as $sale) {
            $key = CarbonImmutable::parse($sale->delivery_date)->startOfWeek(CarbonInterface::MONDAY)->toDateString();
            $weeks[$key] ??= $emptyWeek;
            $weeks[$key]['sold'] += Money::cents($sale->total);
            $weeks[$key]['quantity'] += $sale->quantity;
        }

        krsort($weeks);
        $mostSold = collect($weeks)->max('sold') ?? 0;
        $mostProducts = collect($weeks)->max('quantity') ?? 0;
        $page = LengthAwarePaginator::resolveCurrentPage('semanas');
        $paginator = new LengthAwarePaginator(
            collect($weeks)->slice(($page - 1) * 8, 8, true),
            count($weeks),
            8,
            $page,
            ['path' => $request->url(), 'pageName' => 'semanas', 'query' => $request->query()],
        );

        return [$paginator, $mostSold, $mostProducts];
    }
}
