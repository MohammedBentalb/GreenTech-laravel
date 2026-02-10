<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $guarded = ["role"];

  
    protected function casts(): array {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function favoriteProducts(){
        return $this->belongsToMany(Product::class, 'favorites')->using(Favorite::class)->withTimestamps();
    }

    public function hasFavoritedProduct($id){
        return $this->favoriteProducts()->where('product_id', $id)->exists();
    }

    public function roles(){
        return $this->belongsToMany(Role::class, "user_roles")->using(UserRole::class)->withTimestamps();
    }

    public function hasPermission(string $permission){
        return $this->roles()->whereHas('permissions', function($query) use($permission){
            $query->where('name', $permission);
        })->exists();
    }
}