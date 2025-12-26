<?php

namespace App\Filament\Resources\SystemSettings\Pages;

use App\Filament\Resources\SystemSettings\SystemSettingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use App\Models\SystemSetting;

class ListSystemSettings extends ListRecords
{

    protected static string $resource = SystemSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tạo cấu hình')
                // Chỉ hiện nút này khi chưa có bản ghi nào trong bảng
                ->visible(fn() => SystemSetting::count() === 0),
        ];
    }

}
