<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MovieResource\Pages;
use App\Models\Movie;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MovieResource extends Resource
{
    protected static ?string $pluralModelLabel = 'Фильмы';

    protected static ?string $model = Movie::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')->label('Название')->required()->maxLength(255),
                Forms\Components\TextInput::make('slug')->label('Адрес')->required()->alphaDash()->unique(ignoreRecord: true)->maxLength(255),
                Forms\Components\TextInput::make('original_title')->label('Оригинал')->maxLength(255),
                Forms\Components\TextInput::make('year')->label('Год')->required()->integer()->minValue(1888)->maxValue(2100),
                Forms\Components\TextInput::make('country')->label('Страна')->required()->maxLength(255),
                Forms\Components\TextInput::make('director')->label('Режиссёр')->required()->maxLength(255),
                Forms\Components\TextInput::make('duration_min')->label('Минут')->required()->integer()->minValue(1)->maxValue(65535),
                Forms\Components\Textarea::make('description')->label('Описание')->required(),
                Forms\Components\Select::make('genres')->label('Жанры')->multiple()->relationship('genres', 'name')->preload(),
                Forms\Components\FileUpload::make('upload')->label('Постер')->disk('public')->directory('posters')->image()->acceptedFileTypes(['image/jpeg', 'image/webp', 'image/png'])->maxSize(4096)->dehydrated(fn ($state) => filled($state)),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Название')->wrap()->sortable()->searchable(),
                Tables\Columns\TextColumn::make('year')->label('Год')->wrap()->sortable()->searchable(),
                Tables\Columns\TextColumn::make('rating_avg')->label('Рейтинг')->wrap()->sortable()->searchable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('genres')->label('Жанр')->relationship('genres', 'name'),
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
            'index' => Pages\ManageMovies::route('/'),
        ];
    }
}
