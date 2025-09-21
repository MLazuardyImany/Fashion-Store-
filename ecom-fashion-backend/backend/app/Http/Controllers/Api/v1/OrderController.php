<?php
namespace App\Http\Controllers\Api\v1;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Order};

class OrderController extends Controller {
    public function index(Request $r){ return Order::where('user_id',$r->user()->id)->latest()->paginate(10); }
    public function show(Request $r, $code){ return Order::where('user_id',$r->user()->id)->where('code',$code)->with('items')->firstOrFail(); }
}