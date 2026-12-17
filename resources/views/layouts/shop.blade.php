<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Boutik</title>
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body class="bg-slate-100 text-slate-800">
<nav class="bg-white border-b px-4 py-3 flex flex-wrap gap-4 items-center text-sm font-medium">
  <b class="text-emerald-600 text-lg">Boutik</b>
  <a href="{{ route('dashboard') }}">Tableau de bord</a>
  <a href="{{ route('orders.create') }}">Caisse</a>
  <a href="{{ route('orders.index') }}">Commandes</a>
  <a href="{{ route('products.index') }}">Produits</a>
  <a href="{{ route('clients.index') }}">Clients</a>
  @if(auth()->user()->isAdmin())<a href="{{ route('users.index') }}">Utilisateurs</a>@endif
  <span class="ml-auto text-slate-500">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
  <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-red-600">Quitter</button></form>
</nav>
<main class="max-w-6xl mx-auto p-4">
  @if(session('ok'))<div class="mb-4 rounded bg-emerald-100 text-emerald-800 p-3">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="mb-4 rounded bg-red-100 text-red-800 p-3">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  @yield('content')
</main>
</body></html>
