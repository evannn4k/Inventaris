<?php

namespace App\Models;

use App\Models\Category;
use App\Models\Inbound;
use App\Models\Outbound;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded([])]
class Product extends Model
{
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function inbound()
    {
        return $this->hasMany(Inbound::class);
    }

    public function outbound()
    {
        return $this->hasMany(Outbound::class);
    }
}
