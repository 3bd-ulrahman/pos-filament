<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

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

                TextInput::make('phone')
                    ->label(__('dashboard.phone'))
                    ->required(),

                TextInput::make('address')
                    ->label(__('dashboard.address'))
                    ->required(),
            ]);
    }
}
