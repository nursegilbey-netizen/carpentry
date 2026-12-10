<?php

namespace App\Filament\Pages;

use App\Models\AuditEvent;
use App\Models\Setting;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/**
 * @property-read Schema $form
 */
class BusinessSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.business-settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Business info';

    protected static ?string $title = 'Business info';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(collect(Setting::EDITABLE)->mapWithKeys(fn ($k) => [$k => config("gilbey.{$k}")])->all());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make('Shown on the website')->columns(2)->schema([
                TextInput::make('owner_first_name')->label('Your first name')->maxLength(60),
                TextInput::make('tagline')->maxLength(120),
                TextInput::make('email')->label('Public email')->email()->maxLength(190)->helperText('Leave blank to hide.'),
                TextInput::make('phone')->label('Public phone')->tel()->maxLength(30)->helperText('Business line only. Leave blank to hide.'),
                TextInput::make('hours_note')->label('Hours / availability')->maxLength(200)->columnSpanFull(),
                TextInput::make('response_note')->label('Reply promise')->maxLength(200)->columnSpanFull(),
                Textarea::make('insurance_statement')->label('Insurance / licensing statement')->rows(2)->maxLength(300)->columnSpanFull()
                    ->helperText('Only wording you have verified. Leave blank and nothing is shown.'),
            ]),
            Section::make('Logo')->columns(2)->schema([
                Select::make('header_logo')->label('Header logo')->required()->selectablePlaceholder(false)
                    ->options(['wordmark' => 'Without tagline', 'full' => 'With tagline ("Built with precision and integrity")'])
                    ->helperText('The tagline built into the logo is small at header size; the option below shows a readable one.'),
                Select::make('header_logo_size')->label('Header logo size')->required()->selectablePlaceholder(false)
                    ->options(['standard' => 'Standard', 'large' => 'Large', 'xlarge' => 'Extra large'])
                    ->helperText('Phones always use a smaller size so the menu fits.'),
                Toggle::make('header_tagline')->label('Show the tagline as text beside the header logo')
                    ->helperText('Uses the Tagline above. Wide screens only.')->inline(false),
                Select::make('footer_logo')->label('Footer logo')->required()->selectablePlaceholder(false)
                    ->options(['wordmark' => 'Without tagline', 'full' => 'With tagline']),
            ]),
            Section::make('Private')->schema([
                TextInput::make('owner_notify_email')->label('Send new-inquiry alerts to')->email()->maxLength(190),
            ]),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        foreach (Setting::EDITABLE as $key) {
            Setting::put($key, $key === 'header_tagline' ? (bool) ($data[$key] ?? false) : ($data[$key] ?? null), auth()->id());
        }
        AuditEvent::create(['actor_id' => auth()->id(), 'action' => 'settings.updated', 'entity_type' => 'Setting', 'details' => ['keys' => array_keys($data)]]);

        Notification::make()->success()->title('Saved')->send();
    }
}
