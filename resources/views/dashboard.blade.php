@extends('layouts.shop')
@section('content')
@php $f = fn ($n) => number_format($n ?? 0, 0, ',', ' ') . ' FCFA'; @endphp
<div class="flex gap-2 mb-4">
  @foreach(['day' => 'Jour', 'week' => 'Semaine', 'month' => 'Mois'] as $k => $l)
    <a href="?p={{ $k }}" class="px-4 py-2 rounded border {{ $p === $k ? 'bg-emerald-600 text-white' : 'bg-white' }}">{{ $l }}</a>
  @endforeach
</div>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-4">
  <div class="bg-white rounded-xl p-4"><div class="text-sm text-slate-500">Chiffre d’affaires</div><div class="text-2xl font-bold">{{ $f($revenue) }}</div></div>
  <div class="bg-white rounded-xl p-4"><div class="text-sm text-slate-500">Commandes</div><div class="text-2xl font-bold">{{ $count }}</div></div>
  <div class="bg-white rounded-xl p-4"><div class="text-sm text-slate-500">Panier moyen</div><div class="text-2xl font-bold">{{ $f($count ? $revenue / $count : 0) }}</div></div>
  @if($admin)<div class="bg-white rounded-xl p-4"><div class="text-sm text-slate-500">Bénéfice estimé</div><div class="text-2xl font-bold">{{ $f($profit) }}</div></div>@endif
</div>
<div class="grid gap-4 lg:grid-cols-2">
  <div class="bg-white rounded-xl p-4"><h2 class="font-bold mb-2">Meilleures ventes</h2>
    @forelse($top as $i => $t)<div class="flex justify-between py-1 border-b"><span>{{ $i + 1 }}. {{ $t->name }}</span><b>{{ $t->q }} vendus · {{ $f($t->ca) }}</b></div>
    @empty<p class="text-slate-500">Aucune vente sur la période.</p>@endforelse</div>
  <div class="bg-white rounded-xl p-4"><h2 class="font-bold mb-2">Ventes sur 14 jours</h2><canvas id="c" height="140"></canvas></div>
  <div class="bg-white rounded-xl p-4"><h2 class="font-bold mb-2">Stock faible ou en rupture</h2>
    @forelse($low as $p2)<div class="flex justify-between py-1 border-b"><span>{{ $p2->name }}</span><span class="font-bold {{ $p2->stock == 0 ? 'text-red-600' : 'text-amber-600' }}">{{ $p2->stock }}</span></div>
    @empty<p class="text-slate-500">Aucune alerte.</p>@endforelse</div>
  <div class="bg-white rounded-xl p-4"><h2 class="font-bold mb-2">Produits non vendus sur la période</h2>
    @forelse($flops as $p2)<div class="py-1 border-b">{{ $p2->name }} <span class="text-slate-500">({{ $p2->stock }} en stock)</span></div>
    @empty<p class="text-slate-500">Rien à signaler.</p>@endforelse</div>
</div>
<script>
new Chart(document.getElementById('c'), {type:'bar', data:{labels:@json($chart->pluck('d')), datasets:[{data:@json($chart->pluck('t')), backgroundColor:'#059669'}]}, options:{plugins:{legend:{display:false}}}});
</script>
@endsection
