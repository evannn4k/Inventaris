<?php

namespace App\Models;

use App\Models\DetailTransaction;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded([])]
class Transaction extends Model
{
    public function detailTransaction()
    {
        return $this->hasMany(DetailTransaction::class);
    }
}
