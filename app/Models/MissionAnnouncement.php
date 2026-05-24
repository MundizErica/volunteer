<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class MissionAnnouncement extends Model
{
    protected $fillable = ['opportunity_id','created_by','title','body'];
 
    public function opportunity() { return $this->belongsTo(Opportunity::class); }
    public function author()      { return $this->belongsTo(User::class, 'created_by'); }
}