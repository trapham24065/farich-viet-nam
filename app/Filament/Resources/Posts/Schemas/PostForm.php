<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Nội dung chính')
                    ->schema([
                        TextInput::make('title')
                            ->label('Tiêu đề tin tức')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn($set, $state) => $set('slug', \Str::slug($state))),

                        TextInput::make('slug')->required()->unique(ignoreRecord: true),

                        Select::make('news_category_id') // Nhớ là đã sửa thành news_category_id nhé
                        ->label('Danh mục tin tức')
                            ->relationship('category', 'name')
                            ->required()
                            ->createOptionForm([

                                TextInput::make('name')
                                    ->label('Tên danh mục')
                                    ->required()
                                    ->live(onBlur: true) // Lắng nghe khi nhập xong
                                    ->afterStateUpdated(
                                        fn(Set $set, $state) => $set(
                                            'slug',
                                            Str::slug($state)
                                        )
                                    ),

                                TextInput::make('slug')
                                    ->required(),

                            ]),

                        Textarea::make('excerpt')
                            ->label('Tóm tắt (Hiện ở danh sách)')
                            ->rows(3)
                            ->columnSpanFull(),

                        RichEditor::make('content')
                            ->label('Nội dung chi tiết')
                            ->toolbarButtons([
                                'attachFiles',
                                'blockquote',
                                'bold',
                                'bulletList',
                                'codeBlock',
                                'h2',
                                'h3',
                                'italic',
                                'link',
                                'orderedList',
                                'redo',
                                'strike',
                                'underline',
                                'undo',
                            ])
                            ->fileAttachmentsDirectory(
                                'posts/images-content'
                            )
                            ->fileAttachmentsVisibility('public')
                            ->columnSpanFull(),
                    ])->columnSpan(2),

                Section::make('Cấu hình')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Ảnh đại diện')
                            ->image()
                            ->disk('public')
                            ->directory('posts'),

                        DatePicker::make('published_at')
                            ->label('Ngày đăng')
                            ->default(now()),

                        Toggle::make('is_active')->label('Hiển thị')->default(true),
                    ])->columnSpan(1),
            ])->columns(3);
    }

}
