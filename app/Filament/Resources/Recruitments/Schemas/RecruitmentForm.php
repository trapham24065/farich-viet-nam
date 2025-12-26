<?php

namespace App\Filament\Resources\Recruitments\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class RecruitmentForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Thông tin chung')
                    ->schema([
                        TextInput::make('title')->label('Vị trí tuyển dụng')->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(
                                fn(Set $set, ?string $state) => $set('slug', Str::slug($state))
                            ),

                        TextInput::make('slug')->unique(ignoreRecord: true)
                            ->required()
                            ->validationMessages([
                                'unique' => 'Vị trí tuyển dụng này đã tồn tại.',
                            ]),
                        TextInput::make('quantity')->label('Số lượng')->numeric()->default(1),
                        DatePicker::make('deadline')->label('Hạn nộp hồ sơ')->required(),
                        TextInput::make('salary')->label('Mức lương')->placeholder('VD: Thỏa thuận'),
                        TextInput::make('location')->label('Địa điểm'),
                    ])->columns(2),
                Section::make()
                    ->schema([
                        RichEditor::make('content')
                            ->label('Mô tả công việc (JD)')
                            ->columnSpanFull(),
                    ])->columns(2),
                Toggle::make('is_active')->label('Đang tuyển dụng')->default(true),
            ]);
    }

}
