@extends('layouts.shop')
@section('content')
<form method="POST" action="{{ route('orders.store') }}" class="bg-white rounded-xl p-6 max-w-3xl space-y-4"
 x-data="{ products: {{ Illuminate\Support\Js::from($products->keyBy('id')) }}, items: [{product_id: '', qty: 1}], discount: 0,
   get sum() { return this.items.reduce((s, i) => s + (this.products[i.product_id]?.price || 0) * i.qty, 0) * (1 - (this.discount || 0) / 100) } }">
  @csrf
  <h1 class="text-lg font-bold">Nouvelle vente</h1>
  @if($products->isEmpty())<p class="text-slate-500">Aucun produit en stock. Ajoutez des produits d’abord.</p>@endif
  <template x-for="(it, i) in items" :key="i">
    <div class="flex gap-2">
      <select class="border rounded px-3 py-2 flex-1" :name="'items[' + i + '][product_id]'" x-model="it.product_id" required>
        <option value="">Produit…</option>
        @foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name }} — {{ number_format($p->price, 0, ',', ' ') }} ({{ $p->stock }} en stock)</option>@endforeach
      </select>
      <input type="number" min="1" class="border rounded px-3 py-2 w-24" :name="'items[' + i + '][qty]'" x-model.number="it.qty" required>
      <button type="button" class="text-red-600" @click="items.splice(i, 1)" x-show="items.length > 1">✕</button>
    </div>
  </template>
  <button type="button" class="text-blue-600 text-sm" @click="items.push({product_id: '', qty: 1})">+ Ajouter une ligne</button>
  <div class="grid gap-3 sm:grid-cols-3">
    <label class="text-sm">Client<select name="client_id" class="w-full border rounded px-3 py-2 mt-1"><option value="">Client de passage</option>@foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></label>
    <label class="text-sm">Paiement<select name="payment" class="w-full border rounded px-3 py-2 mt-1">@foreach(['Espèces', 'Mobile Money', 'Carte', 'Virement', 'Crédit'] as $m)<option>{{ $m }}</option>@endforeach</select></label>
    <label class="text-sm">Remise (%)<input type="number" min="0" max="100" name="discount" x-model.number="discount" class="w-full border rounded px-3 py-2 mt-1"></label>
  </div>
  <div class="flex justify-between items-center"><b class="text-xl">Total : <span x-text="Math.round(sum).toLocaleString('fr-FR')"></span> FCFA</b>
  <button class="px-5 py-2 rounded bg-emerald-600 text-white">Encaisser</button></div>
</form>
@endsection
