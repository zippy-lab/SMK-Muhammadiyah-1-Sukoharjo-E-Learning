<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('parent_student')) {
            Schema::create('parent_student', function (Blueprint $table) {
                $table->id();
                $table->foreignId('parent_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
                $table->string('relationship', 50)->nullable(); // Ayah / Ibu / Wali
                $table->timestamps();

                $table->unique(['parent_id', 'student_id'], 'uq_parent_student_pair');
            });

            // Sinkronisasi awal dari parent_student_links jika sudah ada data
            if (Schema::hasTable('parent_student_links')) {
                $links = DB::table('parent_student_links')
                    ->whereNull('revoked_at')
                    ->get();
                $now = now();
                foreach ($links as $lnk) {
                    if ($lnk->parent_user_id && $lnk->student_user_id) {
                        DB::table('parent_student')->updateOrInsert(
                            [
                                'parent_id' => $lnk->parent_user_id,
                                'student_id' => $lnk->student_user_id,
                            ],
                            [
                                'relationship' => $lnk->relationship_label ?: 'Wali',
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]
                        );
                    }
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('parent_student');
    }
};
