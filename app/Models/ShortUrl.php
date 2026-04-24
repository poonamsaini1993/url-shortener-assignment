<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortUrl extends Model
{
    protected $fillable = [
        'original_url',
        'short_code',
        'user_id',
        'company_id'
    ];

    // URL belongs to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // URL belongs to company
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function clicks()
    {
        return $this->hasMany(ShortUrlClick::class);
    }
}
