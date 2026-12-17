<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index() { return view('users.index', ['users' => User::orderBy('name')->get()]); }
    public function create() { return view('users.form'); }
    public function store(Request $r)
    {
        $d = $r->validate(['name' => 'required|max:255', 'email' => 'required|email|unique:users', 'role' => 'required|in:admin,employe', 'password' => 'required|min:8']);
        $d['password'] = Hash::make($d['password']);
        User::create($d);
        return redirect()->route('users.index')->with('ok', 'Utilisateur créé.');
    }
    public function destroy(User $user)
    {
        abort_if($user->id === auth()->id(), 422, 'Vous ne pouvez pas vous supprimer.');
        $user->delete();
        return back()->with('ok', 'Utilisateur supprimé.');
    }
}
