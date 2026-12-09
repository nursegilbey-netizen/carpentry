<?php

namespace App\Filament\Resources\Leads\Pages;

use App\Filament\Resources\Leads\LeadResource;
use App\Models\Lead;
use App\Support\LeadStatus;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListLeads extends ListRecords
{
    protected static string $resource = LeadResource::class;

    public function getTabs(): array
    {
        $open = [LeadStatus::NEW, LeadStatus::NEEDS_INFORMATION, LeadStatus::QUALIFIED, LeadStatus::CONSULTATION_REQUESTED, LeadStatus::CONSULTATION_SCHEDULED, LeadStatus::ESTIMATE_DRAFT];

        return [
            'open' => Tab::make('Open')->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', $open))
                ->badge(Lead::whereIn('status', $open)->count()),
            'new' => Tab::make('New')->modifyQueryUsing(fn (Builder $query) => $query->where('status', LeadStatus::NEW))
                ->badge(Lead::where('status', LeadStatus::NEW)->count())->badgeColor('warning'),
            'on_hold' => Tab::make('On hold')->modifyQueryUsing(fn (Builder $query) => $query->where('status', LeadStatus::ON_HOLD)),
            'closed' => Tab::make('Closed')->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', [LeadStatus::DECLINED, LeadStatus::CANCELLED, LeadStatus::CONVERTED])),
            'all' => Tab::make('All'),
        ];
    }
}
