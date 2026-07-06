<?php

namespace App\Console\Commands;
use App\Models\Order;
use App\Models\Table;

use Illuminate\Console\Command;

class DailyReset extends Command
{
    protected $signature = 'orders:daily-reset';
    protected $description = 'Reset orders at midnight';

    public function handle()
    {
        Table::query()->update(['status' => 'available']);
        $this->info('Daily reset completed successfully!');
    }
}
