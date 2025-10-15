<?php

return [
    'actions' => [
        'attach' => 'إرفاق',
        'create' => 'إنشاء',
        'delete' => 'حذف',
        'detach' => 'فصل',
        'dissociate' => 'فك الارتباط',
        'edit' => 'تعديل',
        'export' => 'تصدير',
        'filter' => 'تصفية',
        'force_delete' => 'حذف نهائي',
        'import' => 'استيراد',
        'open_bulk_actions' => 'الإجراءات الجماعية',
        'replicate' => 'نسخ',
        'restore' => 'استعادة',
        'toggle_columns' => 'تبديل الأعمدة',
        'view' => 'عرض',
    ],

    'bulk_actions' => [
        'delete' => [
            'label' => 'حذف المحدد',
        ],
        'force_delete' => [
            'label' => 'حذف نهائي للمحدد',
        ],
        'restore' => [
            'label' => 'استعادة المحدد',
        ],
    ],

    'columns' => [
        'text' => [
            'more_items' => 'و :count آخرين',
        ],
    ],

    'empty' => [
        'heading' => 'لا توجد نتائج',
        'description' => 'لا توجد بيانات لعرضها حالياً.',
    ],

    'filters' => [
        'actions' => [
            'apply' => 'تطبيق الفلاتر',
            'remove' => 'إزالة الفلتر',
            'remove_all' => 'إزالة جميع الفلاتر',
            'reset' => 'إعادة تعيين',
        ],
        'heading' => 'الفلاتر',
        'indicator' => 'فلاتر نشطة',
        'multi_select' => [
            'placeholder' => 'الكل',
        ],
        'select' => [
            'placeholder' => 'الكل',
        ],
        'trashed' => [
            'label' => 'السجلات المحذوفة',
            'only_trashed' => 'المحذوفة فقط',
            'with_trashed' => 'مع المحذوفة',
            'without_trashed' => 'بدون المحذوفة',
        ],
    ],

    'pagination' => [
        'go_to_page' => 'اذهب إلى الصفحة :page',
        'label' => 'التنقل في الصفحات',
        'next' => 'التالي',
        'overview' => 'عرض :first إلى :last من :total',
        'previous' => 'السابق',
        'records_per_page' => ':count لكل صفحة',
        'showing' => 'عرض :first إلى :last من :total نتيجة',
    ],

    'reorder_indicator' => 'اسحب وأفلت السجلات لإعادة ترتيبها.',

    'search' => [
        'indicator' => 'بحث',
        'placeholder' => 'بحث',
    ],

    'selection_indicator' => [
        'selected_count' => 'تم تحديد :count',
        'select_all' => 'تحديد الكل ({count})',
        'deselect_all' => 'إلغاء التحديد',
    ],

    'toggle_columns' => [
        'heading' => 'الأعمدة',
    ],
];
