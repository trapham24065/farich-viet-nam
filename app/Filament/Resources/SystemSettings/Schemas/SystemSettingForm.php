<?php

namespace App\Filament\Resources\SystemSettings\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SystemSettingForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // --- NHÓM 1: THÔNG TIN CÔNG TY (MỚI) ---
                Section::make('Thông tin Pháp lý')
                    ->description('Tên công ty, mã số thuế hiển thị trên các văn bản và chân trang')
                    ->schema([
                        TextInput::make('company_name')
                            ->label('Tên công ty (Tiếng Việt)')
                            ->placeholder('VD: CÔNG TY TNHH FARICH CÔNG NGHỆ MÔI TRƯỜNG')
                            ->required()
                            ->columnSpanFull(), // Chiếm trọn 1 dòng

                        TextInput::make('company_name_en')
                            ->label('Tên công ty (Tiếng Anh)')
                            ->placeholder('VD: FARICH ENVIRONMENTAL TECHNOLOGY CO., LTD')
                            ->columnSpanFull(),

                        Grid::make(2)->schema([ // Chia 2 cột
                                                TextInput::make('company_abbr')
                                                    ->label('Tên viết tắt')
                                                    ->placeholder('VD: FARICH VN'),

                                                TextInput::make('tax_id')
                                                    ->label('Mã số thuế')
                                                    ->placeholder('VD: 0106 148 302'),
                        ]),
                    ]),

                // --- NHÓM 2: LIÊN HỆ ---
                Section::make('Thông tin Liên hệ')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('hotline')
                                ->label('Hotline Kinh doanh')
                                ->required()
                                ->prefixIcon('heroicon-m-phone'),

                            TextInput::make('om_phone')
                                ->label('Hotline O&M (Bảo trì)')
                                ->prefixIcon('heroicon-m-wrench-screwdriver'),

                            TextInput::make('phone')
                                ->label('Điện thoại bàn')
                                ->prefixIcon('heroicon-m-phone'),

                            TextInput::make('email')
                                ->label('Email liên hệ')
                                ->email()
                                ->prefixIcon('heroicon-m-envelope'),

                            TextInput::make('website')
                                ->label('Website URL')
                                ->prefixIcon('heroicon-m-globe-alt'),

                            TextInput::make('facebook')
                                ->label('Facebook Fanpage')
                                ->prefixIcon('heroicon-m-link'),
                        ]),
                    ]),

                // --- NHÓM 3: ĐỊA CHỈ & BẢN ĐỒ ---
                Section::make('Địa điểm')
                    ->schema([
                        TextInput::make('address')
                            ->label('Địa chỉ Trụ sở chính')
                            ->prefixIcon('heroicon-m-map-pin')
                            ->columnSpanFull(),

                        TextInput::make('office_address')
                            ->label('Văn phòng Đại diện (Nếu có)')
                            ->prefixIcon('heroicon-m-building-office')
                            ->columnSpanFull(),

                        Textarea::make('map_iframe')
                            ->label('Mã nhúng Google Map (Iframe)')
                            ->rows(4)
                            ->columnSpanFull()
                            ->helperText(
                                'Vào Google Maps -> Chia sẻ -> Nhúng bản đồ -> Copy toàn bộ thẻ <iframe> dán vào đây.'
                            ),
                    ]),

            ]);
    }

}
