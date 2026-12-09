<?php

namespace App\Filament\Resources\PortfolioProjects\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PortfolioProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(3)->components([
            Section::make('Project')->columnSpan(2)->columns(2)->schema([
                TextInput::make('title')->required()->maxLength(120)->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, Get $get, ?string $state) => $get('slug') ? null : $set('slug', Str::slug((string) $state))),
                TextInput::make('slug')->required()->maxLength(120)->unique(ignoreRecord: true)
                    ->helperText('Web address: /portfolio/your-slug'),
                TextInput::make('category')->required()->maxLength(60)
                    ->datalist(['Kitchens', 'Trim & Stairs', 'Built-ins', 'Furniture', 'Range Hoods'])
                    ->helperText('Used for the portfolio filter buttons.'),
                TextInput::make('year')->maxLength(20)->placeholder('2026'),
                Textarea::make('summary')->required()->maxLength(300)->rows(2)->columnSpanFull()
                    ->helperText('One or two sentences shown on portfolio cards.'),
                Textarea::make('scope_text')->label('Scope')->required()->rows(8)->columnSpanFull()
                    ->helperText('What was actually done. Leave a blank line between paragraphs. Describe only real scope.'),
            ]),
            Section::make('Publishing')->columnSpan(1)->schema([
                Toggle::make('is_personal_project')->label("Owner's own project")->live()
                    ->helperText('Your home or your family. No customer consent needed.'),
                Toggle::make('consent_on_file')->label('Customer written consent on file')->live()
                    ->hidden(fn (Get $get) => $get('is_personal_project'))
                    ->helperText('Required before a customer project can go public.'),
                Toggle::make('published')
                    ->disabled(fn (Get $get) => ! $get('is_personal_project') && ! $get('consent_on_file'))
                    ->helperText(fn (Get $get) => ! $get('is_personal_project') && ! $get('consent_on_file') ? 'Locked until consent is recorded.' : 'Visible on the website.'),
                Toggle::make('featured')->helperText('Shown on the home page (first three).'),
                TextInput::make('sort')->numeric()->default(0)->helperText('Lower numbers appear first.'),
            ]),
        ]);
    }
}
