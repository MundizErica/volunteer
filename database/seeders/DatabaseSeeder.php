<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Donation;
use App\Models\HoursLog;
use App\Models\Opportunity;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Database: vms_volunteerhub
     * Run: php artisan migrate --seed
     */
    public function run(): void
    {
        // ── Admin accounts ────────────────────────────────────────
        $admin = User::create([
            'first_name'   => 'Jane',
            'last_name'    => 'Cruz',
            'email'        => 'jane@volunteerhub.org',
            'password'     => Hash::make('admin123'),
            'organization' => 'QC Community Foundation',
            'role'         => 'admin',
            'status'       => 'Active',
        ]);

        User::create([
            'first_name'   => 'Carlos',
            'last_name'    => 'Mendoza',
            'email'        => 'carlos@volunteerhub.org',
            'password'     => Hash::make('admin123'),
            'organization' => 'Payatas Outreach Program',
            'role'         => 'admin',
            'status'       => 'Active',
        ]);

        // ── Volunteers ────────────────────────────────────────────
        $ana = User::create([
            'first_name'   => 'Ana',
            'last_name'    => 'Reyes',
            'email'        => 'ana@email.com',
            'password'     => Hash::make('ana123'),
            'phone'        => '+63 917 111 2233',
            'skill'        => 'Medical',
            'availability' => 'Weekends',
            'hours'        => 42,
            'role'         => 'volunteer',
            'status'       => 'Active',
            'notes'        => 'Nurse at Philippine General Hospital',
        ]);

        $marco = User::create([
            'first_name'   => 'Marco',
            'last_name'    => 'Dela Cruz',
            'email'        => 'marco@email.com',
            'password'     => Hash::make('marco123'),
            'phone'        => '+63 918 222 3344',
            'skill'        => 'Logistics',
            'availability' => 'Both',
            'hours'        => 28,
            'role'         => 'volunteer',
            'status'       => 'Active',
            'notes'        => 'Has own vehicle — available for deliveries',
        ]);

        $liza = User::create([
            'first_name'   => 'Liza',
            'last_name'    => 'Santos',
            'email'        => 'liza@email.com',
            'password'     => Hash::make('liza123'),
            'phone'        => '+63 916 333 4455',
            'skill'        => 'Teaching',
            'availability' => 'Weekdays',
            'hours'        => 15,
            'role'         => 'volunteer',
            'status'       => 'Active',
            'notes'        => 'Licensed teacher, specializes in Grade 1–3',
        ]);

        $ryan = User::create([
            'first_name'   => 'Ryan',
            'last_name'    => 'Bautista',
            'email'        => 'ryan@email.com',
            'password'     => Hash::make('ryan123'),
            'phone'        => '+63 919 444 5566',
            'skill'        => 'IT',
            'availability' => 'Flexible',
            'hours'        => 8,
            'role'         => 'volunteer',
            'status'       => 'Pending',
            'notes'        => 'Web developer, can help with digital literacy',
        ]);

        $grace = User::create([
            'first_name'   => 'Grace',
            'last_name'    => 'Flores',
            'email'        => 'grace@email.com',
            'password'     => Hash::make('grace123'),
            'phone'        => '+63 920 555 6677',
            'skill'        => 'Communications',
            'availability' => 'Weekends',
            'hours'        => 33,
            'role'         => 'volunteer',
            'status'       => 'Active',
        ]);

        $ben = User::create([
            'first_name'   => 'Benjamin',
            'last_name'    => 'Tan',
            'email'        => 'ben@email.com',
            'password'     => Hash::make('ben123'),
            'phone'        => '+63 921 666 7788',
            'skill'        => 'Cooking',
            'availability' => 'Both',
            'hours'        => 20,
            'role'         => 'volunteer',
            'status'       => 'Active',
            'notes'        => 'Former restaurant cook, loves feeding communities',
        ]);

        // ── Applicants ────────────────────────────────────────────
        $noel = User::create([
            'first_name'   => 'Noel',
            'last_name'    => 'Garcia',
            'email'        => 'noel@email.com',
            'password'     => Hash::make('noel123'),
            'phone'        => '+63 915 777 8899',
            'skill'        => 'Administration',
            'availability' => 'Both',
            'role'         => 'applicant',
            'status'       => 'Pending',
            'notes'        => 'Office manager, experienced in event coordination',
        ]);

        User::create([
            'first_name'   => 'Maria',
            'last_name'    => 'Lopez',
            'email'        => 'maria@email.com',
            'password'     => Hash::make('maria123'),
            'phone'        => '+63 912 888 9900',
            'skill'        => 'Medical',
            'availability' => 'Weekends',
            'role'         => 'applicant',
            'status'       => 'Pending',
            'notes'        => 'Medical student, 4th year',
        ]);

        // ── Shifts ────────────────────────────────────────────────
        $s1 = Shift::create([
            'name'        => 'Community food drive',
            'date'        => '2026-05-10',
            'time'        => '8:00 AM – 12:00 PM',
            'location'    => 'Barangay Hall, Quezon City',
            'slots'       => 10,
            'skill'       => 'Logistics',
            'description' => 'Sort and distribute food packs to 200 families.',
            'group'       => 'Team Alpha',
        ]);

        $s2 = Shift::create([
            'name'        => 'Free medical mission',
            'date'        => '2026-05-17',
            'time'        => '9:00 AM – 4:00 PM',
            'location'    => 'Payatas Health Center',
            'slots'       => 8,
            'skill'       => 'Medical',
            'description' => 'Basic check-up, blood pressure monitoring, and medicine distribution.',
            'group'       => 'Medical Corps',
        ]);

        $s3 = Shift::create([
            'name'        => 'Literacy tutoring session',
            'date'        => '2026-05-22',
            'time'        => '1:00 PM – 5:00 PM',
            'location'    => 'Batasan Elementary School',
            'slots'       => 6,
            'skill'       => 'Teaching',
            'description' => 'Reading and math tutoring for Grades 1–3 students.',
            'group'       => 'Team Beta',
        ]);

        $s4 = Shift::create([
            'name'        => 'Digital literacy workshop',
            'date'        => '2026-05-29',
            'time'        => '10:00 AM – 2:00 PM',
            'location'    => 'Novaliches Community Center',
            'slots'       => 4,
            'skill'       => 'IT',
            'description' => 'Basic computer skills and internet safety for seniors.',
        ]);

        $s5 = Shift::create([
            'name'        => 'Community kitchen',
            'date'        => '2026-06-07',
            'time'        => '6:00 AM – 10:00 AM',
            'location'    => 'QC Community Center',
            'slots'       => 8,
            'skill'       => 'Cooking',
            'description' => 'Prepare and serve hot meals for 150 beneficiaries.',
        ]);

        // Assign volunteers to shifts
        $s1->volunteers()->attach($marco->id);
        $s1->volunteers()->attach($ben->id);
        $s2->volunteers()->attach($ana->id);
        $s3->volunteers()->attach($liza->id);
        $s5->volunteers()->attach($ben->id);

        // Preferred shifts for applicants
        $noel->preferredShifts()->sync([$s1->id, $s5->id]);

        // ── Opportunities ─────────────────────────────────────────
        $o1 = Opportunity::create([
            'title'        => 'Community kitchen volunteers',
            'description'  => 'Help prepare and serve hot meals every Saturday morning. No experience needed — just a willing heart!',
            'location'     => 'QC Community Center',
            'date'         => 'Every Saturday · 6:00–10:00 AM',
            'skill'        => 'Cooking',
            'slots_needed' => 8,
            'status'       => 'Active',
        ]);

        $o2 = Opportunity::create([
            'title'        => 'After-school tutors needed',
            'description'  => 'Reading and math tutoring for Grades 1–3 students on weekday afternoons. Make a lasting impact on young learners.',
            'location'     => 'Batasan Elementary School',
            'date'         => 'Weekdays · 3:00–5:00 PM',
            'skill'        => 'Teaching',
            'slots_needed' => 5,
            'status'       => 'Active',
        ]);

        Opportunity::create([
            'title'        => 'Medical mission assistants',
            'description'  => 'Assist licensed medical professionals during our monthly free check-up events in Payatas.',
            'location'     => 'Payatas Health Center',
            'date'         => 'Last Saturday of every month',
            'skill'        => 'Medical',
            'slots_needed' => 6,
            'status'       => 'Active',
        ]);

        // Apply volunteers to opportunities
        $o2->applicants()->attach($liza->id);
        $o1->applicants()->attach($ben->id);

        // ── Announcements ─────────────────────────────────────────
        $ann1 = Announcement::create([
            'title'   => '🙏 Thank you for the April food drive!',
            'body'    => '45 volunteers showed up last Saturday and helped feed over 200 families. Your dedication makes all the difference. See you at the next one!',
            'type'    => 'thanks',
            'target'  => 'all',
            'sent_by' => $admin->id,
        ]);

        $ann2 = Announcement::create([
            'title'   => '📅 New medical mission on May 17',
            'body'    => 'We are holding a free medical mission at Payatas Health Center on May 17. Slots are limited — sign up in the Shifts tab now!',
            'type'    => 'event',
            'target'  => 'all',
            'sent_by' => $admin->id,
        ]);

        Announcement::create([
            'title'   => 'ℹ️ New shift: Digital literacy workshop',
            'body'    => 'We are adding a digital literacy workshop for seniors on May 29. IT volunteers especially welcome. Check the Shifts tab for details.',
            'type'    => 'info',
            'target'  => 'all',
            'sent_by' => $admin->id,
        ]);

        // Mark some announcements as read
        $ana->readAnnouncements()->sync([$ann1->id, $ann2->id]);
        $marco->readAnnouncements()->sync([$ann1->id]);

        // ── Hours log ─────────────────────────────────────────────
        HoursLog::create(['volunteer_id'=>$ana->id,   'activity'=>'Free medical mission – April','hours'=>8,  'logged_date'=>'2026-04-19','logged_by'=>'admin']);
        HoursLog::create(['volunteer_id'=>$ana->id,   'activity'=>'Medical mission – March',     'hours'=>8,  'logged_date'=>'2026-03-29','logged_by'=>'admin']);
        HoursLog::create(['volunteer_id'=>$marco->id, 'activity'=>'Community food drive',        'hours'=>4,  'logged_date'=>'2026-04-12','logged_by'=>'admin']);
        HoursLog::create(['volunteer_id'=>$marco->id, 'activity'=>'Relief goods sorting',        'hours'=>6,  'logged_date'=>'2026-03-22','logged_by'=>'admin']);
        HoursLog::create(['volunteer_id'=>$liza->id,  'activity'=>'Literacy tutoring – April',   'hours'=>4,  'logged_date'=>'2026-04-08','logged_by'=>'admin']);
        HoursLog::create(['volunteer_id'=>$liza->id,  'activity'=>'Reading session',              'hours'=>3,  'logged_date'=>'2026-03-11','logged_by'=>'self']);
        HoursLog::create(['volunteer_id'=>$grace->id, 'activity'=>'Social media outreach',       'hours'=>5,  'logged_date'=>'2026-04-05','logged_by'=>'self']);
        HoursLog::create(['volunteer_id'=>$grace->id, 'activity'=>'Newsletter writing',           'hours'=>3,  'logged_date'=>'2026-03-28','logged_by'=>'self']);
        HoursLog::create(['volunteer_id'=>$ben->id,   'activity'=>'Community kitchen – April',   'hours'=>4,  'logged_date'=>'2026-04-19','logged_by'=>'admin']);
        HoursLog::create(['volunteer_id'=>$ryan->id,  'activity'=>'Website update',               'hours'=>2,  'logged_date'=>'2026-04-10','logged_by'=>'self']);

        // ── Donations ─────────────────────────────────────────────
        Donation::create(['donor_name'=>'Maria Santos',    'amount'=>500,  'message'=>'Keep up the great work!',         'source'=>'public']);
        Donation::create(['donor_name'=>'Anonymous',       'amount'=>250,  'message'=>'',                                 'source'=>'public']);
        Donation::create(['donor_name'=>'Jun Reyes',       'amount'=>1000, 'message'=>'For the medical mission ❤️',       'source'=>'public']);
        Donation::create(['donor_name'=>'Ana Reyes',       'amount'=>500,  'message'=>'Happy to give back!',              'source'=>'volunteer', 'user_id'=>$ana->id]);
        Donation::create(['donor_name'=>'Marco Dela Cruz', 'amount'=>250,  'message'=>'Small amount, big heart.',         'source'=>'volunteer', 'user_id'=>$marco->id]);
        Donation::create(['donor_name'=>'Anonymous',       'amount'=>2500, 'message'=>'God bless your mission.',          'source'=>'public']);
        Donation::create(['donor_name'=>'Grace Flores',    'amount'=>100,  'message'=>'',                                 'source'=>'volunteer', 'user_id'=>$grace->id]);
    }
}
