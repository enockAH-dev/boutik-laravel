@extends('layouts.shop')
@section('content')
<div class="flex justify-between mb-4"><h1 class="text-lg font-bold">Utilisateurs</h1><a href="{{ route('users.create') }}" class="px-4 py-2 rounded bg-emerald-600 text-white">Nouvel utilisateur</a></div>
<div class="bg-white rounded-xl"><table class="w-full text-left text-sm"><tr class="border-b text-slate-500"><th class="p-3">Nom</th><th>Email</th><th>Rôle</th><th></th></tr>
@foreach($users as $u)<tr class="border-b"><td class="p-3 font-medium">{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->role }}</td>
<td class="p-3 text-right">@if($u->id !== auth()->id())<form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Supprimer cet utilisateur ?')">@csrf @method('DELETE')<button class="text-red-600">Supprimer</button></form>@endif</td></tr>@endforeach</table></div>
@endsection
