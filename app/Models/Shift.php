<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $fillable = ['name','date','time','location','slots','skill','description','group'];
    protected $casts    = ['date' => 'date'];

    public function volunteers()
    {
        return $this->belongsToMany(User::class, 'shift_volunteer', 'shift_id', 'volunteer_id');
    }
}
