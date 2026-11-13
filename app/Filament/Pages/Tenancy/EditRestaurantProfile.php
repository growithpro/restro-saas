<?php

namespace App\Filament\Pages\Tenancy;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Tenancy\EditTenantProfile;
use Filament\Schemas\Schema;

class EditRestaurantProfile extends EditTenantProfile
{
    public static function getLabel(): string
    {
        return 'Restaurant profile';
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(120),
            TextInput::make('phone')->tel()->maxLength(20),
            TextInput::make('gstin')->label('GSTIN')->maxLength(15),
            Textarea::make('address')->rows(2),
        ]);
    }
}
