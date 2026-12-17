<!doctype html><html lang="fr"><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#222}h1{color:#059669;margin:0}
table{width:100%;border-collapse:collapse;margin-top:18px}th,td{border-bottom:1px solid #ddd;padding:7px;text-align:left}th{background:#f1f5f9}.r{text-align:right}
</style></head><body>
<h1>Boutik</h1><p>Facture <b>{{ $order->number }}</b><br>Date : {{ $order->created_at->format('d/m/Y H:i') }}<br>
Client : {{ $order->client?->name ?? 'Client de passage' }}<br>Vendeur : {{ $order->user->name }} · Paiement : {{ $order->payment }}</p>
<table><tr><th>Article</th><th class="r">Qté</th><th class="r">Prix unitaire</th><th class="r">Total</th></tr>
@foreach($order->items as $i)<tr><td>{{ $i->name }}</td><td class="r">{{ $i->qty }}</td><td class="r">{{ number_format($i->price, 0, ',', ' ') }}</td><td class="r">{{ number_format($i->qty * $i->price, 0, ',', ' ') }}</td></tr>@endforeach</table>
@if($order->discount > 0)<p class="r">Remise : {{ $order->discount + 0 }} %</p>@endif
<h2 class="r">Total : {{ number_format($order->total, 0, ',', ' ') }} FCFA</h2>
<p style="text-align:center;margin-top:40px">Merci de votre confiance.</p></body></html>
