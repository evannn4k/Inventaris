<?php

namespace App\Models;

use App\Models\Inbound;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded([])]
class Supplier extends Model
{
    public function inbound(){
        return $this->hasMany(Inbound::class);
    }
}
