<?php

namespace App\Filament\Resources\PortfolioProjects\RelationManagers;

use App\Models\PortfolioAsset;
use App\Models\PortfolioProject;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;
use App\Services\PortfolioImageProcessor;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AssetsRelationManager extends RelationManager
{
    protected static string $relationship = 'assets';

    protected static ?string $title = 'Photos';

    public const ROLES = [
        'cover' => 'Cover (card photo)',
        'after' => 'After',
        'before' => 'Before',
        'detail' => 'Detail',
        'process' => 'In progress',
    ];

    public function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            FileUpload::make('upload')->label('Photo')
                ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(20480)->disk('local')->directory('portfolio-incoming')->visibility('private')
                ->required(fn (string $operation) => $operation === 'create')
                ->visible(fn (string $operation) => $operation === 'create')
                ->helperText('JPG, PNG or WebP up to 20 MB. Resized automatically; location data is removed.')
                ->columnSpanFull(),
            TextInput::make('alt_text')->label('Description for screen readers')->required()->maxLength(250)->columnSpanFull()
                ->helperText('What the photo shows, e.g. "Painted range hood with a cedar trim band above a gas range".'),
            TextInput::make('caption')->maxLength(250)->columnSpanFull()->helperText('Optional, shown under the photo.'),
            Select::make('role')->options(self::ROLES)->default('detail')->required()->live(),
            TextInput::make('pair_key')->label('Before/after pair name')->maxLength(40)
                ->visible(fn (Get $get) => in_array($get('role'), ['before', 'after'], true))
                ->helperText('Give a before and its after the same short name, e.g. "kitchen".'),
            Toggle::make('aligned')->label('Same camera angle as its pair')
                ->visible(fn (Get $get) => $get('role') === 'before')
                ->helperText('Turns on the drag slider. Only tick when both photos were taken from the same spot.'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                ImageColumn::make('thumb')->label('')->state(fn (PortfolioAsset $r) => $r->url(480))->imageHeight(64),
                TextColumn::make('role')->badge()->formatStateUsing(fn (string $state) => self::ROLES[$state] ?? $state),
                TextColumn::make('alt_text')->label('Description')->limit(60)->wrap(),
                TextColumn::make('pair_key')->label('Pair')->placeholder('—'),
                IconColumn::make('aligned')->boolean()->label('Slider'),
                IconColumn::make('home_banner')->label('Home banner')->boolean()->trueIcon('heroicon-s-home')->falseIcon(null)
                    ->state(fn (PortfolioAsset $record) => \App\Http\Controllers\PageController::heroPhoto()?->is($record)),
            ])
            ->headerActions([
                CreateAction::make()->label('Add photo')
                    ->mutateDataUsing(function (array $data): array {
                        $processed = app(PortfolioImageProcessor::class)->process('local', $data['upload']);
                        unset($data['upload']);
                        $data['sort'] = (int) $this->getOwnerRecord()->assets()->max('sort') + 1;

                        return array_merge($data, $processed);
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('homeBanner')->label('Use as home banner')->icon('heroicon-o-home')
                    ->visible(fn (PortfolioAsset $record) => ! \App\Http\Controllers\PageController::heroPhoto()?->is($record))
                    ->requiresConfirmation()->modalDescription('This photo goes behind the headline at the top of the home page. Wide, finished shots work best; the left side is darkened for the text.')
                    ->action(function (PortfolioAsset $record) {
                        \App\Models\Setting::put('home_hero_asset_id', $record->id, auth()->id());
                        config(['gilbey.home_hero_asset_id' => $record->id]);
                        Notification::make()->success()->title('Home page banner updated')->send();
                    }),
                Action::make('move')->label('Move')->icon('heroicon-o-arrow-right-circle')
                    ->schema(fn () => [$this->targetProjectField()])
                    ->action(fn (PortfolioAsset $record, array $data) => $this->moveAssets(collect([$record]), (int) $data['target'])),
                DeleteAction::make()->modalDescription('The photo files are removed from the website.'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('move')->label('Move to another project')->icon('heroicon-o-arrow-right-circle')
                        ->schema(fn () => [$this->targetProjectField()])
                        ->action(fn (Collection $records, array $data) => $this->moveAssets($records, (int) $data['target']))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private function targetProjectField(): Select
    {
        return Select::make('target')->label('Move to project')->required()->searchable()
            ->options(PortfolioProject::whereKeyNot($this->getOwnerRecord()->getKey())->orderBy('title')->pluck('title', 'id'))
            ->helperText('The photos go to the end of that project. Drag to reorder them there.');
    }

    /** Moves photos to another project, keeping their files, captions and roles. */
    private function moveAssets(Collection $assets, int $targetId): void
    {
        $target = PortfolioProject::findOrFail($targetId);
        $sort = (int) $target->assets()->max('sort');
        $hasCover = $target->assets()->where('role', 'cover')->exists();
        foreach ($assets as $asset) {
            $role = $asset->role;
            if ($role === 'cover' && $hasCover) {
                $role = 'detail'; // keep the target's own card photo
            }
            $hasCover = $hasCover || $role === 'cover';
            $asset->update(['portfolio_project_id' => $target->id, 'role' => $role, 'sort' => ++$sort]);
        }
        Notification::make()->success()
            ->title(count($assets) === 1 ? "Photo moved to {$target->title}" : count($assets)." photos moved to {$target->title}")
            ->send();
    }
}
