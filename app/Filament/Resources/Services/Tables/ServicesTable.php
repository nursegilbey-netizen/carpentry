<?php

namespace App\Filament\Resources\Services\Tables;

use App\Models\Service;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('sort')->reorderable('sort')
            ->columns([
                TextColumn::make('title')->searchable()->weight('medium'),
                TextColumn::make('starting_price_cents')->label('From')
                    ->formatStateUsing(fn ($state) => $state ? '$'.number_format(intdiv($state, 100)) : '—'),
                IconColumn::make('price_published')->boolean()->label('Price shown'),
                IconColumn::make('published')->boolean(),
                IconColumn::make('featured')->boolean(),
            ])
            ->recordActions([EditAction::make()]);
    }
}
