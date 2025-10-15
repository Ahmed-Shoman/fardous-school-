<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdminResource\Pages;
use App\Models\Admin;
use App\Models\Stage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class AdminResource extends Resource
{
    protected static ?string $model = Admin::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $navigationLabel = 'مديري النظام';
    protected static ?string $modelLabel = 'مدير';
    protected static ?string $pluralModelLabel = 'مديري النظام';
    protected static ?int $navigationSort = 4;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('البيانات الأساسية')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('الاسم')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->label('البريد الإلكتروني')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Forms\Components\TextInput::make('mobile')
                            ->label('رقم الجوال')
                            ->tel()
                            ->maxLength(255),

                        Forms\Components\FileUpload::make('image')
                            ->label('الصورة')
                            ->image()
                            ->directory('admins')
                            ->imageEditor()
                            ->circleCropper(),

                        Forms\Components\Radio::make('role')
                            ->label('الدور')
                            ->options([
                                'stage_admin' => 'مسؤول عن مرحلة',
                                'super_admin' => 'مسؤول عام',
                            ])
                            ->required()
                            ->default('stage_admin')
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                if ($state === 'super_admin') {
                                    $set('stage_id', null);
                                }
                            }),

                        Forms\Components\Select::make('stage_id')
                            ->label('المرحلة')
                            ->options(Stage::pluck('stage_name', 'id')->toArray())
                            ->required(fn (Forms\Get $get): bool => $get('role') === 'stage_admin')
                            ->visible(fn (Forms\Get $get): bool => $get('role') === 'stage_admin')
                            ->searchable()
                            ->preload(),

                        Forms\Components\Toggle::make('is_active')
                            ->label('نشط')
                            ->default(true)
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('كلمة المرور')
                    ->schema([
                        Forms\Components\TextInput::make('password')
                            ->label('كلمة المرور')
                            ->password()
                            ->required(fn (string $context): bool => $context === 'create')
                            ->dehydrated(fn ($state) => filled($state))
                            ->revealable()
                            ->maxLength(255),
                    ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('البيانات الشخصية')
                    ->schema([
                        Infolists\Components\ImageEntry::make('image')
                            ->label('الصورة')
                            ->circular()
                            ->defaultImageUrl(url('/images/default-avatar.png'))
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('name')
                            ->label('الاسم')
                            ->icon('heroicon-o-user')
                            ->size('lg')
                            ->weight('bold'),

                        Infolists\Components\TextEntry::make('email')
                            ->label('البريد الإلكتروني')
                            ->icon('heroicon-o-envelope')
                            ->copyable()
                            ->color('primary'),

                        Infolists\Components\TextEntry::make('mobile')
                            ->label('رقم الجوال')
                            ->icon('heroicon-o-phone')
                            ->copyable()
                            ->placeholder('غير محدد'),

                        Infolists\Components\TextEntry::make('role')
                            ->label('الدور')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'super_admin' => 'danger',
                                'stage_admin' => 'success',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'super_admin' => 'مسؤول عام',
                                'stage_admin' => 'مسؤول عن مرحلة',
                                default => $state,
                            }),

                        Infolists\Components\TextEntry::make('stage.stage_name')
                            ->label('المرحلة المسؤول عنها')
                            ->badge()
                            ->color('info')
                            ->icon('heroicon-o-academic-cap')
                            ->placeholder('مسؤول عام')
                            ->visible(fn ($record): bool => $record->role === 'stage_admin'),

                        Infolists\Components\IconEntry::make('is_active')
                            ->label('الحالة')
                            ->boolean()
                            ->trueIcon('heroicon-o-check-circle')
                            ->falseIcon('heroicon-o-x-circle')
                            ->trueColor('success')
                            ->falseColor('danger'),
                    ])->columns(2),

                Infolists\Components\Section::make('معلومات النظام')
                    ->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('تاريخ الإنشاء')
                            ->dateTime('d/m/Y - h:i A')
                            ->icon('heroicon-o-calendar'),

                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('آخر تحديث')
                            ->dateTime('d/m/Y - h:i A')
                            ->icon('heroicon-o-clock'),
                    ])->columns(2)
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('الصورة')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('البريد')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('mobile')
                    ->label('الجوال')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('role')
                    ->label('الدور')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'super_admin' => 'danger',
                        'stage_admin' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'super_admin' => 'مسؤول عام',
                        'stage_admin' => 'مسؤول عن مرحلة',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('stage.stage_name')
                    ->label('المرحلة')
                    ->badge()
                    ->color('info')
                    ->placeholder('-')
                    ->toggleable(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('نشط')
                    ->onColor('success')
                    ->offColor('danger'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->label('الدور')
                    ->options([
                        'stage_admin' => 'مسؤول عن مرحلة',
                        'super_admin' => 'مسؤول عام',
                    ]),

                Tables\Filters\SelectFilter::make('stage_id')
                    ->label('المرحلة')
                    ->relationship('stage', 'stage_name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('الحالة')
                    ->placeholder('الكل')
                    ->trueLabel('نشط')
                    ->falseLabel('غير نشط'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('عرض')
                    ->modalHeading('عرض بيانات المدير'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAdmins::route('/'),
            'create' => Pages\CreateAdmin::route('/create'),
            'edit' => Pages\EditAdmin::route('/{record}/edit'),
        ];
    }
}
