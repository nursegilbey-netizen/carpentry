<?php

namespace App\Filament\Resources\Leads\Tables;

use App\Models\Lead;
use App\Support\LeadStatus;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class LeadsTable
{
    public static function statusColor(string $s): string
    {
        return match ($s) {
            LeadStatus::NEW => 'warning', LeadStatus::QUALIFIED, LeadStatus::CONSULTATION_SCHEDULED, LeadStatus::ESTIMATE_DRAFT => 'success',
            LeadStatus::DECLINED, LeadStatus::CANCELLED => 'gray', LeadStatus::CONVERTED => 'primary', default => 'info',
        };
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (\Illuminate\Database\Eloquent\Builder $query) => $query->with(['contact', 'service']))
            ->recordUrl(fn (Lead $r) => route('filament.admin.resources.leads.view', $r))
            ->columns([
                TextColumn::make('reference_no')->label('Ref')->searchable()->fontFamily('mono'),
                TextColumn::make('contact.name')->label('Name')->searchable()
                    ->description(fn (Lead $r) => $r->service?->title ?? 'General inquiry'),
                TextColumn::make('zip')->label('ZIP')->searchable()
                    ->badge()->color(fn (Lead $r) => $r->outside_service_area ? 'danger' : 'gray')
                    ->tooltip(fn (Lead $r) => $r->outside_service_area ? 'Outside service area' : null),
                TextColumn::make('status')->badge()->formatStateUsing(fn ($state) => LeadStatus::LABELS[$state] ?? $state)
                    ->color(fn ($state) => self::statusColor($state)),
                TextColumn::make('score')->numeric()->sortable()
                    ->color(fn ($state) => $state >= 70 ? 'success' : ($state >= 45 ? 'warning' : 'gray')),
                TextColumn::make('attachments_count')->counts('attachments')->label('Photos'),
                IconColumn::make('overdue')->label('Overdue')->state(fn (Lead $r) => $r->isOverdue())
                    ->boolean()->trueIcon('heroicon-o-exclamation-triangle')->trueColor('danger')->falseIcon(''),
                TextColumn::make('created_at')->label('Received')->since()->sortable()
                    ->tooltip(fn (Lead $r) => $r->created_at->timezone(config('gilbey.timezone'))->format('M j, Y g:i a')),
            ])
            ->filters([
                SelectFilter::make('service_id')->relationship('service', 'title')->label('Service'),
                TernaryFilter::make('outside_service_area')->label('Outside service area'),
            ])
            ->recordActions([ViewAction::make()]);
    }
}
