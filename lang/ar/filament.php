<?php

return [
    'actions' => [
        'attach' => 'إرفاق',
        'attach_and_attach_another' => 'إرفاق وإرفاق آخر',
        'attach_another' => 'إرفاق آخر',
        'cancel' => 'إلغاء',
        'close' => 'إغلاق',
        'create' => 'إنشاء',
        'create_and_create_another' => 'إنشاء وإنشاء آخر',
        'create_another' => 'إنشاء آخر',
        'delete' => 'حذف',
        'detach' => 'فصل',
        'dissociate' => 'فك الارتباط',
        'edit' => 'تعديل',
        'export' => 'تصدير',
        'filter' => 'تصفية',
        'force_delete' => 'حذف نهائي',
        'import' => 'استيراد',
        'open_actions' => 'فتح الإجراءات',
        'replicate' => 'نسخ',
        'reset_table_columns' => 'إعادة تعيين الأعمدة',
        'restore' => 'استعادة',
        'save' => 'حفظ',
        'save_changes' => 'حفظ التغييرات',
        'search' => 'بحث',
        'submit' => 'إرسال',
        'toggle_columns' => 'تبديل الأعمدة',
        'toggle_dropdown' => 'تبديل القائمة المنسدلة',
        'toggle_table_columns' => 'تبديل أعمدة الجدول',
        'view' => 'عرض',
    ],

    'bulk_actions' => [
        'delete' => [
            'label' => 'حذف المحدد',
            'confirm' => [
                'title' => 'حذف {count} محدد؟',
                'body' => 'هل أنت متأكد من حذف {count} محدد؟',
            ],
        ],
        'restore' => [
            'label' => 'استعادة المحدد',
        ],
        'force_delete' => [
            'label' => 'حذف نهائي للمحدد',
        ],
    ],

    'components' => [
        'key_value' => [
            'add_row' => 'إضافة صف',
        ],
        'repeater' => [
            'add' => 'إضافة',
            'add_between' => 'إضافة بين',
            'delete' => 'حذف',
            'move_down' => 'تحريك لأسفل',
            'move_up' => 'تحريك لأعلى',
            'replicate' => 'نسخ',
        ],
        'rich_editor' => [
            'attach_files' => 'إرفاق ملفات',
            'bold' => 'عريض',
            'bullet_list' => 'قائمة نقطية',
            'code' => 'كود',
            'heading' => 'عنوان',
            'italic' => 'مائل',
            'link' => 'رابط',
            'ordered_list' => 'قائمة مرقمة',
            'redo' => 'إعادة',
            'remove_link' => 'إزالة الرابط',
            'strike' => 'يتوسطه خط',
            'undo' => 'تراجع',
        ],
        'select' => [
            'no_results' => 'لا توجد نتائج',
            'placeholder' => 'اختر خياراً',
            'search_prompt' => 'ابدأ الكتابة للبحث...',
        ],
        'tags_input' => [
            'placeholder' => 'وسم جديد',
        ],
        'toggle_button_group' => [
            'select_option' => 'اختر',
        ],
    ],

    'navigation' => [
        'groups' => [
            'settings' => 'الإعدادات',
        ],
        'user_menu' => [
            'profile' => 'الملف الشخصي',
            'logout' => 'تسجيل الخروج',
        ],
    ],

    'pages' => [
        'auth' => [
            'login' => [
                'title' => 'تسجيل الدخول',
                'heading' => 'سجل دخول إلى حسابك',
                'fields' => [
                    'email' => 'البريد الإلكتروني',
                    'password' => 'كلمة المرور',
                    'remember' => 'تذكرني',
                ],
                'buttons' => [
                    'submit' => 'تسجيل الدخول',
                ],
                'messages' => [
                    'failed' => 'بيانات الاعتماد هذه غير صحيحة.',
                    'throttled' => 'محاولات تسجيل دخول كثيرة جداً. يرجى المحاولة مرة أخرى بعد {seconds} ثانية.',
                ],
            ],
        ],
    ],

    'resources' => [
        'pages' => [
            'create_record' => [
                'title' => 'إنشاء :label',
            ],
            'edit_record' => [
                'title' => 'تعديل :label',
            ],
            'list_records' => [
                'title' => ':label',
            ],
            'view_record' => [
                'title' => 'عرض :label',
            ],
        ],
        'relation_managers' => [
            'attach' => 'إرفاق',
            'attach_and_attach_another' => 'إرفاق وإرفاق آخر',
            'attach_another' => 'إرفاق آخر',
            'create' => 'إنشاء',
            'create_and_create_another' => 'إنشاء وإنشاء آخر',
            'create_another' => 'إنشاء آخر',
            'delete' => 'حذف',
            'detach' => 'فصل',
            'dissociate' => 'فك الارتباط',
            'edit' => 'تعديل',
            'view' => 'عرض',
        ],
    ],

    'tables' => [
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
            'open_bulk_actions' => 'فتح الإجراءات الجماعية',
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
                'more_items' => 'و {count} آخرين',
            ],
        ],
        'empty' => [
            'heading' => 'لا توجد :model',
            'description' => 'أنشئ :model للبدء.',
        ],
        'filters' => [
            'actions' => [
                'remove' => 'إزالة',
                'remove_all' => 'إزالة الكل',
                'reset' => 'إعادة تعيين',
            ],
            'heading' => 'تصفية',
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
            'previous' => 'السابق',
            'records_per_page' => ':count لكل صفحة',
            'showing' => 'عرض :first إلى :last من :total نتيجة',
        ],
        'reorder_indicator' => 'اسحب وأفلت السجلات لإعادة ترتيبها.',
        'search' => [
            'indicator' => 'بحث',
            'placeholder' => 'بحث...',
        ],
        'toggle_columns' => [
            'heading' => 'الأعمدة',
        ],
    ],

    'widgets' => [
        'account' => [
            'heading' => 'مرحباً، :name',
        ],
        'chart' => [
            'loading' => 'جاري التحميل...',
        ],
        'stats_overview' => [
            'loading' => 'جاري التحميل...',
        ],
    ],

    'notifications' => [
        'created' => [
            'title' => 'تم الإنشاء',
        ],
        'deleted' => [
            'title' => 'تم الحذف',
        ],
        'restored' => [
            'title' => 'تمت الاستعادة',
        ],
        'saved' => [
            'title' => 'تم الحفظ',
        ],
        'updated' => [
            'title' => 'تم التحديث',
        ],
    ],
];
