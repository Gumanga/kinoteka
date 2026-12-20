<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $pluralModelLabel = 'Пользователи';

    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Имя')->wrap()->sortable()->searchable(),
                Tables\Columns\TextColumn::make('email')->label('Email')->wrap()->sortable()->searchable(),
                Tables\Columns\ToggleColumn::make('is_admin')->label('Администратор')->disabled(fn ($record) => $record->id === auth()->id()),
                Tables\Columns\ToggleColumn::make('is_blocked')->label('Заблокирован')->disabled(fn ($record) => $record->id === auth()->id()),
            ])
            ->filters([

            ])
            ->actions([]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageUsers::route('/'),
        ];
    }
}
