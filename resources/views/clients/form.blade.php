@extends('layouts.shop')
@section('content')
<form method="POST" action="{{ $client->exists ? route('clients.update', $client) : route('clients.store') }}" class="bg-white rounded-xl p-6 max-w-lg space-y-3">
  @csrf @if($client->exists) @method('PUT') @endif
  <h1 class="text-lg font-bold">{{ $client->exists ? 'Modifier' : 'Nouveau' }} client</h1>
  @foreach(['name' => 'Nom', 'phone' => 'Téléphone', 'email' => 'Email', 'address' => 'Adresse'] as $k => $l)
    <label class="block text-sm">{{ $l }}<input name="{{ $k }}" value="{{ old($k, $client->$k) }}" class="w-full border rounded px-3 py-2 mt-1"></label>
  @endforeach
  <button class="px-4 py-2 rounded bg-emerald-600 text-white">Enregistrer</button>
</form>
@endsection
