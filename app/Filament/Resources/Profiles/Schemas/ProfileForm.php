<?php

namespace App\Filament\Resources\Profiles\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Schema;

class ProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            // AUTO USER ID
            Hidden::make('user_id')
                ->default(auth()->id()),

            TextInput::make('username')
                ->required(),

            FileUpload::make('foto_profile')
                ->label('Foto Profile')
                ->image()
                ->directory('profiles') 
                ->disk('public') 
                ->required(),

            TextInput::make('ringkasan_bio')
                ->required(),

            TextInput::make('visi_profesional')
                ->required(),

            TextInput::make('misi_profesional')
                ->required(),

            TextInput::make('location')
                ->required(),

            DatePicker::make('date_of_birth')
                ->required(),
        ]);
    }
}