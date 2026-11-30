<?php

use App\Console\Commands\GenerateSitemapCommand;
use App\Console\Commands\RefreshLinuxReleaseCommand;
use App\Console\Commands\RefreshMacReleaseCommand;
use App\Console\Commands\RefreshRepositoryActivityCommand;
use App\Console\Commands\RefreshStarCountCommand;
use Illuminate\Support\Facades\Schedule;

/*
 * The sitemap is regenerated on the host because it carries a lastmod date.
 *
 * The Mac and Linux releases behind the download page, the star count in the
 * header and the roadmap's activity are fetched here and nowhere else: a page
 * only reads what the last run stored, so no reader waits on GitHub
 * (App\Services\Releases\MacReleaseService, App\Services\GitHub\StarCount,
 * App\Services\GitHub\RepositoryActivity). That is nine calls an hour, plus
 * at most six every six hours for the activity, against GitHub's
 * unauthenticated limit of 60, on a host shared with other sites.
 *
 * All of them need the server's cron to run `php artisan schedule:run` every minute
 * (docs/deployment.md, "The scheduler").
 *
 * OG cards are deliberately NOT scheduled here: they are committed to
 * public/og, so a scheduled run would rewrite tracked files and leave the
 * deploy checkout dirty. They are regenerated in CI instead — see
 * .github/workflows/og.yml.
 */
Schedule::command(GenerateSitemapCommand::class)->daily();

Schedule::command(RefreshMacReleaseCommand::class)->everyFifteenMinutes();

Schedule::command(RefreshLinuxReleaseCommand::class)->everyFifteenMinutes();

Schedule::command(RefreshStarCountCommand::class)->hourly();

Schedule::command(RefreshRepositoryActivityCommand::class)->everySixHours();
