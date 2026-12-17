<?php
namespace App\Http\Controllers;
use App\Models\{Client, Order, Product};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    private function scoped()
    {
        return Order::with('client', 'user')->when(! auth()->user()->isAdmin(), fn ($q) => $q->where('user_id', auth()->id()));
    }
    private function allow(Order $o): void
    {
        abort_unless(auth()->user()->isAdmin() || $o->user_id === auth()->id(), 403);
    }
    public function index() { return view('orders.index', ['orders' => $this->scoped()->latest()->paginate(15)]); }
    public function create()
    {
        return view('orders.create', [
            'products' => Product::where('stock', '>', 0)->orderBy('name')->get(['id', 'name', 'price', 'stock']),
            'clients' => Client::orderBy('name')->get(['id', 'name']),
        ]);
    }
    public function store(Request $r)
    {
        $d = $r->validate([
            'client_id' => 'nullable|exists:clients,id',
            'payment' => 'required|in:Espèces,Mobile Money,Carte,Virement,Crédit',
            'discount' => 'nullable|numeric|min:0|max:100',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);
        $order = DB::transaction(function () use ($d, $r) {
            $order = Order::create(['number' => 'TMP' . uniqid(), 'client_id' => $d['client_id'] ?? null, 'user_id' => $r->user()->id,
                'payment' => $d['payment'], 'discount' => $d['discount'] ?? 0, 'total' => 0]);
            $sum = 0;
            foreach ($d['items'] as $i) {
                $p = Product::lockForUpdate()->find($i['product_id']);
                if ($p->stock < $i['qty']) {
                    throw ValidationException::withMessages(['items' => "Stock insuffisant pour {$p->name} (reste {$p->stock})."]);
                }
                $p->decrement('stock', $i['qty']);
                $order->items()->create(['product_id' => $p->id, 'name' => $p->name, 'qty' => $i['qty'], 'price' => $p->price, 'cost' => $p->buy_price]);
                $sum += $p->price * $i['qty'];
            }
            $order->update(['number' => 'FAC-' . date('Y') . '-' . str_pad($order->id, 5, '0', STR_PAD_LEFT), 'total' => $sum * (1 - $order->discount / 100)]);
            return $order;
        });
        return redirect()->route('orders.show', $order)->with('ok', 'Commande enregistrée.');
    }
    public function show(Order $order)
    {
        $this->allow($order);
        return view('orders.show', ['order' => $order->load('items', 'client', 'user')]);
    }
    public function pdf(Order $order)
    {
        $this->allow($order);
        return Pdf::loadView('orders.pdf', ['order' => $order->load('items', 'client', 'user')])->download($order->number . '.pdf');
    }
    public function export()
    {
        $orders = $this->scoped()->latest()->get();
        return response()->streamDownload(function () use ($orders) {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF");
            fputcsv($o, ['N° facture', 'Date', 'Client', 'Vendeur', 'Paiement', 'Remise %', 'Total'], ';');
            foreach ($orders as $x) {
                fputcsv($o, [$x->number, $x->created_at->format('d/m/Y H:i'), $x->client?->name, $x->user->name, $x->payment, $x->discount, $x->total], ';');
            }
            fclose($o);
        }, 'commandes.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            foreach ($order->items as $i) { Product::where('id', $i->product_id)->increment('stock', $i->qty); }
            $order->delete();
        });
        return redirect()->route('orders.index')->with('ok', 'Commande annulée, stock restitué.');
    }
}
