<?php
namespace App\Http\Controllers\Api\v1;
use App\Http\Controllers\Controller;
use App\Models\{Product,Category};
use Illuminate\Http\Request;

class ProductController extends Controller {
    public function categories(){ return Category::query()->select('id','name','slug')->get(); }
    public function index(Request $req){
        $q = Product::with(['images','category','inventories'])->where('status','published');
        if ($s = $req->query('search')) $q->where('name','like',"%$s%");
        if ($cat = $req->query('category')) $q->whereHas('category', fn($w)=>$w->where('slug',$cat));
        if ($min = $req->query('min')) $q->where('price','>=',$min);
        if ($max = $req->query('max')) $q->where('price','<=',$max);
        $sort = $req->query('sort');
        if ($sort==='price_asc') $q->orderBy('price');
        elseif ($sort==='price_desc') $q->orderByDesc('price');
        else $q->latest();
        return $q->paginate(12);
    }
    public function show($slug){
        return Product::with(['images','category','inventories'])->where('slug',$slug)->firstOrFail();
    }
}