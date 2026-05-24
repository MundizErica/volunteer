<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
 
class User extends Authenticatable
{
    use HasFactory, Notifiable;
 
    protected $fillable = [
        'first_name','last_name','email','password','phone',
        'role','organization','skill','profession','availability','notes','status','hours',
    ];
 
    protected $hidden = ['password','remember_token'];
 
    protected $casts = ['password' => 'hashed', 'hours' => 'decimal:1'];
 
    public function assignedShifts()
    {
        return $this->belongsToMany(Shift::class, 'shift_volunteer', 'volunteer_id', 'shift_id');
    }
 
    public function preferredShifts()
    {
        return $this->belongsToMany(Shift::class, 'shift_preferences', 'volunteer_id', 'shift_id');
    }
 
    public function hoursLog()
    {
        return $this->hasMany(HoursLog::class, 'volunteer_id');
    }
 
    public function opportunityApplications()
    {
        return $this->belongsToMany(Opportunity::class, 'opportunity_applications', 'volunteer_id', 'opportunity_id');
    }
 
    public function readAnnouncements()
    {
        return $this->belongsToMany(Announcement::class, 'announcement_reads', 'user_id', 'announcement_id');
    }
 
    public function sentMessages()
    {
        return $this->hasMany(\App\Models\Message::class, 'sender_id');
    }
 
    public function receivedMessages()
    {
        return $this->hasMany(\App\Models\Message::class, 'receiver_id');
    }
 
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
 
    public function getInitialsAttribute(): string
    {
        return strtoupper(substr($this->first_name, 0, 1) . substr($this->last_name, 0, 1));
    }
}