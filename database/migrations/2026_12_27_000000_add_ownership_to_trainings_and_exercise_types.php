<?php

use App\Models\ExerciseType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
        });

        // A null user_id marks an exercise from the shared catalogue.
        Schema::table('exercise_types', function (Blueprint $table) {
            $table->dropUnique(['name']);
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->unique(['user_id', 'name']);
        });

        foreach (ExerciseType::CATALOGUE as $names) {
            foreach ($names as $name) {
                if (DB::table('exercise_types')->whereNull('user_id')->where('name', $name)->doesntExist()) {
                    DB::table('exercise_types')->insert(['name' => $name, 'created_at' => now(), 'updated_at' => now()]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('exercise_types', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'name']);
            $table->dropConstrainedForeignId('user_id');
            $table->unique('name');
        });

        Schema::table('trainings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
