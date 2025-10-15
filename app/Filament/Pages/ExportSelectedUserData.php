<?php

namespace App\Filament\Pages;

use Filament\Forms;
use Filament\Pages\Page;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Notifications\Notification;
use App\Exports\DynamicUsersExport;
use App\Models\User;

class ExportSelectedUserData extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-arrow-down';
    protected static ?string $navigationLabel = 'تصدير بيانات محددة';
    protected static ?string $title = 'تصدير بيانات محددة من الطلاب';
    protected static string $view = 'filament.pages.export-selected-user-data';
    protected static ?int $navigationSort = 9;

    public static function getNavigationBadge(): ?string
    {
        return (string) User::count();
    }

    public ?string $filterType = 'all';
    public ?int $stage_id = null;
    public ?int $grade_id = null;
    public ?int $classroom_id = null;
    public ?array $selectedColumns = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\Section::make('الخطوة الأولى: اختيار نطاق التصدير')
                ->description('حدد المرحلة أو الصف أو الفصل أو المدرسة كاملة')
                ->schema([
                    Forms\Components\Radio::make('filterType')
                        ->label('نطاق التصدير')
                        ->options([
                            'all' => 'المدرسة كاملة (جميع الطلاب)',
                            'stage' => 'حسب المرحلة',
                            'grade' => 'حسب الصف',
                            'classroom' => 'حسب الفصل',
                        ])
                        ->default('all')
                        ->reactive()
                        ->required()
                        ->inline(),
                    
                    Forms\Components\Select::make('stage_id')
                        ->label('المرحلة')
                        ->options(\App\Models\Stage::pluck('stage_name', 'id'))
                        ->visible(fn ($get) => in_array($get('filterType'), ['stage', 'grade', 'classroom']))
                        ->reactive()
                        ->afterStateUpdated(fn ($set) => $set('grade_id', null))
                        ->required(fn ($get) => in_array($get('filterType'), ['stage', 'grade', 'classroom'])),
                    
                    Forms\Components\Select::make('grade_id')
                        ->label('الصف')
                        ->options(function ($get) {
                            $stageId = $get('stage_id');
                            if (!$stageId) return [];
                            return \App\Models\Grade::where('stage_id', $stageId)
                                ->pluck('grade_name', 'id');
                        })
                        ->visible(fn ($get) => in_array($get('filterType'), ['grade', 'classroom']))
                        ->reactive()
                        ->afterStateUpdated(fn ($set) => $set('classroom_id', null))
                        ->required(fn ($get) => in_array($get('filterType'), ['grade', 'classroom'])),
                    
                    Forms\Components\Select::make('classroom_id')
                        ->label('الفصل')
                        ->options(function ($get) {
                            $gradeId = $get('grade_id');
                            if (!$gradeId) return [];
                            return \App\Models\Classroom::where('grade_id', $gradeId)
                                ->pluck('name', 'id');
                        })
                        ->visible(fn ($get) => $get('filterType') === 'classroom')
                        ->required(fn ($get) => $get('filterType') === 'classroom'),
                ])
                ->collapsed(false),

            Forms\Components\Section::make('الخطوة الثانية: اختيار الأعمدة')
                ->description('حدد البيانات التي تريد تصديرها في ملف Excel')
                ->schema([
                    Forms\Components\CheckboxList::make('selectedColumns')
                        ->label('الخانات (الأعمدة)')
                        ->options([
                            'id' => 'الرقم التعريفي',
                            'code' => 'كود الطالب',
                            'name' => 'اسم الطالب',
                            'email' => 'البريد الإلكتروني',
                            'phone' => 'رقم الهاتف',
                            'national_id' => 'الرقم القومي',
                            'stage' => 'المرحلة الدراسية',
                            'grade' => 'الصف الدراسي',
                            'classroom' => 'الفصل',
                            'birth_date' => 'تاريخ الميلاد',
                            'religion' => 'الديانة',
                            'gender' => 'النوع',
                            'governorate' => 'المحافظة',
                            'district' => 'المنطقة',
                            'address' => 'العنوان',
                            'father_name' => 'اسم الأب',
                            'father_phone' => 'هاتف الأب',
                            'father_national_id' => 'رقم قومي الأب',
                            'mother_name' => 'اسم الأم',
                            'mother_phone' => 'هاتف الأم',
                            'mother_national_id' => 'رقم قومي الأم',
                            'guardian_name' => 'اسم ولي الأمر',
                            'guardian_phone' => 'هاتف ولي الأمر',
                            'guardian_relation' => 'صلة القرابة',
                            'school_fees' => 'الرسوم الدراسية',
                            'payment_date' => 'تاريخ السداد',
                            'status' => 'حالة القيد',
                        ])
                        ->columns(3)
                        ->bulkToggleable()
                        ->required()
                        ->helperText('اختر الأعمدة التي ترغب بتضمينها في التقرير'),
                ])
                ->collapsed(false),
        ];
    }

    public function export()
    {
        $data = $this->form->getState();
        $columns = $data['selectedColumns'] ?? [];

        if (empty($columns)) {
            Notification::make()
                ->title('⚠️ لم يتم اختيار أي خانات')
                ->body('يرجى تحديد الأعمدة التي ترغب بتصديرها.')
                ->warning()
                ->send();
            return;
        }

        $query = User::query();
        
        $filterType = $data['filterType'] ?? 'all';
        
        switch ($filterType) {
            case 'stage':
                if (empty($data['stage_id'])) {
                    Notification::make()
                        ->title(' لم يتم اختيار المرحلة')
                        ->warning()
                        ->send();
                    return;
                }
                $query->where('stage_id', $data['stage_id']);
                break;
                
            case 'grade':
                if (empty($data['grade_id'])) {
                    Notification::make()
                        ->title(' لم يتم اختيار الصف')
                        ->warning()
                        ->send();
                    return;
                }
                $query->where('grade_id', $data['grade_id']);
                break;
                
            case 'classroom':
                if (empty($data['classroom_id'])) {
                    Notification::make()
                        ->title(' لم يتم اختيار الفصل')
                        ->warning()
                        ->send();
                    return;
                }
                $query->where('classroom_id', $data['classroom_id']);
                break;
                
            case 'all':
            default:
                break;
        }

        $userIds = $query->pluck('id')->toArray();
        
        if (empty($userIds)) {
            Notification::make()
                ->title(' لا يوجد طلاب')
                ->body('لا يوجد طلاب في النطاق المحدد.')
                ->warning()
                ->send();
            return;
        }

        try {
            $fileName = 'users_export_' . now()->format('Y_m_d_His') . '.xlsx';

            Notification::make()
                ->title('جاري التصدير')
                ->body('سيتم تصدير ' . count($userIds) . ' طالب')
                ->success()
                ->send();

            return Excel::download(
                new DynamicUsersExport($userIds, $columns),
                $fileName
            );
        } catch (\Throwable $e) {
            Notification::make()
                ->title('حدث خطأ أثناء التصدير')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    protected function getFormActions(): array
    {
        return [
            Forms\Components\Actions\Action::make('export')
                ->color('success')
                ->size('lg')
                ->requiresConfirmation()
                ->modalHeading('تأكيد عملية التصدير')
                ->modalDescription('سيتم تصدير البيانات التي حددتها إلى ملف Excel.')
                ->modalSubmitActionLabel('ابدأ التصدير')
                ->action('export'),
        ];
    }

    protected function getFormModel(): string
    {
        return static::class;
    }
}
