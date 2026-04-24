<?php

namespace App\Filament\Resources\ClassMembers\Pages;

use App\Filament\Resources\ClassMembers\ClassMemberResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListClassMembers extends ListRecords
{
    protected static string $resource = ClassMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
