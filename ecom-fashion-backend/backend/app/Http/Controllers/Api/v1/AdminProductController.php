<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\ProductImage;

class AdminProductController extends Controller
{
    public function index(Request $r)
    {
        $q = Product::with(['images','category','inventories']);
        if ($s = $r->query('search')) $q->where('name','like',"%$s%");
        return $q->latest()->paginate(20);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'category_id'    => 'required|exists:categories,id',
            'name'           => 'required|string|max:120',
            'description'    => 'nullable|string',
            'price'          => 'required|integer|min:0',
            'discount_price' => 'nullable|integer|lte:price',
            'status'         => 'required|in:draft,published',
        ]);
        $data['slug'] = Str::slug($data['name'].'-'.Str::random(6));
        $p = Product::create($data);
        return response()->json($p->load('images'), 201);
    }

    public function show(Product $product)
    {
        return $product->load(['images','category','inventories']);
    }

    public function update(Request $r, Product $product)
    {
        $data = $r->validate([
            'category_id'    => 'sometimes|exists:categories,id',
            'name'           => 'sometimes|string|max:120',
            'description'    => 'nullable|string',
            'price'          => 'sometimes|integer|min:0',
            'discount_price' => 'nullable|integer|lte:price',
            'status'         => 'sometimes|in:draft,published',
        ]);
        if (isset($data['name'])) {
            $product->slug = Str::slug($data['name'].'-'.Str::random(6));
        }
        $product->update($data);
        return $product->fresh()->load('images');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return ['message' => 'deleted'];
    }

    public function uploadImage(Request $r, Product $product)
    {
        $data = $r->validate([
            'url'        => 'required|url',
            'is_primary' => 'boolean',
        ]);
        if (!empty($data['is_primary'])) {
            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
        }
        $img = ProductImage::create([
            'product_id' => $product->id,
            'url' => $data['url'],
            'is_primary' => $data['is_primary'] ?? false,
        ]);
        return response()->json($img, 201);
    }
}
