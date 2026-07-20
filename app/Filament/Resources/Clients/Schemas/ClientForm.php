<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name.en')
                    ->label(__('dashboard.name_en'))
                    ->required(),

                TextInput::make('name.ar')
                    ->label(__('dashboard.name_ar'))
                    ->required(),

                PhoneInput::make('phone')
                    ->label(__('dashboard.phone'))
                    ->required()
                    ->onlyCountries(['EG']),

                TextInput::make('address')
                    ->label(__('dashboard.address'))
                    ->required(),
            ]);
    }
}
