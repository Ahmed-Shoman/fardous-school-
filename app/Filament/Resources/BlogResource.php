<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogResource\Pages;
use App\Models\Blog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class BlogResource extends Resource
{
    protected static ?string $model = Blog::class;

    protected static ?string $pluralModelLabel = 'المقالات';
    protected static ?string $navigationGroup = 'المحتوى';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make(' البيانات الأساسية')
                ->description('أدخل عنوان ومحتوى المقال.')
                ->schema([
                    TextInput::make('title')
                        ->label('عنوان المقال')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn($state, callable $set) => $set('slug', Str::slug($state))),

                    Forms\Components\Hidden::make('slug')
                        ->default(fn($get) => Str::slug($get('title') ?? '')),

                    Forms\Components\RichEditor::make('description')
                        ->label('المحتوى')
                        ->required()
                        ->columnSpanFull(),
                ])
                ->icon('heroicon-o-pencil-square'),


            Forms\Components\Section::make(' المرفقات')
                ->description('أضف الصورة المصغرة وصور إضافية للمقال.')
                ->schema([
                    Forms\Components\FileUpload::make('thumbnail')
                        ->label('الصورة المصغرة')
                        ->image()
                        ->directory('blogs/thumbnails')
                        ->preserveFilenames()
                        ->maxSize(2048),

                    Forms\Components\FileUpload::make('images')
                        ->label('صور إضافية')
                        ->image()
                        ->multiple()
                        ->directory('blogs/images')
                        ->preserveFilenames()
                        ->maxSize(2048)
                        ->reorderable()
                        ->maxFiles(5),
                ])
                ->icon('heroicon-o-photo')
                ->columns(2),

            Forms\Components\Section::make(' الإعدادات')
                ->description('تحكم في حالة المقال والنشر.')
                ->schema([
                    Forms\Components\Select::make('status')
                        ->label('الحالة')
                        ->options([
                            'draft' => 'مسودة',
                            'published' => 'منشور',
                            'archived' => 'مؤرشف',
                        ])
                        ->default('draft')
                        ->required(),

                    Forms\Components\Toggle::make('is_active')
                        ->label('نشط')
                        ->default(true),

                    DateTimePicker::make('published_at')
                        ->label('تاريخ النشر')
                        ->default(now()),
                ])
                ->columns(3)
                ->icon('heroicon-o-cog-6-tooth'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('الصورة')
                    ->circular(),

                Tables\Columns\TextColumn::make('title')
                    ->label('العنوان')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'draft' => 'secondary',
                        'published' => 'success',
                        'archived' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'draft' => 'مسودة',
                        'published' => 'منشور',
                        'archived' => 'مؤرشف',
                        default => $state,
                    }),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('نشط')
                    ->boolean(),

                Tables\Columns\TextColumn::make('published_at')
                    ->label('تاريخ النشر')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        'draft' => 'مسودة',
                        'published' => 'منشور',
                        'archived' => 'مؤرشف',
                    ])
                    ->placeholder('الكل'),

                TernaryFilter::make('is_active')
                    ->label('نشط')
                    ->placeholder('الكل')
                    ->trueLabel('نعم')
                    ->falseLabel('لا')
                    ->queries(
                        true: fn(Builder $q) => $q->where('is_active', true),
                        false: fn(Builder $q) => $q->where('is_active', false),
                        blank: fn(Builder $q) => $q
                    ),

                TernaryFilter::make('has_thumbnail')
                    ->label('يحتوي على صورة')
                    ->placeholder('الكل')
                    ->trueLabel('نعم')
                    ->falseLabel('لا')
                    ->queries(
                        true: fn(Builder $q) => $q->whereNotNull('thumbnail'),
                        false: fn(Builder $q) => $q->whereNull('thumbnail'),
                        blank: fn(Builder $q) => $q
                    ),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListBlogs::route('/'),
            'create' => Pages\CreateBlog::route('/create'),
            'view'   => Pages\ViewBlog::route('/{record}'),
            'edit'   => Pages\EditBlog::route('/{record}/edit'),
        ];
    }
}
