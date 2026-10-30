<?php

namespace App\Console\Commands;

use App\Models\QrToken;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CleanupExpiredQrTokens extends Command
{
    protected $signature = 'qr:cleanup {--days=1 : ចំនួនថ្ងៃដែលត្រូវរក្សាទុកមុននឹងលុប}';

    protected $description = 'សម្អាត និងលុប QR Tokens ដែលផុតកំណត់ចេញពី Database';

    public function handle()
    {
        $days = (int) $this->option('days');
        $cutoffDate = Carbon::now('UTC')->subDays($days);

        $this->info("កំពុងលុប QR Tokens ដែលផុតកំណត់មុនកាលបរិច្ឆេទ៖ {$cutoffDate->toDateTimeString()} UTC");

        $deletedRows = QrToken::where('expires_at', '<', $cutoffDate)->delete();

        $this->info("បានសម្អាត QR Tokens ចាស់ៗចំនួន {$deletedRows} قطعة ចេញពី Database។");

        return Command::SUCCESS;
    }
}
