<?php

use Illuminate\Support\Facades\Schedule;

// ១. ដំណើរការ Mark Auto-Absent រៀងរាល់ថ្ងៃចន្ទ ដល់ សុក្រ វេលាម៉ោង 19:00 (ពេលយប់ ក្រោយចប់ការងារ)
Schedule::command('attendance:mark-absent')
    ->weekdays()
    ->at('19:00')
    ->timezone('Asia/Phnom_Penh')
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/scheduler-absent.log'));

// ២. ដំណើរការសម្អាត QR Tokens ដែលចាស់ជាង ១ ថ្ងៃ រៀងរាល់ពាក់កណ្តាលអធ្រាត្រ (00:00)
Schedule::command('qr:cleanup --days=1')
    ->dailyAt('00:00')
    ->timezone('Asia/Phnom_Penh')
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/scheduler-qr-cleanup.log'));
