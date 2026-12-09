<?php

namespace App\Filament\Resources\PortfolioProjects\RelationManagers;

use App\Models\PortfolioAsset;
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
                DeleteAction::make()->modalDescription('The photo files are removed from the website.'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }
}
