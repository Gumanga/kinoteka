<?php

namespace App\Filament\Resources\MaintextResource\Pages;

use App\Filament\Resources\MaintextResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageMaintexts extends ManageRecords
{
    protected static string $resource = MaintextResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
