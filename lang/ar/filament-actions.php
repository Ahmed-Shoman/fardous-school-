<?php

return [
    'actions' => [
        'attach' => 'إرفاق',
        'attach_and_attach_another' => 'إرفاق وإرفاق آخر',
        'attach_another' => 'إرفاق آخر',
        'cancel' => 'إلغاء',
        'close' => 'إغلاق',
        'confirm' => 'تأكيد',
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

    'modal' => [
        'actions' => [
            'cancel' => 'إلغاء',
            'close' => 'إغلاق',
            'confirm' => 'تأكيد',
        ],
        'heading' => 'تأكيد',
        'requires_confirmation_subheading' => 'هل أنت متأكد من أنك تريد القيام بهذا الإجراء؟',
    ],

    'delete' => [
        'single' => [
            'label' => 'حذف',
            'modal' => [
                'heading' => 'حذف :label',
                'description' => 'هل أنت متأكد من أنك تريد حذف هذا السجل؟',
                'actions' => [
                    'delete' => 'حذف',
                    'cancel' => 'إلغاء',
                ],
            ],
            'notifications' => [
                'deleted' => [
                    'title' => 'تم الحذف',
                ],
            ],
        ],
        'multiple' => [
            'label' => 'حذف المحدد',
            'modal' => [
                'heading' => 'حذف :label المحدد',
                'description' => 'هل أنت متأكد من أنك تريد حذف السجلات المحددة؟',
                'actions' => [
                    'delete' => 'حذف',
                    'cancel' => 'إلغاء',
                ],
            ],
            'notifications' => [
                'deleted' => [
                    'title' => 'تم الحذف',
                ],
            ],
        ],
    ],

    'replicate' => [
        'single' => [
            'label' => 'نسخ',
            'modal' => [
                'heading' => 'نسخ :label',
                'actions' => [
                    'replicate' => 'نسخ',
                    'cancel' => 'إلغاء',
                ],
            ],
            'notifications' => [
                'replicated' => [
                    'title' => 'تم النسخ',
                ],
            ],
        ],
    ],

    'restore' => [
        'single' => [
            'label' => 'استعادة',
            'modal' => [
                'heading' => 'استعادة :label',
                'description' => 'هل أنت متأكد من أنك تريد استعادة هذا السجل؟',
                'actions' => [
                    'restore' => 'استعادة',
                    'cancel' => 'إلغاء',
                ],
            ],
            'notifications' => [
                'restored' => [
                    'title' => 'تمت الاستعادة',
                ],
            ],
        ],
        'multiple' => [
            'label' => 'استعادة المحدد',
            'modal' => [
                'heading' => 'استعادة :label المحدد',
                'description' => 'هل أنت متأكد من أنك تريد استعادة السجلات المحددة؟',
                'actions' => [
                    'restore' => 'استعادة',
                    'cancel' => 'إلغاء',
                ],
            ],
            'notifications' => [
                'restored' => [
                    'title' => 'تمت الاستعادة',
                ],
            ],
        ],
    ],

    'force_delete' => [
        'single' => [
            'label' => 'حذف نهائي',
            'modal' => [
                'heading' => 'حذف :label نهائياً',
                'description' => 'هل أنت متأكد من أنك تريد حذف هذا السجل نهائياً؟ لا يمكن التراجع عن هذا الإجراء.',
                'actions' => [
                    'delete' => 'حذف نهائي',
                    'cancel' => 'إلغاء',
                ],
            ],
            'notifications' => [
                'deleted' => [
                    'title' => 'تم الحذف نهائياً',
                ],
            ],
        ],
        'multiple' => [
            'label' => 'حذف المحدد نهائياً',
            'modal' => [
                'heading' => 'حذف :label المحدد نهائياً',
                'description' => 'هل أنت متأكد من أنك تريد حذف السجلات المحددة نهائياً؟ لا يمكن التراجع عن هذا الإجراء.',
                'actions' => [
                    'delete' => 'حذف نهائي',
                    'cancel' => 'إلغاء',
                ],
            ],
            'notifications' => [
                'deleted' => [
                    'title' => 'تم الحذف نهائياً',
                ],
            ],
        ],
    ],

    'associate' => [
        'single' => [
            'label' => 'ربط',
            'modal' => [
                'heading' => 'ربط :label',
                'actions' => [
                    'associate' => 'ربط',
                    'associate_and_associate_another' => 'ربط وربط آخر',
                    'cancel' => 'إلغاء',
                ],
            ],
            'notifications' => [
                'associated' => [
                    'title' => 'تم الربط',
                ],
            ],
        ],
    ],

    'dissociate' => [
        'single' => [
            'label' => 'فك الارتباط',
            'modal' => [
                'heading' => 'فك ارتباط :label',
                'description' => 'هل أنت متأكد من أنك تريد فك ارتباط هذا السجل؟',
                'actions' => [
                    'dissociate' => 'فك الارتباط',
                    'cancel' => 'إلغاء',
                ],
            ],
            'notifications' => [
                'dissociated' => [
                    'title' => 'تم فك الارتباط',
                ],
            ],
        ],
        'multiple' => [
            'label' => 'فك ارتباط المحدد',
            'modal' => [
                'heading' => 'فك ارتباط :label المحدد',
                'description' => 'هل أنت متأكد من أنك تريد فك ارتباط السجلات المحددة؟',
                'actions' => [
                    'dissociate' => 'فك الارتباط',
                    'cancel' => 'إلغاء',
                ],
            ],
            'notifications' => [
                'dissociated' => [
                    'title' => 'تم فك الارتباط',
                ],
            ],
        ],
    ],

    'attach' => [
        'single' => [
            'label' => 'إرفاق',
            'modal' => [
                'heading' => 'إرفاق :label',
                'actions' => [
                    'attach' => 'إرفاق',
                    'attach_and_attach_another' => 'إرفاق وإرفاق آخر',
                    'cancel' => 'إلغاء',
                ],
            ],
            'notifications' => [
                'attached' => [
                    'title' => 'تم الإرفاق',
                ],
            ],
        ],
    ],

    'detach' => [
        'single' => [
            'label' => 'فصل',
            'modal' => [
                'heading' => 'فصل :label',
                'description' => 'هل أنت متأكد من أنك تريد فصل هذا السجل؟',
                'actions' => [
                    'detach' => 'فصل',
                    'cancel' => 'إلغاء',
                ],
            ],
            'notifications' => [
                'detached' => [
                    'title' => 'تم الفصل',
                ],
            ],
        ],
        'multiple' => [
            'label' => 'فصل المحدد',
            'modal' => [
                'heading' => 'فصل :label المحدد',
                'description' => 'هل أنت متأكد من أنك تريد فصل السجلات المحددة؟',
                'actions' => [
                    'detach' => 'فصل',
                    'cancel' => 'إلغاء',
                ],
            ],
            'notifications' => [
                'detached' => [
                    'title' => 'تم الفصل',
                ],
            ],
        ],
    ],

    'export' => [
        'label' => 'تصدير',
        'modal' => [
            'heading' => 'تصدير :label',
            'actions' => [
                'export' => 'تصدير',
                'cancel' => 'إلغاء',
            ],
        ],
        'notifications' => [
            'exported' => [
                'title' => 'تم التصدير',
            ],
        ],
    ],

    'import' => [
        'label' => 'استيراد',
        'modal' => [
            'heading' => 'استيراد :label',
            'actions' => [
                'import' => 'استيراد',
                'cancel' => 'إلغاء',
            ],
        ],
        'notifications' => [
            'imported' => [
                'title' => 'تم الاستيراد',
            ],
        ],
    ],
];
