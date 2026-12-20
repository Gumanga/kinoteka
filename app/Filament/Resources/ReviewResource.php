<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Models\Review;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReviewResource extends Resource
{
    protected static ?string $pluralModelLabel = 'Отзывы';

    protected static ?string $model = Review::class;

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
                Tables\Columns\TextColumn::make('movie.title')->label('Фильм')->wrap()->sortable()->searchable(),
                Tables\Columns\TextColumn::make('user.name')->label('Автор')->wrap()->sortable()->searchable(),
                Tables\Columns\TextColumn::make('title')->label('Название')->wrap()->sortable()->searchable(),
                Tables\Columns\TextColumn::make('body')->label('Текст')->wrap()->sortable()->searchable(),
                Tables\Columns\TextColumn::make('status')->label('Статус')->wrap()->sortable()->searchable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->label('Статус')->options(['pending' => 'На проверке', 'approved' => 'Одобрено', 'rejected' => 'Отклонено']),
            ])
            ->actions([Tables\Actions\Action::make('approved')->label('Одобрить')->action(fn ($record) => $record->forceFill(['status' => 'approved'])->save()), Tables\Actions\Action::make('rejected')->label('Отклонить')->action(fn ($record) => $record->forceFill(['status' => 'rejected'])->save())]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageReviews::route('/'),
        ];
    }
}
