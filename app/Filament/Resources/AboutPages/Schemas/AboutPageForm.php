<?php

namespace App\Filament\Resources\AboutPages\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;

class AboutPageForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // --- NHÓM 1: VIDEO GIỚI THIỆU ---
                Section::make('Video Giới thiệu')
                    ->schema([
                        TextInput::make('video_url')
                            ->label('Link Youtube')
                            ->placeholder('VD: https://www.youtube.com/watch?v=ITf7AIByF2k')
                            ->columnSpanFull(),
                    ]),

                // --- NHÓM 2: NỘI DUNG CHI TIẾT (TABS) ---
                Section::make('Nội dung chi tiết')
                    ->schema([
                        Tabs::make('Tabs')
                            ->tabs([
                                // Tab 1: Lịch sử
                                Tabs\Tab::make('Lịch sử thành lập')
                                    ->icon('heroicon-m-clock')
                                    ->schema([
                                        RichEditor::make('history')
                                            ->label('Nội dung Lịch sử')
                                            ->fileAttachmentsDirectory('about/history')
                                            ->columnSpanFull(),
                                    ]),

                                // Tab 2: Lĩnh vực
                                Tabs\Tab::make('Lĩnh vực hoạt động')
                                    ->icon('heroicon-m-briefcase')
                                    ->schema([
                                        RichEditor::make('fields')
                                            ->label('Nội dung Lĩnh vực')
                                            ->fileAttachmentsDirectory('about/fields')
                                            ->columnSpanFull(),
                                    ]),

                                // Tab 3: Sứ mệnh
                                Tabs\Tab::make('Sứ mệnh & Tầm nhìn')
                                    ->icon('heroicon-m-eye')
                                    ->schema([
                                        RichEditor::make('vision')
                                            ->label('Nội dung Sứ mệnh')
                                            ->fileAttachmentsDirectory('about/vision')
                                            ->columnSpanFull(),
                                    ]),

                                // Tab 4: Cơ cấu & Lãnh đạo (MỚI THÊM)
                                Tabs\Tab::make('Cơ cấu & Lãnh đạo')
                                    ->icon('heroicon-m-users')
                                    ->schema([
                                        Section::make('Ban Lãnh Đạo')
                                            ->schema([
                                                RichEditor::make('leadership_content')
                                                    ->label('Thông tin Ban lãnh đạo')
                                                    ->fileAttachmentsDirectory('about/leadership')
                                                    ->columnSpanFull(),
                                            ]),

                                        Section::make('Cơ cấu tổ chức')
                                            ->schema([
                                                RichEditor::make('organization_content')
                                                    ->label('Sơ đồ tổ chức (Up ảnh sơ đồ vào đây)')
                                                    ->fileAttachmentsDirectory('about/org')
                                                    ->columnSpanFull(),
                                            ]),
                                    ]),
                                Tabs\Tab::make('Chính sách bảo mật')
                                    ->icon('heroicon-m-shield-check') // Icon cái khiên bảo mật
                                    ->schema([
                                        RichEditor::make('privacy_policy')
                                            ->label('Nội dung Chính sách bảo mật')
                                            ->fileAttachmentsDirectory('about/privacy')
                                            ->columnSpanFull(),
                                    ]),
                            ])
                            ->columnSpanFull(),
                    ]),

            ]);
    }

}
