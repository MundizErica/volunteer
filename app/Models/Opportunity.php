<?php
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class Opportunity extends Model
{
    protected $fillable = ['title','description','location','date','skill','slots_needed','status','created_by'];
 
    public function applicants()
    {
        return $this->belongsToMany(User::class, 'opportunity_applications', 'opportunity_id', 'volunteer_id')
                    ->withPivot('status','message');
    }
 
    public function approvedMembers()
    {
        return $this->belongsToMany(User::class, 'opportunity_applications', 'opportunity_id', 'volunteer_id')
                    ->wherePivot('status', 'Approved');
    }
 
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
 
    public function missionAnnouncements()
    {
        return $this->hasMany(MissionAnnouncement::class);
    }
}