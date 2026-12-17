<?php
namespace App\Http\Controllers;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    private function rules(): array
    {
        return ['name' => 'required|string|max:255', 'phone' => 'nullable|string|max:30', 'email' => 'nullable|email', 'address' => 'nullable|string|max:255'];
    }
    public function index(Request $r)
    {
        $clients = Client::withSum('orders', 'total')->when($r->q, fn ($q, $s) => $q->where('name', 'like', "%$s%"))
            ->orderBy('name')->paginate(15)->withQueryString();
        return view('clients.index', compact('clients'));
    }
    public function create() { return view('clients.form', ['client' => new Client]); }
    public function store(Request $r)
    {
        Client::create($r->validate($this->rules()));
        return redirect()->route('clients.index')->with('ok', 'Client créé.');
    }
    public function edit(Client $client) { return view('clients.form', compact('client')); }
    public function update(Request $r, Client $client)
    {
        $client->update($r->validate($this->rules()));
        return redirect()->route('clients.index')->with('ok', 'Client modifié.');
    }
    public function destroy(Client $client)
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $client->delete();
        return back()->with('ok', 'Client supprimé.');
    }
}
