<?php

namespace App\Filament\Resources\AboutPages\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

// Nhớ import dòng này

class AboutPagesTable
{

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // Cột 1: ID (để dễ quản lý)
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                // Cột 2: Link Video (Hiển thị link rút gọn, bấm vào mở tab mới)
                TextColumn::make('video_url')
                    ->label('Video Youtube')
                    ->icon('heroicon-m-video-camera') // Icon máy quay
                    ->limit(50) // Cắt bớt nếu link quá dài
                    ->url(fn($record) => $record->video_url, true) // Mở link trong tab mới
                    ->placeholder('Chưa cập nhật video')
                    ->color('primary'),

                // Cột 3: Thời gian cập nhật lần cuối
                TextColumn::make('updated_at')
                    ->label('Cập nhật lần cuối')
                    ->dateTime('d/m/Y H:i') // Định dạng ngày giờ Việt Nam
                    ->sortable(),
            ])
            ->filters([
                // Trang giới thiệu chỉ có 1 bản ghi nên không cần bộ lọc
            ])
            ->actions([
                // Nút sửa
                EditAction::make()->label('Chỉnh sửa nội dung'),
            ])

            // Ẩn phân trang nếu chỉ có 1 bản ghi (nhìn cho gọn)
            ->paginated(false);
    }

}
