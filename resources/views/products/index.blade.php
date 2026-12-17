@extends('layouts.shop')
@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<div class="flex flex-wrap justify-between gap-2 mb-4">
  <form class="flex gap-2"><input name="q" value="{{ request('q') }}" placeholder="Rechercher" class="border rounded px-3 py-2"><button class="px-4 py-2 border rounded bg-white">OK</button></form>
  @if($admin)<a href="{{ route('products.create') }}" class="px-4 py-2 rounded bg-emerald-600 text-white">Nouveau produit</a>@endif
</div>
<div class="bg-white rounded-xl overflow-x-auto"><table class="w-full text-left text-sm">
<tr class="border-b text-slate-500"><th class="p-3">Produit</th><th>Réf.</th>@if($admin)<th>Prix d’achat</th>@endif<th>Prix de vente</th><th>Stock</th><th></th></tr>
@forelse($products as $p)
<tr class="border-b"><td class="p-3 font-medium">{{ $p->name }}</td><td>{{ $p->sku }}</td>@if($admin)<td>{{ number_format($p->buy_price, 0, ',', ' ') }}</td>@endif
<td>{{ number_format($p->price, 0, ',', ' ') }}</td>
<td><span class="px-2 py-0.5 rounded text-white {{ $p->stock <= 0 ? 'bg-red-600' : ($p->stock <= $p->alert_threshold ? 'bg-amber-500' : 'bg-green-600') }}">{{ $p->stock }}</span></td>
<td class="text-right p-3">@if($admin)<a class="text-blue-600" href="{{ route('products.edit', $p) }}">Modifier</a>
<form class="inline" method="POST" action="{{ route('products.destroy', $p) }}" onsubmit="return confirm('Supprimer ce produit ?')">@csrf @method('DELETE')<button class="text-red-600 ml-2">Supprimer</button></form>@endif</td></tr>
@empty<tr><td class="p-4 text-slate-500" colspan="6">Aucun produit.</td></tr>@endforelse
</table></div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
