<?php

namespace Database\Seeders;

/** Adds only the December 2026 portfolio projects to a site that is already running. Safe to re-run. */
class MorePortfolioSeeder extends ContentSeeder
{
    public function run(): void
    {
        $this->addProjects(self::moreProjects(), 6);
    }
}
