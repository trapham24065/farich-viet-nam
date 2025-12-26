<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Thông tin sản phẩm')
                    ->schema([
                        TextInput::make('name')
                            ->label('Tên sản phẩm')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(
                                fn(string $operation, $state, Set $set) => $operation === 'create' ? $set(
                                    'slug',
                                    Str::slug($state)
                                ) : null
                            ),

                        TextInput::make('slug')
                            ->label('Đường dẫn (URL)')
                            ->required()
                            ->unique(ignoreRecord: true),

                        Toggle::make('is_active')
                            ->label('Hiển thị trên web')
                            ->default(true),

                        // Ẩn field sort_order để dùng tính năng kéo thả ngoài bảng
                        Hidden::make('sort_order')->default(0),
                    ])->columns(2),

                Section::make('Hình ảnh & Mô tả')
                    ->schema([
                        // Ảnh đại diện chính
                        FileUpload::make('image')
                            ->label('Ảnh đại diện (Ảnh chính)')
                            ->image()
                            ->directory('products')
                            ->disk('public')
                            ->columnSpan(1),

                        // Album ảnh chi tiết (Slide)
                        FileUpload::make('gallery')
                            ->label('Album ảnh chi tiết')
                            ->helperText('Upload nhiều ảnh để hiển thị trong slide chi tiết')
                            ->image()
                            ->multiple()        // Cho phép chọn nhiều ảnh
                            ->reorderable()     // Kéo thả thứ tự ảnh
                            ->directory('products/gallery')
                            ->disk('public')
                            ->columnSpan(1),

                        Textarea::make('description')
                            ->label('Mô tả ngắn / Thông số kỹ thuật')
                            ->rows(4)
                            ->columnSpanFull(),

                        RichEditor::make('content')
                            ->label('Bài viết chi tiết')
                            ->fileAttachmentsDirectory('products/content') // Để upload ảnh trong bài viết
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

}
