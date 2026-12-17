@extends('layouts.shop')
@section('content')
<div class="bg-white rounded-xl p-6 max-w-3xl">
  <div class="flex justify-between"><h1 class="text-lg font-bold">Facture {{ $order->number }}</h1>
    <span><a class="px-3 py-2 border rounded" href="{{ route('orders.pdf', $order) }}">Télécharger le PDF</a>
    @if(auth()->user()->isAdmin())<form class="inline" method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Annuler cette commande et restituer le stock ?')">@csrf @method('DELETE')<button class="px-3 py-2 border border-red-300 text-red-600 rounded ml-2">Annuler</button></form>@endif</span></div>
  <p class="text-sm text-slate-500 my-3">{{ $order->created_at->format('d/m/Y H:i') }} · Client : {{ $order->client?->name ?? 'de passage' }} · Vendeur : {{ $order->user->name }} · {{ $order->payment }}</p>
  <table class="w-full text-sm"><tr class="border-b text-left text-slate-500"><th class="py-2">Article</th><th>Qté</th><th>Prix</th><th class="text-right">Total</th></tr>
  @foreach($order->items as $i)<tr class="border-b"><td class="py-2">{{ $i->name }}</td><td>{{ $i->qty }}</td><td>{{ number_format($i->price, 0, ',', ' ') }}</td><td class="text-right">{{ number_format($i->qty * $i->price, 0, ',', ' ') }}</td></tr>@endforeach</table>
  @if($order->discount > 0)<p class="text-right mt-2">Remise : {{ $order->discount + 0 }} %</p>@endif
  <p class="text-right text-xl font-bold mt-2">Total : {{ number_format($order->total, 0, ',', ' ') }} FCFA</p>
</div>
@endsection
