<?php

namespace App\Filament\Resources\Projects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class ProjectsTable
{

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Ảnh')
                    ->disk('public'),

                TextColumn::make('name')
                    ->label('Tên dự án')
                    ->searchable()
                    ->sortable()
                    ->limit(30),

                TextColumn::make('category.name')
                    ->label('Lĩnh vực')
                    ->badge(),

                TextColumn::make('year')
                    ->label('Năm')
                    ->sortable(),

                TextColumn::make('location')
                    ->label('Vị trí')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'bac' => 'Miền Bắc',
                        'trung' => 'Miền Trung',
                        'nam' => 'Miền Nam',
                        default => $state,
                    }),
                TextColumn::make('construction_status') // Cột tiến độ mới
                ->label('Tiến độ')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'dang_thi_cong' => 'warning', // Màu vàng cam
                        'hoan_thanh' => 'success',    // Màu xanh lá
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'dang_thi_cong' => 'Đang thi công',
                        'hoan_thanh' => 'Đã hoàn thành',
                        default => $state,
                    }),
                TextColumn::make('status')
                    ->label('Trạng thái')
                    ->badge()
                    ->color(fn(bool $state): string => match ($state) {
                        true => 'success',
                        false => 'danger',
                    })
                    ->formatStateUsing(fn(bool $state): string => match ($state) {
                        true => 'Đang hiển thị',
                        false => 'Đang ẩn',
                    }),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->label('Lọc theo Lĩnh vực'),
                SelectFilter::make('location')
                    ->options([
                        'bac'   => 'Miền Bắc',
                        'trung' => 'Miền Trung',
                        'nam'   => 'Miền Nam',
                    ])
                    ->label('Lọc theo Vị trí'),
            ])
            ->actions([
                EditAction::make()
                    ->iconButton()
                    ->tooltip('Sửa dự án'),
                DeleteAction::make()
                    ->iconButton()
                    ->tooltip('Xóa dự án'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

}
