<?php

namespace App\Filament\Resources\PlannerSamples;

use App\Filament\Resources\PlannerSamples\Pages\ListPlannerSamples;
use App\Models\PortfolioAsset;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/** Chooses which portfolio photos appear in the planner's "Any of these feel right?" step. */
class PlannerSampleResource extends Resource
{
    protected static ?string $model = PortfolioAsset::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static string|\UnitEnum|null $navigationGroup = 'Portfolio';

    protected static ?string $navigationLabel = 'Planner sample photos';

    protected static ?string $modelLabel = 'planner sample photo';

    protected static ?string $slug = 'planner-samples';

    public static function canCreate(): bool
    {
        return false; // photos are added under Projects & photos
    }

    public static function table(Table $table): Table
    {
        return $table
            ->description('Tick the photos customers see in step 4 of the project planner ("Any of these feel right?"), then drag to set their order. Up to 16 are shown. If none are ticked, the planner picks finished-work photos automatically. Only photos from published projects appear.')
            ->modifyQueryUsing(fn (Builder $query) => $query->with('project')->whereIn('role', ['cover', 'after', 'detail']))
            ->defaultSort(fn (Builder $query) => $query->orderByDesc('show_in_planner')->orderBy('planner_sort')->orderBy('portfolio_project_id')->orderBy('sort'))
            ->reorderable('planner_sort')
            ->paginated([25, 50, 100])
            ->columns([
                ImageColumn::make('thumb')->label('')->state(fn (PortfolioAsset $record) => $record->url(480))->imageHeight(72),
                ToggleColumn::make('show_in_planner')->label('Show in planner'),
                TextColumn::make('project.title')->label('Project')->wrap()
                    ->description(fn (PortfolioAsset $record) => $record->project?->published ? null : 'Project not published: hidden from customers'),
                TextColumn::make('alt_text')->label('Description')->limit(70)->wrap(),
            ])
            ->filters([
                TernaryFilter::make('show_in_planner')->label('Shown in planner'),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListPlannerSamples::route('/')];
    }
}
