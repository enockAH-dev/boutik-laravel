@extends('layouts.shop')
@section('content')
<div class="flex justify-between mb-4"><h1 class="text-lg font-bold">Commandes</h1>
  <span><a href="{{ route('orders.export') }}" class="px-4 py-2 border rounded bg-white">Exporter (Excel)</a>
  <a href="{{ route('orders.create') }}" class="px-4 py-2 rounded bg-emerald-600 text-white ml-2">Nouvelle vente</a></span></div>
<div class="bg-white rounded-xl overflow-x-auto"><table class="w-full text-left text-sm">
<tr class="border-b text-slate-500"><th class="p-3">N°</th><th>Date</th><th>Client</th><th>Vendeur</th><th>Paiement</th><th>Total</th><th></th></tr>
@forelse($orders as $o)
<tr class="border-b"><td class="p-3 font-medium">{{ $o->number }}</td><td>{{ $o->created_at->format('d/m/Y H:i') }}</td><td>{{ $o->client?->name ?? '—' }}</td><td>{{ $o->user->name }}</td><td>{{ $o->payment }}</td><td>{{ number_format($o->total, 0, ',', ' ') }} FCFA</td>
<td class="p-3 text-right"><a class="text-blue-600" href="{{ route('orders.show', $o) }}">Voir</a> <a class="text-blue-600 ml-2" href="{{ route('orders.pdf', $o) }}">PDF</a></td></tr>
@empty<tr><td class="p-4 text-slate-500" colspan="7">Aucune commande.</td></tr>@endforelse
</table></div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
