<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ContactForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Họ tên')->readOnly(),
                TextInput::make('email')->label('Email')->readOnly(),
                TextInput::make('phone')->label('SĐT')->readOnly(),
                TextInput::make('title')->label('Tiêu đề')->columnSpanFull()->readOnly(),
                Textarea::make('content')->label('Nội dung')->rows(5)->columnSpanFull()->readOnly(),
                Toggle::make('is_read')->label('Đã xử lý'),
            ]);
    }

}
