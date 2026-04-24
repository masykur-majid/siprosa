<?php

namespace App\Filament\Resources\ClassMembers\Pages;

use App\Filament\Resources\ClassMembers\ClassMemberResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewClassMember extends ViewRecord
{
    protected static string $resource = ClassMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
