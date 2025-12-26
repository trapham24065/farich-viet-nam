<?php

namespace App\Filament\Resources\Technologies\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class TechnologyForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Thông tin Công nghệ')
                    ->schema([
                        TextInput::make('name')
                            ->label('Tên công nghệ')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(
                                fn(string $operation, $state, Set $set) => $operation === 'create' ? $set(
                                    'slug',
                                    Str::slug($state)
                                ) : null
                            ),

                        TextInput::make('slug')
                            ->label('Đường dẫn (Slug)')
                            ->required()
                            ->unique(ignoreRecord: true),

                        FileUpload::make('image')
                            ->label('Ảnh đại diện')
                            ->image()
                            ->disk('public')
                            ->directory('technologies')
                            ->columnSpanFull(),

                        Textarea::make('summary')
                            ->label('Mô tả ngắn')
                            ->rows(3)
                            ->columnSpanFull(),

                        RichEditor::make('content')
                            ->label('Nội dung chi tiết')
                            ->fileAttachmentsDirectory('technologies/content')
                            ->columnSpanFull(),

                        Toggle::make('is_active')
                            ->label('Hiển thị')
                            ->default(true),
                        
                    ]),
            ]);
    }

}
