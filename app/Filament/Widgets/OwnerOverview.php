<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use App\Support\LeadStatus;
use Carbon\CarbonImmutable;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class OwnerOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $leadsUrl = route('filament.admin.resources.leads.index');
        $new = Lead::where('status', LeadStatus::NEW)->count();
        $overdue = Lead::where('status', LeadStatus::NEW)->whereNull('first_replied_at')->get()->filter->isOverdue()->count();
        $open = Lead::whereIn('status', [LeadStatus::QUALIFIED, LeadStatus::CONSULTATION_REQUESTED, LeadStatus::CONSULTATION_SCHEDULED, LeadStatus::ESTIMATE_DRAFT])->count();

        $beat = Cache::get('cron:heartbeat');
        $beatAge = $beat ? CarbonImmutable::parse($beat)->diffInMinutes(now()) : null;
        $failed = DB::table('failed_jobs')->count();
        $healthy = $beatAge !== null && $beatAge <= 5 && $failed === 0;

        return [
            Stat::make('New inquiries', $new)->description('Waiting for a first look')->color($new ? 'warning' : 'gray')->url($leadsUrl),
            Stat::make('Overdue replies', $overdue)->description('New for over 2 business days')->color($overdue ? 'danger' : 'success')->url($leadsUrl),
            Stat::make('In the pipeline', $open)->description('Qualified through estimate draft')->url($leadsUrl),
            Stat::make('Background tasks', $healthy ? 'Healthy' : 'Check')
                ->description(match (true) {
                    $beatAge === null => 'Cron has not run yet',
                    $beatAge > 5 => "Cron last ran {$beatAge} min ago",
                    $failed > 0 => "{$failed} email(s) failed to send",
                    default => 'Emails sending normally',
                })
                ->color($healthy ? 'success' : 'danger'),
        ];
    }
}
