<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller {

    public function ToggleFavorite(Product $product){
        $user = Auth::user();
        $user->favoriteProducts()->toggle($product->id);   
        return back()->with('success', "favorite has been toggeled successfuly");
    }
    
    public function listFavorites(){
        $user = Auth::user();
        $products = $user->favoriteProducts;
        return view('favorites', ['products' => $products ]);
    }
}
