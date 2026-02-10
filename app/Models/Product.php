<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = ['name', "price", "category_id", "description", "stock"];

    protected $guarded = ['image'];

    protected $casts = [
        "name" => "string",
        "price" => "integer",
        "category_id" => "integer",
        "description" => "string",
        "stock" => "integer"
    ];

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function favititedByUsers(){
        return $this->belongsToMany(User::class, 'favorites')->using(Favorite::class)->withTimestamps();
    }




}
