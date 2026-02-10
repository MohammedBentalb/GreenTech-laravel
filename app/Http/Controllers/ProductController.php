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
            "description" => ["required", "text"],
            "category_id" => ["required", Rule::exists('categories', "id")],
            "stock" => ["required", "numeric"],
            "price" => ["required", "numeric"],
            "image" => ["sometimes", "image"],
        ],
        [
            "name.required" => "name is required",
            "name.string" => "invalid name value",
            "description.required" => "description is required",
            "stock.required" => "stock is required",
            "stock.numeric" => "wrong stock format",
            "image.image" => "wrong image format",
        ]);

        if($request->hasFile('image')) {
            $product = (new Product())->fill($request->all());
            $imagePath = $this->fileUpload->uploadImage('image', 'products');
            if(!$imagePath) return back()->withErrors(['server' => "something wentwrong, try again later"]);
            $product->image = $imagePath;
        }

        $product->save();
        return redirect()->route('dashboard.products')->with("success", "product created successfuly");

    }

    public function show(Product $product) {
        // return view("details")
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
            "description" => ["required", "text"],
            "category_id" => ["required", Rule::exists('categories', "id")],
            "stock" => ["required", "numeric"],
            "price" => ["required", "numeric"],
            "image" => ["sometimes", "image"],
        ],
        [
            "name.required" => "name is required",
            "name.string" => "invalid name value",
            "description.required" => "description is required",
            "stock.required" => "stock is required",
            "stock.numeric" => "wrong stock format",
            "image.image" => "wrong image format",
        ]);

        if($request->hasFile('image')) {
            $product->fill($request->all());
            $imagePath = $this->fileUpload->uploadImage('image', 'products');
            if(!$imagePath) return back()->withErrors(['server' => "something wentwrong, try again later"]);
            $product->image = $imagePath;
        }

        $product->save();
        return redirect()->route('dashboard.products')->with("success", "product created successfuly");
    }

    public function destroy(Product $product) {
        $product->delete();
        return back()->with("success", "product deleted successfuly");
    }
}
