<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MaintextResource\Pages;
use App\Models\Maintext;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MaintextResource extends Resource
{
    protected static ?string $pluralModelLabel = 'Страницы';

    protected static ?string $model = Maintext::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')->label('Название')->required()->maxLength(255),
                Forms\Components\TextInput::make('url')->label('Адрес')->required()->alphaDash()->unique(ignoreRecord: true)->maxLength(255),
                Forms\Components\RichEditor::make('body')->label('Текст')->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Название')->wrap()->sortable()->searchable(),
                Tables\Columns\TextColumn::make('url')->label('Адрес')->wrap()->sortable()->searchable(),
            ])
            ->filters([

            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageMaintexts::route('/'),
        ];
    }
}
