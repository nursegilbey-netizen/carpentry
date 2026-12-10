<?php

namespace App\Filament\Resources\ServiceAreas\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ServiceAreasTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('sort')->reorderable('sort')
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('tier')->badge()->formatStateUsing(fn ($state) => ['primary' => 'Listed', 'selective' => 'Listed (older setting)', 'approval' => 'By approval'][$state] ?? $state),
                TextColumn::make('zips')->label('ZIPs')->badge()->separator(','),
                IconColumn::make('published')->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
