<?php

namespace App\Filament\Widgets;

use App\Models\Movie;
use App\Models\Review;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class Overview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Фильмы', Movie::count()), Stat::make('Пользователи', User::count()), Stat::make('На модерации', Review::whereStatus('pending')->count())];
    }
}
