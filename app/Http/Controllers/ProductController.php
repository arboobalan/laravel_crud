<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    public function index(){
        $products = Product::latest()->paginate(2);
        return view('products.index', ['products'=>$products]);
    }

    public function create(){
        return view('products.form');
    }

    public function store(Request $request){
      // dd($request->all());
        $request->validate([
            'product_name'=>'required',
            'description'=>'required',
            'mrp' => 'required|numeric',
            'price'=> 'required|numeric',
            'image'=>'required|mimes:png,jpg,jpeg,gif|max:10000'
        ]);

        $imageName = time()." ". $request->image->extension();
        $request->image->move(public_path('products'), $imageName);

        $product = new Product;
        $product->image = $imageName;
        $product->product_name = $request->product_name;
        $product->description = $request->description;
        $product->mrp = $request->mrp;
        $product->price = $request->price;
        $product->save();
        return back()->withSuccess("Product Details Added Successfully...");
    }

    public function show($id){
        $product = Product::where('id', $id)->first();
        return view('products.show', ['product' => $product]);
    }

    public function edit($id){
        $product = Product::where('id', $id)->first();
        return view('products.edit', ['product' => $product]);
    }

    public function update(Request $request, $id){
        $request->validate([
            'product_name'=>'required',
            'description'=>'required',
            'mrp' => 'required|numeric',
            'price'=> 'required|numeric',
            'image'=>'nullable|mimes:png,jpg,jpeg,gif|max:10000'
        ]);

        $product = Product::where('id', $id)->first();

        if(isset($request->image)){
            $imageName = time()." ". $request->image->extension();
            $request->image->move(public_path('products'), $imageName);
            $product->image = $imageName;
        }

        $product->product_name = $request->product_name;
        $product->description = $request->description;
        $product->mrp = $request->mrp;
        $product->price = $request->price;
        $product->save();
        return back()->withSuccess("Product Details Updated Successfully...");
    }

    // public function destroy($id){
    //     $product = Product::where('id', $id)->first();
    //     $product->delete();
    //     return back()->withSuccess("Product Details Deleted Successfully...");
    // }

    public function destroy($id)
    {
        $product = Product::find($id);

        if ($product) {

            // Delete image from folder
            $imagePath = public_path('products/' . $product->image);

            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }

            // Delete database record
            $product->delete();
        }

        return back()->withSuccess('Product deleted successfully.');
    }
}
