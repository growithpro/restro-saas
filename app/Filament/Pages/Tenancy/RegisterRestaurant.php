<?php

namespace App\Filament\Pages\Tenancy;

use App\Models\Restaurant;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Tenancy\RegisterTenant;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class RegisterRestaurant extends RegisterTenant
{
    public static function getLabel(): string
    {
        return 'Register restaurant';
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

    protected function handleRegistration(array $data): Restaurant
    {
        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(4));

        $restaurant = Restaurant::create($data);
        $restaurant->users()->attach(auth()->id(), ['role' => 'owner']);

        return $restaurant;
    }
}