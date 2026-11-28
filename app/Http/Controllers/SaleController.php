<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Models\Sale;
use App\Support\Money;
use App\Support\Week;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $week = Week::fromRequest($request);
        $sales = Week::filter(Sale::query(), 'delivery_date', $week)
            ->orderByDesc('delivery_date')->orderByDesc('delivery_time')->orderByDesc('id')->paginate(10)->withQueryString();

        return view('sales.index', compact('sales', 'week'));
    }

    public function store(StoreSaleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $hour = (int) $data['hour'] % 12 + ($data['period'] === 'PM' ? 12 : 0);
        $data['delivery_time'] = sprintf('%02d:%02d:00', $hour, $data['minute']);
        $data['unit_price'] = '10.00';
        $data['total'] = Money::total($data['unit_price'], (int) $data['quantity']);
        Sale::create($data);

        return redirect()->route('ventas.index', ['semana' => $data['delivery_date']])->with('success', 'Venta guardada correctamente.');
    }
}
