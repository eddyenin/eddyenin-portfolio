<?php

namespace App\Console\Commands;

use App\Support\Portfolio;
use Illuminate\Console\Command;

class CheckPortfolio extends Command
{
    protected $signature = 'portfolio:check';

    protected $description = 'List the portfolio details that are still missing';

    public function handle(Portfolio $portfolio): int
    {
        $missing = $portfolio->missing();

        if ($missing === []) {
            $this->info('Nothing is missing.');

            return self::SUCCESS;
        }

        $this->warn('Still missing, so not shown on the site:');

        foreach ($missing as $item) {
            $this->line("  - {$item}");
        }

        $this->line('Edit config/portfolio.php, or content/journal for posts.');

        return self::SUCCESS;
    }
}
