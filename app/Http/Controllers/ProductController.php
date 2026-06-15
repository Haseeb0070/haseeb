<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller {

    public function index(){
        return Product::all();
    }

    public function byCategory($category){
        return Product::where('category',$category)->get();
    }
    public function bySearch(Request $request){
        $query = Product::query();
        // 🔎 Search keyword
    if ($request->filled('search')) {
        $search = trim($request->search);
        $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%");
        });
    }
    // 📂 Category filter
    if ($request->filled('category')) {
        $query->where('category', $request->category);
    }
    // 💰 Price range
    if ($request->filled('min')) {
        $query->where('price', '>=', $request->min);
    }
    if ($request->filled('max')) {
        $query->where('price', '<=', $request->max);
    }
    switch ($request->sort) {
        case 'price_asc':
            $query->orderBy('price', 'asc');
            break;

        case 'price_desc':
            $query->orderBy('price', 'desc');
            break;

        case 'latest':
            $query->latest();
            break;

        default:
            $query->latest();
            break;
    }
    // 📄 Pagination

    return $query->paginate(12);

    }

    public function store(Request $request){
        $path = $request->file('image')->store('products','public');

        return Product::create([
            'name'=>$request->name,
            'price'=>$request->price,
            'description'=>$request->description,
            'category'=>$request->category,
            'image'=>$path
        ]);
    }

    public function destroy($id){

        $product = Product::find($id);
        $product && Storage::delete('public/' . $product->image) && $product->delete();   
        return response()->json(['message' => $product ? 'Deleted' : 'Not found']);
         }
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->name = $request->name;
        $product->price = $request->price;
        $product->category = $request->category;

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('products', 'public');
            $product->image = $image;
        }

        $product->save();

        return response()->json([
            'message' => 'Product updated successfully',
            'product' => $product
        ]);
    }

}
