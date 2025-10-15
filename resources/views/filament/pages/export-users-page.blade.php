<x-filament-panels::page>
    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold mb-4">تعليمات التصدير</h2>
            <ul class="list-disc list-inside space-y-2 text-gray-600 dark:text-gray-400">
                <li>حدد الطلاب المراد تصدير بياناتهم باستخدام الـ Checkboxes</li>
                <li>اضغط على زر "تصدير المحددين" في أسفل الجدول</li>
                <li>سيتم تحميل ملف Excel يحتوي على جميع بيانات الطلاب المحددين</li>
                <li>يمكنك استخدام الفلاتر لتسهيل البحث عن الطلاب</li>
            </ul>
        </div>

        {{ $this->table }}
    </div>
</x-filament-panels::page>
