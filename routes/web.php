<?php
 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MessageController;
 
// ── Public ────────────────────────────────────────────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::post('/donate', [DonationController::class, 'store'])->name('donate.store');
 
// ── Auth ──────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login'])->name('login.post');
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
 
// ── Admin ─────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',   [AdminController::class, 'dashboard'])->name('dashboard');
 
    Route::get('/volunteers',                          [AdminController::class, 'volunteers'])->name('volunteers');
    Route::post('/volunteers',                         [AdminController::class, 'storeVolunteer'])->name('volunteers.store');
    Route::patch('/volunteers/{volunteer}/status',     [AdminController::class, 'updateVolunteerStatus'])->name('volunteers.status');
    Route::delete('/volunteers/{volunteer}',           [AdminController::class, 'destroyVolunteer'])->name('volunteers.destroy');
 
    Route::get('/applications',                            [AdminController::class, 'applications'])->name('applications');
    Route::patch('/applications/{application}/approve',    [AdminController::class, 'approveApplication'])->name('applications.approve');
    Route::patch('/applications/{application}/reject',     [AdminController::class, 'rejectApplication'])->name('applications.reject');
 
    Route::get('/mobilize',                    [AdminController::class, 'mobilize'])->name('mobilize');
    Route::post('/shifts',                     [AdminController::class, 'storeShift'])->name('shifts.store');
    Route::patch('/shifts/{shift}/assign',     [AdminController::class, 'assignShift'])->name('shifts.assign');
 
    Route::get('/recruit',                              [AdminController::class, 'recruit'])->name('recruit');
    Route::post('/opportunities',                       [AdminController::class, 'storeOpportunity'])->name('opportunities.store');
    Route::patch('/opportunities/{opportunity}/toggle', [AdminController::class, 'toggleOpportunity'])->name('opportunities.toggle');
    Route::delete('/opportunities/{opportunity}',       [AdminController::class, 'destroyOpportunity'])->name('opportunities.destroy');
 
    Route::get('/track',          [AdminController::class, 'track'])->name('track');
    Route::post('/hours',         [AdminController::class, 'logHours'])->name('hours.store');
    Route::get('/hours/export',   [AdminController::class, 'exportCSV'])->name('hours.export');
 
    Route::get('/engage',                           [AdminController::class, 'engage'])->name('engage');
    Route::post('/announcements',                   [AdminController::class, 'storeAnnouncement'])->name('announcements.store');
    Route::delete('/announcements/{announcement}',  [AdminController::class, 'destroyAnnouncement'])->name('announcements.destroy');
 
    Route::get('/reports',          [AdminController::class, 'reports'])->name('reports');
 
    Route::get('/donations',        [AdminController::class, 'donations'])->name('donations');
    Route::get('/donations/export', [DonationController::class, 'export'])->name('donations.export');
 
    Route::get('/admins',            [AdminController::class, 'admins'])->name('admins');
    Route::post('/admins',           [AdminController::class, 'storeAdmin'])->name('admins.store');
    Route::delete('/admins/{admin}', [AdminController::class, 'destroyAdmin'])->name('admins.destroy');
});
 
// ── Volunteer ─────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:volunteer,applicant'])->prefix('volunteer')->name('volunteer.')->group(function () {
    Route::get('/home',                                 [VolunteerController::class, 'home'])->name('home');
    Route::get('/opportunities',                        [VolunteerController::class, 'opportunities'])->name('opportunities');
    Route::post('/opportunities/{opportunity}/apply',   [VolunteerController::class, 'applyOpportunity'])->name('opportunities.apply');
    Route::get('/shifts',                               [VolunteerController::class, 'shifts'])->name('shifts');
    Route::post('/shifts/preferences',                  [VolunteerController::class, 'savePreferences'])->name('shifts.preferences');
    Route::get('/hours',                                [VolunteerController::class, 'hours'])->name('hours');
    Route::post('/hours',                               [VolunteerController::class, 'selfSubmitHours'])->name('hours.store');
    Route::get('/inbox',                                [MessageController::class, 'inbox'])->name('inbox');
    Route::get('/inbox/thread/{user}',                  [MessageController::class, 'thread'])->name('thread');
    Route::post('/inbox/send',                          [MessageController::class, 'send'])->name('message.send');
 
    // Mission announcements
    Route::post('/my-missions/{opportunity}/announce',          [MessageController::class, 'storeMissionAnnouncement'])->name('my-missions.announce');
    Route::delete('/mission-announcements/{announcement}',      [MessageController::class, 'destroyMissionAnnouncement'])->name('mission-announcements.destroy');
    Route::get('/profile',                              [VolunteerController::class, 'profile'])->name('profile');
    Route::get('/profile/edit',                         [VolunteerController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile/update',                      [VolunteerController::class, 'updateProfile'])->name('profile.update');
    Route::post('/donate',                              [DonationController::class, 'storeFromPortal'])->name('donate');
 
    // My Missions
    Route::get('/my-missions',                                          [VolunteerController::class, 'myMissions'])->name('my-missions');
    Route::get('/my-missions/create',                                   [VolunteerController::class, 'createMission'])->name('my-missions.create');
    Route::post('/my-missions',                                         [VolunteerController::class, 'storeMission'])->name('my-missions.store');
    Route::get('/my-missions/{opportunity}/applicants',                 [VolunteerController::class, 'missionApplicants'])->name('my-missions.applicants');
    Route::post('/my-missions/{opportunity}/applicants/{applicantId}',  [VolunteerController::class, 'reviewApplicant'])->name('my-missions.review');
    Route::patch('/my-missions/{opportunity}/toggle',                   [VolunteerController::class, 'toggleMission'])->name('my-missions.toggle');
    Route::delete('/my-missions/{opportunity}',                         [VolunteerController::class, 'destroyMission'])->name('my-missions.destroy');
});
 