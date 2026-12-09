<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Service')->columnSpan(2)->schema([
                TextInput::make('title')->required()->maxLength(120),
                TextInput::make('slug')->required()->maxLength(120)->unique(ignoreRecord: true)->helperText('Web address: /services/your-slug'),
                Textarea::make('summary')->required()->maxLength(300)->rows(2)->helperText('Shown on service cards.'),
                Textarea::make('body')->label('Description')->required()->rows(5),
                Repeater::make('inclusions')->label("What's included")->simple(TextInput::make('item')->required()->maxLength(200))->reorderable()->defaultItems(0),
                Repeater::make('exclusions')->label('Not included')->simple(TextInput::make('item')->required()->maxLength(200))->reorderable()->defaultItems(0)
                    ->helperText('Keep plumbing, electrical and structural exclusions where they apply.'),
            ]),
            Section::make('Pricing & visibility')->columnSpan(1)->schema([
                TextInput::make('starting_price_cents')->label('Typical starting price')->prefix('$')->numeric()->minValue(0)
                    ->formatStateUsing(fn ($state) => $state === null ? null : intdiv((int) $state, 100))
                    ->dehydrateStateUsing(fn ($state) => $state === null || $state === '' ? null : (int) round(((float) $state) * 100))
                    ->live(onBlur: true),
                Toggle::make('price_published')->label('Show starting price on the website')
                    ->disabled(fn (Get $get) => blank($get('starting_price_cents')))
                    ->helperText('Shown as a non-binding "typically from" range. Off until you approve it.'),
                Toggle::make('published')->label('Visible on the website'),
                Toggle::make('featured')->label('Feature on home page')->helperText('First four featured services appear on the home page.'),
                Select::make('card_image')->label('Photo on the project planner card')
                    ->options(fn () => \App\Models\PortfolioAsset::with('project:id,title')->get()
                        ->mapWithKeys(fn ($a) => [$a->base_path => $a->project?->title.' — '.\Illuminate\Support\Str::limit($a->alt_text, 50)])->all())
                    ->searchable()->placeholder('Line drawing instead of a photo'),
                TextInput::make('sort')->numeric()->default(0),
            ]),
        ]);
    }
}
