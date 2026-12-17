@extends('layouts.shop')
@section('content')
<form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}" class="bg-white rounded-xl p-6 max-w-lg space-y-3">
  @csrf @if($product->exists) @method('PUT') @endif
  <h1 class="text-lg font-bold">{{ $product->exists ? 'Modifier' : 'Nouveau' }} produit</h1>
  @foreach(['name' => ['Nom', 'text'], 'sku' => ['Référence / code-barres', 'text'], 'buy_price' => ['Prix d’achat', 'number'], 'price' => ['Prix de vente', 'number'], 'stock' => ['Stock', 'number'], 'alert_threshold' => ['Seuil d’alerte', 'number']] as $k => [$l, $t])
    <label class="block text-sm">{{ $l }}<input type="{{ $t }}" step="any" name="{{ $k }}" value="{{ old($k, $product->$k) }}" class="w-full border rounded px-3 py-2 mt-1"></label>
  @endforeach
  <button class="px-4 py-2 rounded bg-emerald-600 text-white">Enregistrer</button>
</form>
@endsection
