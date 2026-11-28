<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchaseRequest;
use App\Models\Purchase;
use App\Support\Money;
use App\Support\Week;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate(['buscar' => ['nullable', 'string', 'max:150']], [
            'buscar.string' => 'Escribe un nombre de producto válido.',
            'buscar.max' => 'La búsqueda no puede superar 150 caracteres.',
        ]);
        $search = trim($validated['buscar'] ?? '');
        $week = Week::fromRequest($request);
        $purchases = Week::filter(Purchase::query(), 'purchase_date', $week)
            ->when($search !== '', fn ($query) => $query->where('product_name', 'like', '%'.$search.'%'))
            ->orderByDesc('purchase_date')->orderByDesc('id')
            ->paginate(10)->withQueryString();

        return view('purchases.index', compact('purchases', 'search', 'week'));
    }

    public function store(StorePurchaseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['total'] = Money::total($data['unit_price'], (int) $data['quantity']);
        Purchase::create($data);

        return redirect()->route('compras.index', ['semana' => $data['purchase_date']])->with('success', 'Compra guardada correctamente.');
    }

    public function edit(Purchase $purchase): View
    {
        return view('purchases.edit', compact('purchase'));
    }

    public function update(StorePurchaseRequest $request, Purchase $purchase): RedirectResponse
    {
        $data = $request->validated();
        $data['total'] = Money::total($data['unit_price'], (int) $data['quantity']);
        $purchase->update($data);

        return redirect()->route('compras.index', ['semana' => $data['purchase_date']])->with('success', 'Compra actualizada correctamente.');
    }

    public function destroy(Purchase $purchase): RedirectResponse
    {
        $week = $purchase->purchase_date->toDateString();
        $purchase->delete();

        return redirect()->route('compras.index', ['semana' => $week])->with('success', 'Compra eliminada correctamente.');
    }
}
