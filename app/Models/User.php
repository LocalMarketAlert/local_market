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

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'type',
        'is_active',
        'phone',
        'company',
        'address',
        'bio',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function products()
    {
        // Now that commodities are shared, a user's "products" are those they have set prices for
        return $this->hasManyThrough(
            Commodity::class,
            Price::class,
            'user_id',      // Foreign key on Price table
            'commodity_id', // Foreign key on Commodity table
            'id',           // Local key on User table
            'commodity_id'  // Local key on Price table
        )->distinct();
    }

    public function prices()
    {
        return $this->hasMany(Price::class, 'user_id', 'id');
    }
}
