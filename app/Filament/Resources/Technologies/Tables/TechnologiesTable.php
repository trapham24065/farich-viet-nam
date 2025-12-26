<?php

namespace App\Filament\Resources\Technologies\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class TechnologiesTable
{

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->disk('public')->label('Ảnh'),
                TextColumn::make('name')->label('Tên công nghệ')->searchable()->sortable(),
                ToggleColumn::make('is_active')->label('Hiển thị'),
                TextColumn::make('created_at')->dateTime('d/m/Y')->label('Ngày tạo'),
            ])
            ->defaultSort('sort_order', 'asc') // Mặc định sắp xếp theo thứ tự kéo thả
            ->reorderable('sort_order')
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

}
