<?php
namespace App\Http\Controllers;
use App\Models\{Order, OrderItem, Product};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $r)
    {
        $admin = $r->user()->isAdmin();
        $p = in_array($r->p, ['day', 'week', 'month']) ? $r->p : 'day';
        $from = match ($p) { 'week' => now()->subDays(7), 'month' => now()->subDays(30), default => now()->startOfDay() };
        $own = fn ($q) => $q->when(! $admin, fn ($x) => $x->where('user_id', $r->user()->id));
        $base = $own(Order::query())->where('created_at', '>=', $from);
        $ids = (clone $base)->select('id');
        $revenue = (clone $base)->sum('total');
        $count = (clone $base)->count();
        $top = OrderItem::selectRaw('name, sum(qty) as q, sum(qty*price) as ca')->whereIn('order_id', $ids)->groupBy('name')->orderByDesc('q')->limit(5)->get();
        $profit = $admin ? OrderItem::whereIn('order_id', $ids)->selectRaw('sum(qty*(price-cost)) as b')->value('b') : null;
        $raw = $own(Order::query())->where('created_at', '>=', now()->subDays(13)->startOfDay())
            ->selectRaw('DATE(created_at) as d, sum(total) as t')->groupBy('d')->pluck('t', 'd');
        $chart = collect(range(13, 0))->map(fn ($i) => ['d' => now()->subDays($i)->format('d/m'), 't' => (float) ($raw[now()->subDays($i)->toDateString()] ?? 0)]);
        $low = Product::whereColumn('stock', '<=', 'alert_threshold')->orderBy('stock')->get();
        $sold = OrderItem::whereIn('order_id', $ids)->pluck('product_id');
        $flops = Product::where('stock', '>', 0)->whereNotIn('id', $sold)->limit(8)->get();
        return view('dashboard', compact('p', 'admin', 'revenue', 'count', 'top', 'profit', 'chart', 'low', 'flops'));
    }
}
