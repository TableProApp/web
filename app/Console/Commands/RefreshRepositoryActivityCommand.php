<?php

namespace App\Console\Commands;

use App\Services\GitHub\RepositoryActivity;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('activity:refresh')]
#[Description('Fetch the recent stable releases and the contributor count from GitHub for the roadmap')]
class RefreshRepositoryActivityCommand extends Command
{
    public function handle(RepositoryActivity $activity): int
    {
        $found = $activity->refresh();

        if ($found === null) {
            $this->error('GitHub did not answer. Serving the last stored activity.');

            return self::FAILURE;
        }

        $contributors = $found['contributors'] ?? 'unknown';
        $this->info('Stable releases in the last ' . RepositoryActivity::WINDOW_DAYS . " days: {$found['stableReleases']}. Contributors: {$contributors}.");

        return self::SUCCESS;
    }
}
