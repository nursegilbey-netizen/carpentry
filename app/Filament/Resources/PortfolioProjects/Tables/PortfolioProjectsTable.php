<?php

namespace App\Filament\Resources\PortfolioProjects\Tables;

use App\Models\PortfolioProject;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PortfolioProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->modifyQueryUsing(fn (\Illuminate\Database\Eloquent\Builder $query) => $query->with('assets'))
            ->columns([
                ImageColumn::make('cover')->label('')
                    ->state(fn (PortfolioProject $r) => $r->cover()?->url(480))->imageHeight(56),
                TextColumn::make('title')->searchable()->weight('medium')
                    ->description(fn (PortfolioProject $r) => $r->category.' · '.$r->year),
                TextColumn::make('assets_count')->counts('assets')->label('Photos'),
                IconColumn::make('published')->boolean(),
                IconColumn::make('featured')->boolean(),
                TextColumn::make('updated_at')->since()->label('Updated'),
            ])
            ->filters([
                SelectFilter::make('category')->options(fn () => PortfolioProject::distinct()->pluck('category', 'category')->all()),
            ])
            ->recordActions([
                Action::make('view')->label('View on site')->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (PortfolioProject $r) => route('portfolio.show', $r->slug), shouldOpenInNewTab: true)
                    ->visible(fn (PortfolioProject $r) => $r->published),
                EditAction::make(),
            ]);
    }
}
