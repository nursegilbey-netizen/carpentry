<?php

namespace App\Filament\Resources\ServiceAreas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceAreaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('name')->required()->maxLength(120)->helperText('City or community name only. Never a street address.'),
            Select::make('tier')->required()->options(['primary' => 'First priority', 'selective' => 'Selectively', 'approval' => 'By approval']),
            TagsInput::make('zips')->label('ZIP codes')->placeholder('Add a ZIP')->nestedRecursiveRules(['regex:/^\d{5}$/'])
                ->helperText('Inquiries from ZIP codes not listed in any area are flagged "outside service area" in the lead inbox.'),
            Toggle::make('published')->default(true),
        ]);
    }
}
