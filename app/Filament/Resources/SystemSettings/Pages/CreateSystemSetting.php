<?php

namespace App\Filament\Resources\SystemSettings\Pages;

use App\Filament\Resources\SystemSettings\SystemSettingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSystemSetting extends CreateRecord
{

    protected static string $resource = SystemSettingResource::class;

    protected function beforeFill(): void
    {
        // Nếu đã có dữ liệu thì đá về trang danh sách ngay
        if (\App\Models\SystemSetting::count() > 0) {
            $this->redirect($this->getResource()::getUrl('index'));
        }
    }

    public function mount(): void
    {
        if (\App\Models\SystemSetting::count() > 0) {
            // Thông báo và chuyển hướng
            session()->flash('danger', 'Hệ thống chỉ cho phép 1 bộ cấu hình duy nhất.');
            $this->redirect($this->getResource()::getUrl('index'));
            return;
        }

        parent::mount();
    }

}
