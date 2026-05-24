<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = ['title','body','type','target','sent_by'];

    public function readBy()
    {
        return $this->belongsToMany(User::class, 'announcement_reads', 'announcement_id', 'user_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }
}
