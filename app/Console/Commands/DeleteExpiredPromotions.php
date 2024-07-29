<?php

namespace App\Console\Commands;

use App\Promotion;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DeleteExpiredPromotions extends Command
{
    // The name and signature of the console command.
    protected $signature = 'promotions:delete-expired';

    // The console command description.
    protected $description = 'Delete expired promotions from the database';

    public function __construct()
    {
        parent::__construct();
    }

    // Execute the console command.
    public function handle()
    {
        $now = Carbon::now();
        $expiredPromotions = Promotion::where('end_date', '<', $now)->delete();

        $this->info('Expired promotions have been deleted successfully.');
    }
}
