<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index', [
            'products' => Product::all()
        ]);
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imagePath
        ]);

        return redirect('/products');
    }

    public function addToCart($id)
    {
        $cart = Session::get('cart', []);

        $cart[$id] = ($cart[$id] ?? 0) + 1;

        Session::put('cart', $cart);

        return redirect('/cart');
    }

    public function minus($id)
    {
        $cart = Session::get('cart', []);

        if(isset($cart[$id])){
            $cart[$id]--;

            if($cart[$id] <= 0){
                unset($cart[$id]);
            }
        }

        Session::put('cart', $cart);

        return redirect('/cart');
    }

    public function cart()
    {
        $cart = Session::get('cart', []);

        $products = Product::whereIn('id', array_keys($cart))->get();

        $total = 0;

        foreach($products as $p){
            $p->qty = $cart[$p->id];
            $total += $p->price * $p->qty;
        }
        return view('products.cart', compact('products','total'));
    }

    public function checkout()
    {
        return view('products.checkout');
    }

    public function checkoutConfirm()
    {
        session()->forget('cart');

        return redirect('/products')->with('success', 'Ödəniş tamamlandı!');
    }
}