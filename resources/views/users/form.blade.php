@extends('layouts.shop')
@section('content')
<form method="POST" action="{{ route('users.store') }}" class="bg-white rounded-xl p-6 max-w-lg space-y-3">@csrf
  <h1 class="text-lg font-bold">Nouvel utilisateur</h1>
  <label class="block text-sm">Nom<input name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2 mt-1"></label>
  <label class="block text-sm">Email<input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2 mt-1"></label>
  <label class="block text-sm">Rôle<select name="role" class="w-full border rounded px-3 py-2 mt-1"><option value="employe">Employé</option><option value="admin">Administrateur</option></select></label>
  <label class="block text-sm">Mot de passe (8 caractères min.)<input type="password" name="password" class="w-full border rounded px-3 py-2 mt-1"></label>
  <button class="px-4 py-2 rounded bg-emerald-600 text-white">Créer</button>
</form>
@endsection
