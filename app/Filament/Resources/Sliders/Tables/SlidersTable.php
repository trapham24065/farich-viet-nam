<?php

namespace App\Filament\Resources\Sliders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SlidersTable
{

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // Cột 1: Hiển thị ảnh nhỏ
                ImageColumn::make('image')
                    ->label('Ảnh')
                    ->disk('public')
                    ->height(60) // Chiều cao ảnh preview
                    ->width('auto'), // Chiều rộng tự động theo tỉ lệ

                // Cột 2: Tên banner
                TextColumn::make('name')
                    ->label('Tên Banner')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                // Cột 3: Link
                TextColumn::make('link')
                    ->label('Link trỏ đến')
                    ->limit(30) // Nếu dài quá thì cắt bớt
                    ->icon('heroicon-m-link')
                    ->color('primary'),

                // Cột 4: Ngày tạo
                TextColumn::make('created_at')
                    ->label('Ngày tạo')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true), // Mặc định ẩn, ai cần xem thì bật

                // Cột 5: Trạng thái (Bấm cái đổi luôn)
                ToggleColumn::make('is_active')
                    ->label('Hiển thị'),
            ])
            ->defaultSort('sort_order', 'asc') // Mặc định sắp xếp theo thứ tự kéo thả
            ->reorderable('sort_order') // <--- QUAN TRỌNG: Kích hoạt tính năng kéo thả
            ->filters([
                // Lọc xem cái nào đang ẩn/hiện
                SelectFilter::make('is_active')
                    ->label('Trạng thái')
                    ->options([
                        true  => 'Đang hiển thị',
                        false => 'Đang ẩn',
                    ]),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

}
