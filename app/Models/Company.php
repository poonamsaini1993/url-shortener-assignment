<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = ['name'];

    // One company → many users
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // One company → many URLs
    public function urls()
    {
        return $this->hasMany(ShortUrl::class);
    }
}
