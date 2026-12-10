<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'role',
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class);
        
    }
        /**
     * Khi xóa tài khoản thì xóa luôn toàn bộ bình luận & đánh giá của tài khoản đó.
     * (Xóa từng bản ghi để điểm sao trung bình của sản phẩm được tính lại.)
     */
    protected static function booted()
    {
        static::deleting(function ($user) {
            foreach ($user->reviews()->get() as $review) {
                $review->delete();
            }
        });
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function isAdmin(): bool
    {
        return (int) $this->role === 1 || $this->role === 'admin';
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
