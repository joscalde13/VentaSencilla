<?php

use App\Models\Purchase;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Support\Carbon;

function purchaseData(array $overrides = []): array
{
    return array_merge([
        'product_name' => 'Harina',
        'purchase_date' => '2026-11-27',
        'quantity' => 10,
        'unit_price' => '5.00',
        'total' => '0.01',
    ], $overrides);
}

function saleData(array $overrides = []): array
{
    return array_merge([
        'customer_name' => 'María',
        'delivery_date' => '2026-11-27',
        'quantity' => 10,
        'unit_price' => '15.00',
        'hour' => 8,
        'minute' => 30,
        'period' => 'AM',
        'delivery_place' => 'Junto a la escuela',
        'total' => '0.01',
        'delivered' => true,
    ], $overrides);
}

beforeEach(function () {
    Carbon::setTestNow(Carbon::parse('2026-11-27 10:00:00', 'America/Guatemala'));
});

afterEach(function () {
    Carbon::setTestNow();
});

test('business routes require authentication', function () {
    $this->get(route('compras.index'))->assertRedirect(route('login'));
    $this->post(route('ventas.store'), saleData())->assertRedirect(route('login'));
});

test('purchases can be saved searched edited and deleted with server calculated totals', function () {
    $this->actingAs(User::factory()->create());
    $this->post(route('compras.store'), purchaseData())->assertRedirect(route('compras.index', ['semana' => '2026-11-27']));
    $purchase = Purchase::firstOrFail();
    expect($purchase->total)->toBe('50.00');
    $this->get(route('compras.index'))->assertOk()->assertSee('Historial de compras')->assertSee('Q50.00')->assertSee('Buscar producto');
    $this->get(route('compras.index', ['buscar' => 'Harina']))->assertOk()->assertSee('Harina')->assertSee('Q50.00');
    $this->get(route('compras.index', ['buscar' => 'Otro']))->assertDontSee('Harina');
    $this->get(route('compras.edit', $purchase))->assertOk()->assertSee('Editar compra');
    $this->put(route('compras.update', $purchase), purchaseData(['quantity' => 3, 'unit_price' => '0.10']))->assertRedirect();
    expect($purchase->fresh()->total)->toBe('0.30');
    $this->delete(route('compras.destroy', $purchase))->assertRedirect();
    $this->assertDatabaseCount('purchases', 0);
});

test('invalid purchases and sales are rejected', function () {
    $this->actingAs(User::factory()->create());
    $this->post(route('compras.store'), purchaseData(['product_name' => '', 'quantity' => -1, 'unit_price' => '-5']))
        ->assertSessionHasErrors(['product_name', 'quantity', 'unit_price']);
    $this->post(route('ventas.store'), saleData(['customer_name' => '', 'delivery_place' => '', 'quantity' => 0, 'hour' => 13, 'minute' => 60, 'period' => 'XX']))
        ->assertSessionHasErrors(['customer_name', 'delivery_place', 'quantity', 'hour', 'minute', 'period']);
    $this->assertDatabaseCount('purchases', 0);
    $this->assertDatabaseCount('sales', 0);
});

test('sales use 12 hour inputs and count as income immediately without delivery status', function () {
    $this->actingAs(User::factory()->create());
    $this->post(route('ventas.store'), saleData())->assertRedirect(route('ventas.index', ['semana' => '2026-11-27']));
    $sale = Sale::firstOrFail();
    expect($sale->unit_price)->toBe('10.00')->and($sale->total)->toBe('100.00')->and($sale->delivery_time)->toBe('08:30:00');
    $this->get(route('dashboard'))->assertOk()->assertSee('Q100.00')->assertViewHas('sold', 10000);
    $this->get(route('ventas.index'))->assertOk()->assertSee('8:30 de la mañana')->assertDontSee('Marcar como entregado')->assertDontSee('Pendiente');
    $this->patch('/ventas/'.$sale->id.'/estado', ['delivered' => '1'])->assertNotFound();
});

test('noon and midnight are converted correctly', function () {
    $this->actingAs(User::factory()->create());
    $this->post(route('ventas.store'), saleData(['hour' => 12, 'minute' => 0, 'period' => 'AM']));
    $this->post(route('ventas.store'), saleData(['hour' => 12, 'minute' => 0, 'period' => 'PM']));
    expect(Sale::orderBy('id')->first()->delivery_time)->toBe('00:00:00');
    expect(Sale::orderByDesc('id')->first()->delivery_time)->toBe('12:00:00');
});

test('dashboard filters purchases and all sales by date', function () {
    $this->actingAs(User::factory()->create());
    Purchase::create(['product_name' => 'Uno', 'quantity' => 1, 'unit_price' => '500.00', 'total' => '500.00', 'purchase_date' => '2026-11-27']);
    Purchase::create(['product_name' => 'Otro', 'quantity' => 1, 'unit_price' => '10.00', 'total' => '10.00', 'purchase_date' => '2026-10-01']);
    Sale::create(['customer_name' => 'Entregado', 'quantity' => 2, 'unit_price' => '425.00', 'total' => '850.00', 'delivery_date' => '2026-11-27', 'delivery_time' => '16:00:00', 'delivery_place' => 'Casa', 'delivered' => true]);
    Sale::create(['customer_name' => 'Después', 'quantity' => 3, 'unit_price' => '2.00', 'total' => '6.00', 'delivery_date' => '2026-11-28', 'delivery_time' => '09:00:00', 'delivery_place' => 'Casa']);
    Sale::create(['customer_name' => 'Atrasado', 'quantity' => 1, 'unit_price' => '1.00', 'total' => '1.00', 'delivery_date' => '2026-11-20', 'delivery_time' => '10:00:00', 'delivery_place' => 'Casa']);
    $this->get(route('dashboard', ['periodo' => 'hoy']))->assertOk()->assertViewHas('invested', 50000)->assertViewHas('sold', 85000)->assertSee('Q350.00')->assertDontSee('Próximos pedidos pendientes');
    $this->get(route('dashboard', ['periodo' => 'semana']))->assertViewHas('invested', 50000)->assertViewHas('sold', 85600);
    $this->get(route('dashboard', ['periodo' => 'mes']))->assertViewHas('invested', 50000);
    $this->get(route('dashboard', ['periodo' => 'todo']))->assertViewHas('invested', 51000);
    $this->get(route('dashboard'))->assertViewHas('sold', 85700);
    $this->get(route('dashboard', ['periodo' => 'incorrecto']))->assertBadRequest();
});

test('business records are shared between registered users', function () {
    $first = User::factory()->create();
    $second = User::factory()->create();
    $this->actingAs($first)->post(route('compras.store'), purchaseData());
    $this->actingAs($second)->get(route('dashboard', ['periodo' => 'todo']))->assertOk()->assertViewHas('invested', 5000);
});

test('money calculations use exact cents for totals and dashboard differences', function () {
    $this->actingAs(User::factory()->create());
    $this->post(route('compras.store'), purchaseData(['quantity' => 3, 'unit_price' => '0.10']));
    Sale::create(['customer_name' => 'Anterior', 'quantity' => 1, 'unit_price' => '0.29', 'total' => '0.29', 'delivery_date' => '2026-11-27', 'delivery_time' => '08:00:00', 'delivery_place' => 'Casa']);
    $this->get(route('dashboard'))->assertOk()->assertViewHas('invested', 30)->assertViewHas('sold', 29)->assertSee('Q-0.01');
});

test('histories show a selected monday to sunday week and allow viewing all weeks', function () {
    $this->actingAs(User::factory()->create());
    $this->post(route('compras.store'), purchaseData(['product_name' => 'Anterior', 'purchase_date' => '2026-11-22']));
    $this->post(route('compras.store'), purchaseData(['product_name' => 'Actual', 'purchase_date' => '2026-11-23']));
    $this->post(route('compras.store'), purchaseData(['product_name' => 'Domingo', 'purchase_date' => '2026-11-29']));
    $this->post(route('ventas.store'), saleData(['customer_name' => 'Cliente anterior', 'delivery_date' => '2026-11-22']));
    $this->post(route('ventas.store'), saleData(['customer_name' => 'Cliente actual', 'delivery_date' => '2026-11-29']));

    $this->get(route('compras.index'))->assertSee('Actual')->assertSee('Domingo')->assertDontSee('Anterior</h3>', false);
    $this->get(route('compras.index', ['semana' => '2026-11-22']))->assertSee('Anterior</h3>', false)->assertDontSee('Actual</h3>', false);
    $this->get(route('compras.index', ['semana' => 'todas']))->assertSee('Anterior</h3>', false)->assertSee('Actual</h3>', false);
    $this->get(route('ventas.index'))->assertSee('Cliente actual')->assertDontSee('Cliente anterior');
    $this->get(route('ventas.index', ['semana' => '2026-11-22']))->assertSee('Cliente anterior')->assertDontSee('Cliente actual');
    $this->get(route('ventas.index', ['semana' => 'todas']))->assertSee('Cliente anterior')->assertSee('Cliente actual');
});

test('weekly comparisons count all sales and identify both highest weeks', function () {
    $this->actingAs(User::factory()->create());
    Purchase::create(['product_name' => 'Inversión', 'quantity' => 1, 'unit_price' => '500.00', 'total' => '500.00', 'purchase_date' => '2026-12-31']);
    $previouslyDelivered = Sale::create(['customer_name' => 'Primero', 'quantity' => 2, 'unit_price' => '425.00', 'total' => '850.00', 'delivery_date' => '2027-01-03', 'delivery_time' => '08:00:00', 'delivery_place' => 'Casa']);
    \Illuminate\Support\Facades\DB::table('sales')->where('id', $previouslyDelivered->id)->update(['delivered' => true]);
    Sale::create(['customer_name' => 'Otro cliente', 'quantity' => 9, 'unit_price' => '100.00', 'total' => '900.00', 'delivery_date' => '2027-01-04', 'delivery_time' => '08:00:00', 'delivery_place' => 'Casa']);
    Sale::create(['customer_name' => 'Otro', 'quantity' => 1, 'unit_price' => '100.00', 'total' => '100.00', 'delivery_date' => '2027-01-04', 'delivery_time' => '08:00:00', 'delivery_place' => 'Casa']);

    $response = $this->get(route('dashboard', ['periodo' => 'todo']))->assertOk()
        ->assertSee('Del 28/12/2026 al 03/01/2027')
        ->assertSee('Del 04/01/2027 al 10/01/2027')
        ->assertSee('Q350.00')->assertSee('Más dinero vendido')->assertSee('Más productos pedidos');
    $weeks = $response->viewData('weeks')->getCollection();
    expect($weeks['2026-12-28'])->toMatchArray(['invested' => 50000, 'sold' => 85000, 'quantity' => 2]);
    expect($weeks['2027-01-04'])->toMatchArray(['invested' => 0, 'sold' => 100000, 'quantity' => 10]);
    expect($response->viewData('mostSold'))->toBe(100000)->and($response->viewData('mostProducts'))->toBe(10);
});
