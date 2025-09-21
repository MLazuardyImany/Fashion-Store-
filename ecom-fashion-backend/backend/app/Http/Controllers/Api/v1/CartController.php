<?php
namespace App\Http\Controllers\Api\v1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Cart,CartItem,Product,Inventory};

class CartController extends Controller {
    public function show(Request $r){
        $cart = Cart::firstOrCreate(['user_id'=>$r->user()->id]);
        $items = CartItem::with('product')->where('cart_id',$cart->id)->get();
        return ['items'=>$items];
    }
    public function store(Request $r){
        $data = $r->validate(['product_id'=>'required|exists:products,id','inventory_id'=>'nullable|exists:inventories,id','qty'=>'required|integer|min:1']);
        $cart = Cart::firstOrCreate(['user_id'=>$r->user()->id]);
        $p = Product::findOrFail($data['product_id']);
        $item = CartItem::create([
            'cart_id'=>$cart->id,
            'product_id'=>$p->id,
            'inventory_id'=>$data['inventory_id'] ?? null,
            'qty'=>$data['qty'],
            'price_snapshot'=>$p->discount_price ?? $p->price,
        ]);
        return response()->json($item,201);
    }
    public function update(Request $r, CartItem $item){
        $r->validate(['qty'=>'required|integer|min:1']);
        $item->update(['qty'=>$r->qty]);
        return ['message'=>'updated'];
    }
    public function destroy(Request $r, CartItem $item){ $item->delete(); return ['message'=>'deleted']; }
}