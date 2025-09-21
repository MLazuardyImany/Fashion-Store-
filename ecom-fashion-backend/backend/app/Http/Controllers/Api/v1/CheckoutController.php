<?php
namespace App\Http\Controllers\Api\v1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\{Cart,CartItem,Address,Order,OrderItem,Payment,Inventory};

class CheckoutController extends Controller {
    public function checkout(Request $r){
        $user = $r->user();
        $cart = Cart::firstOrCreate(['user_id'=>$user->id]);
        $items = CartItem::where('cart_id',$cart->id)->get();
        if ($items->isEmpty()) return response()->json(['message'=>'cart empty'],422);
        $address = Address::where('user_id',$user->id)->where('is_default',true)->first();
        if (!$address) return response()->json(['message'=>'no default address'],422);

        return DB::transaction(function() use($user,$items,$address,$cart){
            $subtotal = $items->sum(fn($i)=> $i->qty * $i->price_snapshot);
            $shipping = 15000; $total = $subtotal + $shipping;
            $order = Order::create([
                'user_id'=>$user->id,
                'code'=> 'ORD-'.strtoupper(Str::random(10)),
                'address_snapshot'=>$address->toArray(),
                'subtotal'=>$subtotal, 'shipping_fee'=>$shipping, 'total'=>$total,
                'status'=>'pending',
            ]);
            foreach ($items as $i){
                OrderItem::create([
                    'order_id'=>$order->id,
                    'product_id'=>$i->product_id,
                    'inventory_id'=>$i->inventory_id,
                    'qty'=>$i->qty,
                    'price'=>$i->price_snapshot,
                ]);
                if ($i->inventory_id) Inventory::where('id',$i->inventory_id)->decrement('stock', $i->qty);
            }
            Payment::create(['order_id'=>$order->id,'provider'=>'sandbox','method'=>'dummy','amount'=>$total,'status'=>'pending']);
            CartItem::where('cart_id',$cart->id)->delete();
            return response()->json(['code'=>$order->code,'status'=>$order->status,'total'=>$order->total]);
        });
    }

    public function webhook(Request $r){
        return ['message'=>'ok'];
    }
}