<?php

namespace App\Filament\Resources\Sliders\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SliderForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Thông tin Banner')
                    ->schema([

                        // 2. Tên banner (để dễ nhớ)
                        TextInput::make('name')
                            ->label('Tên Banner (Mô tả)')
                            ->placeholder('Ví dụ: Chúc mừng năm mới 2026...')
                            ->required()
                            ->maxLength(255),

                        // 3. Link (khi bấm vào ảnh thì nhảy đi đâu)
                        TextInput::make('link')
                            ->label('Đường dẫn (URL)')
                            ->placeholder('Nhập link (Ví dụ: https://... hoặc /tuyen-dung)')
                            ->hint('Bỏ trống nếu không muốn bấm vào banner'),

                        // 4. Trạng thái
                        Toggle::make('is_active')
                            ->label('Hiển thị')
                            ->default(true) // Mặc định là Bật
                            ->onColor('success')
                            ->offColor('danger'),
                    ])->columns(2),
                Section::make('Hình ảnh Banner')
                    ->description('Quản lý hình ảnh chạy ngoài trang chủ')
                    ->schema([
                        // 1. Upload ảnh
                        FileUpload::make('image')
                            ->label('Hình ảnh Banner')
                            ->image() // Chỉ cho phép file ảnh
                            ->directory('sliders') // Lưu vào storage/app/public/sliders
                            ->required() // Bắt buộc
                            ->columnSpanFull() // Cho ảnh hiển thị to hết chiều ngang
                            ->disk('public')
                            ->helperText('Kích thước khuyên dùng: 1920x600px hoặc 1366x500px'),
                    ])->columns(2), // Chia form thành 2 cột cho đẹp
            ]);
    }

}
