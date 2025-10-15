<x-filament-panels::page>
    <div class="space-y-6">
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-semibold text-blue-900 dark:text-blue-100 mb-1">
                        كيفية الاستخدام
                    </h3>
                    <ul class="text-sm text-blue-800 dark:text-blue-200 space-y-1 list-disc list-inside">
                        <li><strong>الخطوة 1:</strong> حدد الطلاب المراد تصدير بياناتهم</li>
                        <li><strong>الخطوة 2:</strong> حدد الخانات (الأعمدة) التي تريد تصديرها</li>
                        <li>يمكنك تحديد أو إلغاء تحديد الكل باستخدام الزر في الأعلى</li>
                        <li>اضغط على زر "تنفيذ التصدير" لتحميل ملف Excel</li>
                    </ul>
                </div>
            </div>
        </div>

        <form wire:submit.prevent="export">
            {{ $this->form }}
            
            <div class="mt-6">
                <x-filament::button
                    type="submit"
                    color="success"
                    icon="heroicon-o-arrow-down-tray"
                    size="lg"
                >
                    📤 تنفيذ التصدير
                </x-filament::button>
            </div>
        </form>
    </div>
</x-filament-panels::page>
