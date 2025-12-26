<?php

namespace App\Filament\Resources\Partners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PartnerForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->label('Tên đối tác'),
                TextInput::make('link')->url()->label('Website (nếu có)'),
                FileUpload::make('image')
                    ->image()
                    ->directory('partners')
                    ->required()
                    ->disk('public')
                    ->label('Logo (Nên chọn ảnh nền trong suốt PNG)'),
                Toggle::make('is_active')->default(true)->label('Hiển thị'),
            ]);
    }

}
