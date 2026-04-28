<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('lesson_progress')) {
            Schema::create('lesson_progress', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('lesson_id')->constrained('lessons')->cascadeOnDelete();
                $table->boolean('completed')->default(false);
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
                $table->unique(['student_id', 'lesson_id']);
            });

            return;
        }

        Schema::table('lesson_progress', function (Blueprint $table) {
            if (!Schema::hasColumn('lesson_progress', 'student_id')) {
                $table->foreignId('student_id')->nullable()->after('id')->constrained('users')->cascadeOnDelete();
            }

            if (!Schema::hasColumn('lesson_progress', 'lesson_id')) {
                $table->foreignId('lesson_id')->nullable()->after('student_id')->constrained('lessons')->cascadeOnDelete();
            }

            if (!Schema::hasColumn('lesson_progress', 'completed')) {
                $table->boolean('completed')->default(false)->after('lesson_id');
            }

            if (!Schema::hasColumn('lesson_progress', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('completed');
            }
        });

        try {
            Schema::table('lesson_progress', function (Blueprint $table) {
                $table->unique(['student_id', 'lesson_id']);
            });
        } catch (\Throwable $e) {
            // Ignore if the unique index already exists.
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('lesson_progress')) {
            return;
        }

        Schema::table('lesson_progress', function (Blueprint $table) {
            if (Schema::hasColumn('lesson_progress', 'student_id') && Schema::hasColumn('lesson_progress', 'lesson_id')) {
                try {
                    $table->dropUnique('lesson_progress_student_id_lesson_id_unique');
                } catch (\Throwable $e) {
                    // Ignore rollback issues when index does not exist.
                }
            }
        });
    }
};
