<?php

use App\Domain\Learning\Models\TeacherCourse;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('courses:prune-trash', function () {
    $count = TeacherCourse::purgeExpiredForTeacher(null, null);
    $this->info("Pruned {$count} expired trashed courses.");
})->purpose('Hapus permanen pembelajaran di Tempat Sampah yang melewati masa retensi');

Schedule::command('courses:prune-trash')->daily();
