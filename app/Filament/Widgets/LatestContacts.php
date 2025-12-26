<?php

namespace App\Filament\Widgets;

use App\Models\Contact;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestContacts extends BaseWidget
{

    // Tiêu đề của bảng
    protected static ?string $heading = 'Liên hệ mới nhất từ Khách hàng';

    // Thứ tự hiển thị (Để nó nằm dưới cùng dashboard)
    protected static ?int $sort = 3;

    // Chiếm trọn chiều ngang màn hình
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
            // Lấy danh sách liên hệ, sắp xếp mới nhất lên đầu, lấy 5 cái
                Contact::query()->latest()->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Tên khách hàng')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Số điện thoại')
                    ->icon('heroicon-m-phone'),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email'),

                Tables\Columns\TextColumn::make('subject')
                    ->label('Vấn đề quan tâm')
                    ->limit(30), // Cắt ngắn nếu dài quá

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Gửi lúc')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                // Cột trạng thái (Icon: Xanh = Đã đọc, Xám = Chưa đọc)
                Tables\Columns\IconColumn::make('is_read')
                    ->label('Đã xem')
                    ->boolean(),
            ])
            ->actions([
                // Tại đây có thể thêm nút "Xem chi tiết" nếu bạn tạo Resource Contact sau này
            ])
            ->paginated(false); // Tắt phân trang cho gọn dashboard
    }

}
