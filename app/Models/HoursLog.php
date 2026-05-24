<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HoursLog extends Model
{
    protected $table    = 'hours_log';
    protected $fillable = ['volunteer_id','activity','hours','logged_date','logged_by'];
    protected $casts    = ['logged_date' => 'date', 'hours' => 'decimal:1'];

    public function volunteer()
    {
        return $this->belongsTo(User::class, 'volunteer_id');
    }
}
