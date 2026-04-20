<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });

        $firstUserId = DB::table('users')->orderBy('id')->value('id');

        if ($firstUserId) {
            DB::table('students')
                ->whereNull('user_id')
                ->update(['user_id' => $firstUserId]);
        }

        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique(['student_id']);
            $table->dropUnique(['email_address']);
            $table->unique(['user_id', 'student_id']);
            $table->unique(['user_id', 'email_address']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'student_id']);
            $table->dropUnique(['user_id', 'email_address']);
            $table->unique('student_id');
            $table->unique('email_address');
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
