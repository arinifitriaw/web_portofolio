<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),

                Select::make('jenis_kontak')
                    ->options([
                        'INSTAGRAM' => 'Instagram',
                        'EMAIL' => 'Email',
                        'WHATSAPP' => 'WhatsApp',
                    ])
                    ->required(),

                TextInput::make('kontak')
                    ->label('Isi kontak')
                    ->required(),
            ]);
    }
}