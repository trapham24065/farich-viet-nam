<?php

namespace App\Filament\Resources\Recruitments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class RecruitmentsTable
{

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Vị trí')->searchable()->weight('bold'),
                TextColumn::make('quantity')->label('Số lượng')->alignCenter(),
                TextColumn::make('deadline')->label('Hạn nộp')->date('d/m/Y')->sortable(),
                TextColumn::make('salary')->label('Lương'),
                ToggleColumn::make('is_active')->label('Hiển thị'),
            ])
            ->defaultSort('deadline', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

}
