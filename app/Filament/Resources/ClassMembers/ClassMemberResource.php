<?php

namespace App\Filament\Resources\ClassMembers;

use App\Filament\Resources\ClassMembers\Pages\CreateClassMember;
use App\Filament\Resources\ClassMembers\Pages\EditClassMember;
use App\Filament\Resources\ClassMembers\Pages\ListClassMembers;
use App\Filament\Resources\ClassMembers\Pages\ViewClassMember;
use App\Filament\Resources\ClassMembers\Schemas\ClassMemberForm;
use App\Filament\Resources\ClassMembers\Schemas\ClassMemberInfolist;
use App\Filament\Resources\ClassMembers\Tables\ClassMembersTable;
use App\Models\ClassMember;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ClassMemberResource extends Resource
{
    protected static ?string $model = ClassMember::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ClassMemberForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ClassMemberInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClassMembersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClassMembers::route('/'),
            'create' => CreateClassMember::route('/create'),
            'view' => ViewClassMember::route('/{record}'),
            'edit' => EditClassMember::route('/{record}/edit'),
        ];
    }
}
