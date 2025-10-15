<?php

return [
    'components' => [
        'builder' => [
            'actions' => [
                'add' => 'إضافة إلى :label',
                'add_between' => 'إضافة بين',
                'collapse' => 'طي',
                'collapse_all' => 'طي الكل',
                'delete' => 'حذف',
                'expand' => 'توسيع',
                'expand_all' => 'توسيع الكل',
                'move_down' => 'تحريك لأسفل',
                'move_up' => 'تحريك لأعلى',
                'reorder' => 'إعادة ترتيب',
            ],
            'messages' => [
                'no_items' => 'لا توجد عناصر',
            ],
        ],

        'checkbox' => [
            'boolean' => [
                'true' => 'نعم',
                'false' => 'لا',
            ],
        ],

        'file_upload' => [
            'button' => [
                'attach' => 'إرفاق ملف',
                'attach_another' => 'إرفاق ملف آخر',
                'cancel' => 'إلغاء',
                'remove' => 'إزالة',
                'upload' => 'رفع',
            ],
            'messages' => [
                'file_too_large' => 'الملف كبير جداً. الحد الأقصى :size.',
                'too_many_files' => 'عدد الملفات كثير جداً. الحد الأقصى :count ملف.',
            ],
        ],

        'key_value' => [
            'actions' => [
                'add' => 'إضافة صف',
                'delete' => 'حذف صف',
            ],
            'fields' => [
                'key' => 'المفتاح',
                'value' => 'القيمة',
            ],
        ],

        'markdown_editor' => [
            'toolbar_buttons' => [
                'attach_files' => 'إرفاق ملفات',
                'bold' => 'عريض',
                'bullet_list' => 'قائمة نقطية',
                'code' => 'كود',
                'heading' => 'عنوان',
                'italic' => 'مائل',
                'link' => 'رابط',
                'ordered_list' => 'قائمة مرقمة',
                'redo' => 'إعادة',
                'strike' => 'يتوسطه خط',
                'undo' => 'تراجع',
            ],
        ],

        'repeater' => [
            'actions' => [
                'add' => 'إضافة إلى :label',
                'add_between' => 'إضافة بين',
                'collapse' => 'طي',
                'collapse_all' => 'طي الكل',
                'delete' => 'حذف',
                'expand' => 'توسيع',
                'expand_all' => 'توسيع الكل',
                'move_down' => 'تحريك لأسفل',
                'move_up' => 'تحريك لأعلى',
                'reorder' => 'إعادة ترتيب',
            ],
            'messages' => [
                'no_items' => 'لا توجد عناصر',
            ],
        ],

        'rich_editor' => [
            'dialogs' => [
                'link' => [
                    'actions' => [
                        'link' => 'ربط',
                        'unlink' => 'فك الربط',
                    ],
                    'label' => 'رابط URL',
                    'placeholder' => 'أدخل رابط URL',
                ],
            ],
            'toolbar_buttons' => [
                'attach_files' => 'إرفاق ملفات',
                'blockquote' => 'اقتباس',
                'bold' => 'عريض',
                'bullet_list' => 'قائمة نقطية',
                'code' => 'كود',
                'code_block' => 'كتلة كود',
                'heading' => 'عنوان',
                'h1' => 'عنوان 1',
                'h2' => 'عنوان 2',
                'h3' => 'عنوان 3',
                'italic' => 'مائل',
                'link' => 'رابط',
                'ordered_list' => 'قائمة مرقمة',
                'redo' => 'إعادة',
                'strike' => 'يتوسطه خط',
                'undo' => 'تراجع',
            ],
        ],

        'select' => [
            'actions' => [
                'create' => 'إنشاء',
                'edit' => 'تعديل',
            ],
            'boolean' => [
                'true' => 'نعم',
                'false' => 'لا',
            ],
            'loading_message' => 'جاري التحميل...',
            'no_search_results_message' => 'لا توجد نتائج مطابقة لبحثك.',
            'placeholder' => 'اختر خياراً',
            'search_prompt' => 'ابدأ الكتابة للبحث...',
        ],

        'tags_input' => [
            'placeholder' => 'وسم جديد',
        ],

        'wizard' => [
            'actions' => [
                'next' => 'التالي',
                'previous' => 'السابق',
                'submit' => 'إرسال',
            ],
        ],
    ],

    'messages' => [
        'validation' => [
            'required' => 'حقل :attribute مطلوب.',
        ],
    ],
];
