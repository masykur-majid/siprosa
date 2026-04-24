<?php

namespace App\Filament\Resources\ClassMembers\Pages;

use App\Filament\Resources\ClassMembers\ClassMemberResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditClassMember extends EditRecord
{
    protected static string $resource = ClassMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
