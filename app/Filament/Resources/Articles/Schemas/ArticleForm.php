<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('title')
                ->label('Judul')
                ->required(),

            TextInput::make('slug')
                ->required(),

            Textarea::make('excerpt')
                ->label('Ringkasan'),

            // ✅ INI YANG PENTING
            FileUpload::make('featured_image')
                ->label('Gambar Wisata')
                ->image()
                ->disk('public')
                ->directory('articles')
                ->imagePreviewHeight('200')
                ->required(),

            RichEditor::make('content')
                ->label('Konten'),

            Select::make('status')
                ->options([
                    'draft' => 'Draft',
                    'published' => 'Published',
                ])
                ->required(),
        ]);
    }
}
