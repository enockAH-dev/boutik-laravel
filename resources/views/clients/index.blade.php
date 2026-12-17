@extends('layouts.shop')
@section('content')
<div class="flex flex-wrap justify-between gap-2 mb-4">
  <form class="flex gap-2"><input name="q" value="{{ request('q') }}" placeholder="Rechercher" class="border rounded px-3 py-2"><button class="px-4 py-2 border rounded bg-white">OK</button></form>
  <a href="{{ route('clients.create') }}" class="px-4 py-2 rounded bg-emerald-600 text-white">Nouveau client</a>
</div>
<div class="bg-white rounded-xl overflow-x-auto"><table class="w-full text-left text-sm">
<tr class="border-b text-slate-500"><th class="p-3">Nom</th><th>Téléphone</th><th>Email</th><th>Total achats</th><th></th></tr>
@forelse($clients as $c)
<tr class="border-b"><td class="p-3 font-medium">{{ $c->name }}</td><td>{{ $c->phone }}</td><td>{{ $c->email }}</td><td>{{ number_format($c->orders_sum_total ?? 0, 0, ',', ' ') }} FCFA</td>
<td class="text-right p-3"><a class="text-blue-600" href="{{ route('clients.edit', $c) }}">Modifier</a>
@if(auth()->user()->isAdmin())<form class="inline" method="POST" action="{{ route('clients.destroy', $c) }}" onsubmit="return confirm('Supprimer ce client ?')">@csrf @method('DELETE')<button class="text-red-600 ml-2">Supprimer</button></form>@endif</td></tr>
@empty<tr><td class="p-4 text-slate-500" colspan="5">Aucun client.</td></tr>@endforelse
</table></div>
<div class="mt-4">{{ $clients->links() }}</div>
@endsection
