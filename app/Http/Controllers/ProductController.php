<?php

namespace App\Http\Controllers;

use App\helper\FileUpload;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProductController extends Controller {

    public function __construct(private FileUpload $fileUpload) {}
    public function index(){
        $products = Product::all();
    }

    public function create(Request $request) {
        $request->validate([
            "name" => ["required", "string", "min:3"],
            "description" => ["required", "string"],
            "category_id" => ["required", Rule::exists('categories', "id")],
            "stock" => ["required", "numeric", "min:0"],
            "price" => ["required", "numeric", "min:0"],
            "image" => ["sometimes", "image", "max:5120"], // 5MB Max
        ]);

        $product = new Product();
        $product->fill($request->except('image'));

        if($request->hasFile('image')) {
            $imagePath = $this->fileUpload->uploadImage('image', 'products');
            if(!$imagePath) return back()->withErrors(['server' => "Image upload failed, try again later"]);
            $product->image = $imagePath;
        }

        $product->save();
        return redirect()->route('dashboard.products')->with("success", "Product created successfully");
    }

    public function creatView(){
        return view("product-form");
    }    

    public function show(Product $product) {
        return view("product-detail", compact('product'));
    }

    public function dashboard(Request $request) {
        return view("dashboard", ['products' => Product::all()]);
    }

    public function showAll() {
        $args = [];
        $args["products"] = Product::all();
        $user = Auth::user();
        if($user) $args['user'] = $user;
        return view("products", $args);
    }

    public function update(Request $request, Product $product) {
        $request->validate([
            "name" => ["required", "string", "min:3"],
            "description" => ["required", "string"],
            "category_id" => ["required", Rule::exists('categories', "id")],
            "stock" => ["required", "numeric", "min:0"],
            "price" => ["required", "numeric", "min:0"],
            "image" => ["sometimes", "image", "max:5120"],
        ]);

        $product->fill($request->except('image'));

        if($request->hasFile('image')) {
            if($product->image && file_exists(public_path($product->image))) {
                // Optional: Delete old image if exists
            }
            $imagePath = $this->fileUpload->uploadImage('image', 'products');
            if(!$imagePath) return back()->withErrors(['server' => "Image upload failed"]);
            $product->image = $imagePath;
        }

        $product->save();
        return redirect()->route('dashboard.products')->with("success", "Product updated successfully");
    }


    public function updateView(Product $product){
        return view("product-form", ['product' => $product]);
    }

    public function destroy(Product $product) {
        $product->delete();
        return back()->with("success", "product deleted successfuly");
    }
}
