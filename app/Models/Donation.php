<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = ['donor_name','amount','message','source','user_id'];
    protected $casts    = ['amount' => 'decimal:2'];

    public function donor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
