<?php

namespace App\Filament\Resources\Contacts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ContactsTable
{

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Người gửi')
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('phone')
                    ->label('SĐT'),

                TextColumn::make('title')
                    ->label('Tiêu đề')
                    ->limit(30),

                ToggleColumn::make('is_read')
                    ->label('Đã xử lý'), // Nút gạt để đánh dấu đã đọc xong

                TextColumn::make('created_at')
                    ->label('Ngày gửi')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc') // Tin mới nhất lên đầu
            ->actions([
                ViewAction::make()
                    ->iconButton()
                    ->tooltip('Xem chi tiết'),
                DeleteAction::make()
                    ->iconButton()
                    ->tooltip('Xóa '),
            ]);
    }

}
