<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Illuminate\Support\Str;

class ProjectForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Thông tin chung')
                    ->schema([
                        TextInput::make('name')
                            ->label('Tên dự án')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),

                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->validationMessages([
                                'unique' => 'Dự án này đã tồn tại.',
                            ]),

                        Select::make('category_id')
                            ->label('Lĩnh vực')
                            ->relationship('category', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))
                                    ),

                                TextInput::make('slug')
                                    ->required()
                                    ->unique('categories', 'slug')
                                    ->validationMessages([
                                        'unique' => 'Slug danh mục này đã tồn tại.',
                                    ]),
                            ]),

                        RichEditor::make('content')
                            ->label('Nội dung')
                            ->columnSpanFull(),
                    ])->columns(2),

                // Cột phải
                Section::make('Cấu hình')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Ảnh đại diện')
                            ->image()
                            ->disk('public')
                            ->directory('projects')
                            ->visibility('public')
                            ->required(),
                        FileUpload::make('gallery')
                            ->label('Thư viện ảnh dự án')
                            ->image()
                            ->disk('public')
                            ->directory('projects/gallery')
                            ->visibility('public')
                            ->multiple()
                            ->reorderable()
                            ->columnSpanFull(),
                        TextInput::make('year')
                            ->label('Năm')
                            ->numeric()
                            ->default(date('Y'))
                            ->required(),

                        Select::make('location')
                            ->label('Vị trí')
                            ->options([
                                'bac'   => 'Miền Bắc',
                                'trung' => 'Miền Trung',
                                'nam'   => 'Miền Nam',
                            ])
                            ->required(),
                        Select::make('construction_status')
                            ->label('Tiến độ dự án')
                            ->options([
                                'dang_thi_cong' => 'Đang thi công',
                                'hoan_thanh'    => 'Đã hoàn thành',
                            ])
                            ->required(),
                        Toggle::make('is_hot')
                            ->label('Là dự án tiêu biểu')
                            ->helperText('Bật để hiển thị ở sidebar trang Giới thiệu')
                            ->onColor('warning'),
                        Toggle::make('status')
                            ->label('Hiển thị dự án')
                            ->onColor('success')
                            ->offColor('danger')
                            ->default(true),
                    ])->columns(1),
            ]);
    }

}
