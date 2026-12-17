<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    private function rules(?Product $p = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'sku' => ['nullable', 'max:60', Rule::unique('products', 'sku')->ignore($p?->id)],
            'buy_price' => 'required|numeric|min:0', 'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0', 'alert_threshold' => 'required|integer|min:0',
        ];
    }
    public function index(Request $r)
    {
        $products = Product::when($r->q, fn ($q, $s) => $q->where('name', 'like', "%$s%")->orWhere('sku', 'like', "%$s%"))
            ->orderBy('name')->paginate(15)->withQueryString();
        return view('products.index', compact('products'));
    }
    public function create() { return view('products.form', ['product' => new Product(['alert_threshold' => 5])]); }
    public function store(Request $r)
    {
        Product::create($r->validate($this->rules()));
        return redirect()->route('products.index')->with('ok', 'Produit créé.');
    }
    public function edit(Product $product) { return view('products.form', compact('product')); }
    public function update(Request $r, Product $product)
    {
        $product->update($r->validate($this->rules($product)));
        return redirect()->route('products.index')->with('ok', 'Produit modifié.');
    }
    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('ok', 'Produit supprimé.');
    }
}
