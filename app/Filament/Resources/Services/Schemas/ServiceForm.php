<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ServiceForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Thông tin chung')
                    ->schema([
                        // Tên dịch vụ
                        TextInput::make('name')
                            ->label('Tên dịch vụ')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true) // Tự động tạo slug khi nhập xong tên
                            ->afterStateUpdated(
                                fn(string $operation, $state, Set $set) => $operation === 'create' ? $set(
                                    'slug',
                                    Str::slug($state)
                                ) : null
                            ),

                        // Slug (URL)
                        TextInput::make('slug')
                            ->label('Đường dẫn (Slug)')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        // Trạng thái hiển thị
                        Toggle::make('is_active')
                            ->label('Hiển thị trên web')
                            ->default(true),
                    ])->columns(2),

                Section::make('Hình ảnh & Nội dung')
                    ->schema([
                        // Ảnh đại diện
                        FileUpload::make('image')
                            ->label('Ảnh đại diện')
                            ->image()
                            ->disk('public')
                            ->directory('services')
                            ->columnSpanFull()
                            ->required(),
                        FileUpload::make('gallery')
                            ->label('Thư viện ảnh hoạt động')
                            ->image()
                            ->disk('public')
                            ->multiple() // Cho phép up nhiều ảnh
                            ->reorderable() // Cho phép kéo thả sắp xếp thứ tự ảnh
                            ->directory('services/gallery')
                            ->visibility('public')
                            ->columnSpanFull(),
                        // Mô tả ngắn
                        Textarea::make('description')
                            ->label('Mô tả ngắn')
                            ->rows(3)
                            ->columnSpanFull(),

                        // Nội dung chi tiết (Rich Editor)
                        RichEditor::make('content')
                            ->label('Nội dung chi tiết')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

}
