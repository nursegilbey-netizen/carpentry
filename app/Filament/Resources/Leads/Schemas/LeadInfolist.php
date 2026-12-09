<?php

namespace App\Filament\Resources\Leads\Schemas;

use App\Filament\Resources\Leads\Tables\LeadsTable;
use App\Http\Requests\StoreLeadRequest as R;
use App\Models\Lead;
use App\Support\LeadStatus;
use App\Support\Planner;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LeadInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Grid::make(1)->columnSpan(2)->schema([
                Section::make('Project')->columns(2)->schema([
                    TextEntry::make('service.title')->label('Service')->placeholder('Not specified'),
                    TextEntry::make('zip')->label('Location')
                        ->formatStateUsing(fn (Lead $r) => trim(($r->city ? $r->city.', ' : '').$r->zip))
                        ->badge()->color(fn (Lead $r) => $r->outside_service_area ? 'danger' : 'gray')
                        ->helperText(fn (Lead $r) => $r->outside_service_area ? 'Outside your listed service-area ZIPs' : null),
                    TextEntry::make('answers')->label('Their choices')->columnSpanFull()
                        ->state(fn (Lead $record) => collect(Planner::describe($record->service, $record->answers))->map(fn ($v, $k) => "{$k}: {$v}")->values()->all())
                        ->listWithLineBreaks()->placeholder('No guided choices'),
                    TextEntry::make('description')->columnSpanFull()->prose(),
                    TextEntry::make('measurements')->label('Measurements')
                        ->state(fn (Lead $record) => Planner::describeMeasurements($record->measurements) ?? $record->dimensions)->placeholder('—'),
                    TextEntry::make('desired_finish')->label('Finish')->placeholder('—'),
                    TextEntry::make('existing_conditions')->label('Existing conditions')->placeholder('—')->columnSpanFull(),
                    TextEntry::make('budget_band')->label('Budget')->formatStateUsing(fn ($state) => R::BUDGETS[$state] ?? $state)->placeholder('Not given'),
                    TextEntry::make('timing')->formatStateUsing(fn ($state) => R::TIMINGS[$state] ?? $state)->placeholder('Not given'),
                ]),
                Section::make('Photos')->schema([
                    ViewEntry::make('attachments')->hiddenLabel()->view('filament.lead-photos'),
                ]),
                Section::make('Portfolio photos they liked')->collapsible()
                    ->visible(fn (Lead $record) => ! empty($record->liked_asset_ids))
                    ->schema([ViewEntry::make('liked_asset_ids')->hiddenLabel()->view('filament.lead-likes')]),
            ]),
            Grid::make(1)->columnSpan(1)->schema([
                Section::make('Status')->schema([
                    TextEntry::make('reference_no')->label('Reference')->fontFamily('mono')->copyable(),
                    TextEntry::make('status')->badge()->formatStateUsing(fn ($state) => LeadStatus::LABELS[$state] ?? $state)->color(fn ($state) => LeadsTable::statusColor($state)),
                    TextEntry::make('score')->label('Fit score')->suffix(' / 100')
                        ->helperText(fn (Lead $r) => $r->score_override_reason ? 'Overridden: '.$r->score_override_reason : 'Based on service, area, budget, timing and photos.'),
                    TextEntry::make('created_at')->label('Received')->dateTime('M j, Y g:i a', config('gilbey.timezone')),
                    TextEntry::make('first_replied_at')->label('First reply')->dateTime('M j, Y g:i a', config('gilbey.timezone'))
                        ->placeholder(fn (Lead $r) => $r->isOverdue() ? 'Overdue: no reply yet' : 'Not yet'),
                ]),
                Section::make('Contact')->schema([
                    TextEntry::make('contact.name')->label('Name'),
                    TextEntry::make('contact.email')->label('Email')->url(fn (Lead $r) => 'mailto:'.$r->contact->email)->copyable(),
                    TextEntry::make('contact.phone_e164')->label('Phone')->placeholder('—')
                        ->formatStateUsing(fn ($state) => $state ? preg_replace('/^\+1(\d{3})(\d{3})(\d{4})$/', '($1) $2-$3', $state) : null)
                        ->url(fn (Lead $r) => $r->contact->phone_e164 ? 'tel:'.$r->contact->phone_e164 : null),
                    TextEntry::make('contact.preferred_channel')->label('Prefers')->formatStateUsing(fn ($state) => R::CHANNELS[$state] ?? $state),
                    TextEntry::make('consents')->label('Permissions')
                        ->state(fn (Lead $r) => collect([
                            'Reply by email' => $r->contact->hasConsent('email', 'transactional'),
                            'Reply by text' => $r->contact->hasConsent('sms', 'transactional'),
                            'Reply by phone' => $r->contact->hasConsent('phone', 'transactional'),
                            'Marketing email' => $r->contact->hasConsent('email', 'marketing'),
                        ])->map(fn ($ok, $k) => ($ok ? '✓ ' : '✗ ').$k)->values()->all())
                        ->listWithLineBreaks(),
                ]),
                Section::make('History')->collapsed()->schema([
                    TextEntry::make('events')->hiddenLabel()
                        ->state(fn (Lead $r) => $r->events()->latest('id')->get()->map(fn ($e) => $e->created_at->timezone(config('gilbey.timezone'))->format('M j g:ia').' · '.(LeadStatus::LABELS[$e->to_status] ?? $e->to_status).($e->reason ? ' — '.$e->reason : ''))->all())
                        ->listWithLineBreaks(),
                ]),
            ]),
        ]);
    }
}
