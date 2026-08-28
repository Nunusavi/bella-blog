<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->date('dob')->nullable()->after('message');
            $table->string('gender', 20)->nullable()->after('dob');
            $table->string('nationality', 10)->nullable()->after('gender');
            $table->string('previous_education')->nullable()->after('nationality');
            $table->string('institution')->nullable()->after('previous_education');
            $table->string('graduation_year', 10)->nullable()->after('institution');
            $table->string('major')->nullable()->after('graduation_year');
            $table->string('schedule', 50)->nullable()->after('major');
            $table->string('fyda_id')->nullable()->after('schedule');
            $table->string('id_front_path')->nullable()->after('photo_path');
            $table->string('id_back_path')->nullable()->after('id_front_path');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn([
                'dob', 'gender', 'nationality', 'previous_education',
                'institution', 'graduation_year', 'major', 'schedule',
                'fyda_id', 'id_front_path', 'id_back_path',
            ]);
        });
    }
};
