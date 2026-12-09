<?php

namespace App\Filament\Resources\Leads\Pages;

use App\Filament\Resources\Leads\LeadResource;
use App\Models\AuditEvent;
use App\Models\Lead;
use App\Support\LeadStatus;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Utilities\Get;

class ViewLead extends ViewRecord
{
    protected static string $resource = LeadResource::class;

    public function getTitle(): string
    {
        return $this->record->contact->name.' · '.$this->record->reference_no;
    }

    protected function getHeaderActions(): array
    {
        /** @var Lead $lead */
        $lead = $this->record;

        return [
            Action::make('reply')->label('Reply by email')->icon('heroicon-o-envelope')
                ->url(fn () => 'mailto:'.$lead->contact->email.'?subject='.rawurlencode("Your project inquiry ({$lead->reference_no})")),

            Action::make('markReplied')->label('Mark replied')->icon('heroicon-o-check')->color('gray')
                ->visible(fn () => $lead->first_replied_at === null)
                ->action(function () use ($lead) {
                    $lead->update(['first_replied_at' => now()]);
                    AuditEvent::record('lead.replied', $lead, [], auth()->id());
                    Notification::make()->success()->title('Marked as replied')->send();
                }),

            Action::make('changeStatus')->label('Change status')->icon('heroicon-o-arrow-path')
                ->visible(fn () => LeadStatus::nextOptions($lead->status) !== [])
                ->schema([
                    Select::make('to')->label('Move to')->options(fn () => LeadStatus::nextOptions($lead->status))->required()->live(),
                    Textarea::make('reason')->rows(2)->maxLength(300)
                        ->required(fn (Get $get) => in_array($get('to'), LeadStatus::REQUIRES_REASON, true))
                        ->helperText('Required for on hold, declined or cancelled.'),
                ])
                ->action(function (array $data) use ($lead) {
                    $lead->transitionTo($data['to'], auth()->id(), $data['reason'] ?? null);
                    AuditEvent::record('lead.status_changed', $lead, ['to' => $data['to']], auth()->id());
                    Notification::make()->success()->title('Status updated')->send();
                }),

            Action::make('overrideScore')->label('Override score')->icon('heroicon-o-adjustments-horizontal')->color('gray')
                ->schema([
                    TextInput::make('score')->numeric()->minValue(0)->maxValue(100)->required()->default(fn () => $lead->score),
                    TextInput::make('reason')->required()->maxLength(300),
                ])
                ->action(function (array $data) use ($lead) {
                    $lead->update(['score' => (int) $data['score'], 'score_override_reason' => $data['reason']]);
                    AuditEvent::record('lead.score_overridden', $lead, ['score' => (int) $data['score']], auth()->id());
                    Notification::make()->success()->title('Score updated')->send();
                }),
        ];
    }
}
