<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('profession')->nullable()->after('skill');
        });

        Schema::table('opportunities', function (Blueprint $table) {
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->after('status');
        });

        Schema::table('opportunity_applications', function (Blueprint $table) {
            $table->string('status')->default('Pending')->after('volunteer_id');
            $table->text('message')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('opportunity_applications', function (Blueprint $table) {
            $table->dropColumn(['status','message']);
        });
        Schema::table('opportunities', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropColumn('created_by');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('profession');
        });
    }
};
