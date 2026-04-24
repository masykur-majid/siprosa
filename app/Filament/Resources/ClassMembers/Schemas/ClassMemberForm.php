<?php

namespace App\Filament\Resources\ClassMembers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ClassMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('class_name_id')
                    ->required()
                    ->numeric(),
                TextInput::make('students_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
