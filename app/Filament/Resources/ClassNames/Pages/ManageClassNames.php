<?php

namespace App\Filament\Resources\ClassNames\Pages;

use App\Filament\Resources\ClassNames\ClassNameResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageClassNames extends ManageRecords
{
    protected static string $resource = ClassNameResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
            ->modalWidth('md'),
        ];
    }
}
