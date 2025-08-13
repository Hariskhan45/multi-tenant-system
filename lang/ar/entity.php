<?php

return [

    'submission' => [
        'submissions' => 'طلبات التسجيل',
        'name' => 'الاسم الكامل',
        'mother_name' => 'اسم الأم',
        'birth_date' => 'تاريخ الميلاد',
        'student_type' => 'نوع الطالب',
        'sub_status' => 'حالة الطلب',
        'sub_date' => 'تاريخ الطلب',
        'reg_no' => 'رقم الطلب',
        'phone' => 'رقم الهاتف',
        'personal_info' => 'المعلومات الشخصية',
        'address' => 'العنوان',
        'neighborhood' => 'الحي',
        'locality' => 'المحلة',
        'alley' => 'الزقاق',
        'house' => 'الدار',
        'school' => 'المدرسة',
        'prev_school' => 'المدرسة السابقة',
        'fail_years' => 'سنوات الرسوب',
        'leave_years' => 'سنوات الانقطاع',
        'abs_days' => 'أيام الغياب',
        'notes' => 'الملاحظات',
        'uploaded_documents' => 'المستندات المرفوعة',
        'personal_photo' => 'الصورة الشخصية',
        'national_id' => 'الهوية الوطنية',
        'residence_card' => 'بطاقة السكن',
        'status_form' => 'استمارة واقع حال الطالب',
        'written_undertaking' => 'التعهد الخطي لولي الأمر',
        'last_edu_doc' => 'وثيقة اخر مرحلة دراسية',
        'front_side' => 'الجهة الأمامية',
        'back_side' => 'الجهة الخلفية',
        'payment' => 'الدفع',
        'years' => 'سنوات',
        'days' => 'أيام',
        'document' => 'المستند',
        'doc_num' => 'رقم المستند',
        'doc_date' => 'تاريخ المستند',
        'doc_send_to' => 'الجهة المرسل اليها',
        'type' => 'النوع',
        'status' => 'الحالة',
        'date' => 'التاريخ',
        'from_date' => 'من تاريخ',
        'to_date' => 'إلى تاريخ',
        'comment' => 'التعليق',
        'actions' => [
            'view_history' => 'عرض السجل',
            'change_status' => 'تغيير الحالة'
        ],
        'change_status' => 'تغيير الحالة',
        'gender' => 'الجنس',
        'printed' => 'النسخة المطبوعة',
        'latest' => 'أحدث نسخة',
        'district' => 'القضاء',
        'subdistrict' => 'الناحية',
        'qr' => 'رمز الاستجابة السريعة',
        'open_version' => 'عرض النسخة المطبوعة',
        'identity' => 'الهوية',
        'identity_no' => 'رقم البطاقة الموحدة او هوية الأحوال',
        'identity_date' => 'تاريخ الإصدار',
        'profession' => 'المهنة',
        'workplace' => 'مكان العمل',
        'date_updated' => 'تاريخ اخر تحديث',
        'error_loading_histories' => 'حدث خطأ أثناء تحميل السجلات',
        'error_sending_notification' => 'حدث خطأ أثناء إرسال الإشعار',
        'no_submissions' => 'لا توجد طلبات',
        'score_date' => 'تاريخ النتيجة',
        'score' => 'النتيجة',
        'feed_back' => 'الملاحظات',

    ],

    'general' => [
        'general_error' => 'حدث خطأ أثناء تحديث الطلب',
    ],


    'payment' => [
        'method' => 'طريقة الدفع',
        'total' => 'الإجمالي',
        'transaction' => 'رقم المعاملة',
        'status' => 'الحالة',
        'date' => 'التاريخ',
        'failed_payments' => 'فشل في الدفع',
        'payment_status' => 'حالة الدفع',
    ],

    'role' => [
        'roles' => 'الأدوار',
        'name' => 'اسم الدور',
        'actions' => [
            'create' => 'إنشاء دور جديد',
        ],
        'messages' => [
            'empty' => 'لا توجد أدوار'
        ]
    ],

    'school' => [
        'school' => 'المدرسة',
        'schools' => 'المدارس',
        'trashed' => 'المدارس المحذوفة',
        'id' => 'الرقم المعرف',
        'name' => 'اسم المدرسة',
        'code' => 'الرمز',
        'pages' => [
            'create' => 'إنشاء مدرسة جديدة',
        ],
        'messages' => [
            'empty' => 'لا توجد مدارس',
            'error_fetching_schools' => 'حدث خطأ أثناء جلب المدارس'
        ],
        'export_schools' => 'تصدير المدارس',
        'import_schools' => 'استيراد المدارس',
        'file' => 'الملف',
        'import_error'=> "لا يمكنك تنفيذ هذه العملية الان، يرجى الانتظار حتى تنتهي عملية الاسترداد الحالية"

    ],

    'subject' => [
        'subject' => 'المادة الدراسية',
        'subjects' => 'المواد الدراسية',
        'trashed' => 'المواد الدراسية المحذوفة',
        'id' => 'الرقم المعرف',
        'name' => 'اسم المادة',
        'all' => 'جميع المواد',
        'pages' => [
            'create' => 'إنشاء مادة دراسية جديدة',
        ],
        'messages' => [
            'empty' => 'لا توجد مواد دراسية'
        ]
    ],

    'admin' => [
        'id' => 'الرقم المعرف',
        'admins' => 'المسؤولين',
        'trashed' => 'المسؤولون المحذوفون',
        'count' => 'عدد المسؤولين',
        'name' => 'الاسم',
        'username' => 'اسم المستخدم',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
        'password_confirmation' => 'تأكيد كلمة المرور',
        'actions' => [
            'create' => 'إنشاء مسؤول جديد'
        ],
        'messages' => [
            'empty' => 'لا يوجد مسؤولين',
        ]
    ],

    'directorate' => [
        'directorate' => 'المديرية',
        'directorates' => 'المديريات',
        'trashed' => 'المديريات المحذوفة',
        'id' => 'الرقم المعرف',
        'name' => 'اسم المديرية',
        'all' => 'جميع المديريات',
        'messages' => [
            'empty' => 'لا يوجد مديريات',
            'error_fetching' => 'حدث خطأ أثناء جلب المديريات'
        ],
        'pages' => [
            'create' => 'إنشاء مديرية جديدة'
        ]
    ],

    'stage' => [
        'id' => 'الرقم المعرف',
        'stage' => 'المرحلة',
        'stages' => 'المراحل',
        'trashed' => 'المراحل المحذوفة',
        'name' => 'اسم المرحلة',
        'level' => 'مستوى المرحلة',
        'order' => 'ترتيب المرحلة',
        'type' => 'أنواع التسجيل المسموح بها',
        'all' => 'جميع المراحل',
        'pages' => [
            'create' => 'إنشاء مرحلة جديدة',
        ],
        'messages' => [
            'empty' => 'لا يوجد مراحل',
        ]
    ],

    'history' => [
        'history' => 'سجل النشاطات',
        'student' => 'الطالب',
        'unknown' => 'المسؤول (تم حذفه)',
        'messages' => [
            'changed_status_to' => 'تغير الحالة إلى',
            'did' => 'قام', // for arabic language only -> 'قام او قامت'
            'no_history' => 'لم يتم تغيير أي شيء حتى الآن'
        ],
    ],

    'homeWorks' => [
        'id' => 'الرقم المعرف',
        'homeWork' => 'الواجبات',
        'homeWorks' => 'الواجبات',
        'title' => 'اسم العمل المنزلي',
        'description' => 'الوصف',
        'attachment' => 'المرفق',
        'messages' => [
            'empty' => 'لا توجد أعمال منزلية',
            'created' => 'تم انشاء العمل المنزلي',
            'updated' => 'تم تحديث بيانات العمل المنزلي',
            'deleted' => 'تم حذف العمل المنزلي'
        ],
        'publish_date' => 'تاريخ النشر',
        'due_date' => 'تاريخ الاستحقاق',
        'view_attachment' => 'عرض المرفق',
        'homeWork_submissions' => 'تسليمات الواجبات',
    ],

    'announcement' => [
        'id' => 'الرقم المعرف',
        'announcement' => 'الإعلان',
        'announcements' => 'الإعلانات',
        'title' => 'العنوان',
        'description' => 'الوصف',
        'cover_photo' => 'صورة الغلاف',
        'attachment' => 'المرفق',
        'class' => 'الصف',
        'stage' => 'المرحلة',
        'directorate' => 'المديرية',
        'teacher_only' => 'للمعلمين فقط',
        'admin_only' => 'للمسؤولين فقط',
        'date_updated' => 'تاريخ التحديث',
        'messages' => [
            'empty' => 'لا توجد إعلانات',
            'created' => 'تم انشاء الإعلان',
            'updated' => 'تم تحديث بيانات الإعلان',
            'deleted' => 'تم حذف الإعلان',
            'at_least_one' => 'يجب ملء واحد على الأقل من الحقول التالية: المديرية أو الصف أو الفصل الدراسي',
        ],
        'pages' => [
            'create' => 'إنشاء إعلان جديد',
            'update' => 'تحديث الإعلان'
        ],
        'publish_date' => 'تاريخ النشر',
        'view_attachment' => 'عرض المرفق',
        'date_created' => 'تاريخ الإنشاء',
        'teacher' => 'المعلم',
        'admin' => 'المسؤول',
        'announcement_board' => 'لوحة الإعلانات',
        'download_attachment' => 'تحميل المرفق',
        'read_more' => 'اقرأ المزيد',
        'no_announcements' => 'لا توجد إعلانات',
    ],

    'announcements_label' => [
        'id' => 'الرقم المعرف',
        'announcements_label' => 'تصنيف الإعلان',
        'announcements_labels' => 'تصنيفات الإعلان',
        'no_announcementLabels' => 'لا توجد تصنيفات للإعلانات',
        'all_titles' => 'جميع العناوين',
        'all_colors' => 'جميع الألوان',
        'title' => 'العنوان',
        'color' => 'اللون',
        'name' => 'اسم تصنيف الإعلان',
        'messages' => [
            'empty' => 'لا توجد تصنيفات للإعلانات',
            'created' => 'تم إنشاء تصنيف الإعلان',
            'updated' => 'تم تحديث تصنيف الإعلان',
            'deleted' => 'تم حذف تصنيف الإعلان',
        ],
        'pages' => [
            'create' => 'إنشاء تصنيف إعلان جديد',
            'update' => 'تحديث تصنيف الإعلان',
        ],
        'color_error' => 'الرجاء إدخال اللون بالتنسيق الست عشري',
    ],


    'plan' => [
        'retrograduate_price' => 'سعر طلب الخارجي (دينار عراقي)',
        'homeschooler_price' => 'سعر طلب الانتساب (دينار عراقي)',
    ],

    'academic_year' => [
        'academic_year' => 'السنة الدراسية',
        'academic_years' => 'السنوات الدراسية',
        'trashed' => 'السنوات المحذوفة',
        'id' => 'الرقم المعرف',
        'year' => 'السنة الدراسية',
        'active' => 'نشط',
        'from_date' => 'تاريخ بدء السنة الدراسية',
        'to_date' => 'تاريخ نهاية السنة الدراسية',
        'messages' => [
            'empty' => 'لا يوجد سنوات'
        ],
        'actions' => [
            'create' => 'إنشاء سنة دراسية جديدة',
        ]
    ],

    'class' => [
        'class' => 'الصف',
        'classes' => 'الصفوف',
        'directorate' => 'المديرية',
        'stage' => 'المرحلة',
        'trashed' => 'الصفوف المحذوفة',
        'id' => 'الرقم المعرف',
        'name' => 'اسم الصف',
        'all' => 'جميع الصفوف',
        'messages' => [
            'empty' => 'لا يوجد صفوف',
            'created' => 'تم انشاء الصف',
            'updated' => 'تم تحديث بيانات الصف',
            'deleted' => 'تم حذف الصف',
            'error_fetching_classes' => 'حدث خطأ أثناء جلب الصفوف'
        ],
        'actions' => [
            'create' => 'إنشاء صف جديد'
        ]
    ],

    'student' => [
        'count' => 'عدد الطلبة',
        'student' => 'الطالب',
        'students' => 'الطلبة',
        'directorate' => 'المديرية',
        'trashed' => 'الطلبة المحذوفين',
        'id' => 'الرقم المعرف',
        'name' => 'اسم الطالب',
        'all' => 'جميع الطلبة',
        'messages' => [
            'empty' => 'لا يوجد طلاب',
            'updated' => 'تم تحديث بيانات الطالب',
        ],
        'actions' => [
            'create' => 'إنشاء طالب جديد'
        ],
    ],
    'teacher' => [
        'count' => 'عدد الاساتذة',
        'teacher' => 'استاذ',
        'teachers' => 'الاساتذة',
        'trashed' => 'الاساتذة المحذوفين',
        'unauthorized' => 'غير مصرح',
        'id' => 'الرقم المعرف',
        'name' => 'اسم الاستاذ',
        'all' => 'جميع الاساتذة',
        'messages' => [
            'empty' => 'لا يوجد اساتذة',
            'created' => 'تم انشاء الاستاذ',
            'updated' => 'تم تحديث بيانات الاستاذ',
            'deleted' => 'تم حذف الاستاذ',
            'unauthorized_create' => 'لا يمكنك إنشاء هذا الاستاذ',
            'unauthorized_update' => 'لا يمكنك تحديث هذا الاستاذ',
        ],
        'actions' => [
            'create' => 'إنشاء استاذ جديد'
        ]
    ],


    'course' => [
        'course' => 'الدورة',
        'retry_transcoding' => 'إعادة ترميز الفيديو',
        'upload_complete' => 'تم تحميل الفيديو بنجاح',
        'continue_upload' => 'استمر في التحميل',
        'error' => 'خطأ',
        'error_deleting_video' => 'حدث خطأ أثناء حذف الفيديو',
        'video_deleted_successfully' => 'تم حذف الفيديو بنجاح',
        'error_uploading' => 'حدث خطأ أثناء تحميل الفيديو',
        'delete_video' => 'حذف الفيديو',
        'courses' => 'الدورات',
        'trashed' => 'الدورات المحذوفة',
        'id' => 'الرقم المعرف',
        'title' => 'العنوان',
        'description' => 'الوصف',
        'unauthorized' => 'غير مصرح',
        'cover_photo' => 'صورة الغلاف',
        'lecturer' => 'اسم المحاضر',
        'teacher_only' => 'للأساتذة فقط',
        'publish_date' => 'تاريخ النشر',
        'pages' => [
            'create' => 'إنشاء دورة جديدة',
            'update' => 'تحديث الدورة',
            'upload_video' => 'تحميل الفيديو',
        ],
        'drop_or_upload' => 'إسقاط ملف أو انقر لتحميل',
        'messages' => [
            'empty' => 'لا توجد دورات',
            'image_hint' => 'سيتم تغيير حجم الصورة التي تم تحميلها إلى 1280 × 720 بكسل.',
            'created' => 'تم انشاء الدورة',
            'updated' => 'تم تحديث بيانات الدورة',
            'deleted' => 'تم حذف الدورة',
            'error' => 'حدث خطأ أثناء تحديث وحدة الدورة التدريبية',
            'submit_error' => 'حدث خطأ أثناء تحديث الدورة التدريبية',
            'there_was_something_wrong' => 'حدث خطأ أثناء تحديث الدورة التدريبية',
            'unauthorized_update' => 'لا يمكنك تحديث هذه الدورة التدريبية',
            'unauthorized_create' => 'لا يمكنك إنشاء هذه الدورة التدريبية',
            'video_sent_for_transcode' => 'تم إرسال الفيديو لتحويل الشفرة مرة أخرى.',

        ],
        'section' => [
            'section' => 'الفصل',
            'sections' => 'الفصول',
            'add_section' => 'إنشاء فصل جديد',
            'title' => 'العنوان',
            'description' => 'الوصف',
            'publish_date' => 'تاريخ النشر',
            'unit' => [
                'unit' => 'الدرس',
                'units' => 'الدروس',
                'add_unit' => 'إنشاء درس جديد',
                'details' => 'تفاصيل الدرس',
                'status' => 'حالة تحويل الترميز',
                'title' => 'العنوان',
                'description' => 'الوصف',
                'publish_date' => 'تاريخ النشر',
                'video_path' => 'فيديو المصدر',
                'duration' => 'مدة الفيديو',
                'm3u8_url' => 'عنوان M3U8',
                'encoded_urls' => 'عناوين الترميز',
                'attachment' => [
                    'attachment' => 'المرفق',
                    'attachments' => 'المرفقات',
                    'add_attachment' => 'إنشاء مرفق جديد',
                    'title' => 'العنوان',
                    'file_path' => 'ملف المرفق',
                    'extension' => 'الامتداد',
                ]
            ]
        ]
    ],

    'book' => [
        'book' => 'الكتاب',
        'books' => 'الكتب',
        'trashed' => 'الكتب المحذوفة',
        'id' => 'الرقم المعرف',
        'title' => 'العنوان',
        'description' => 'الوصف',
        'cover_photo' => 'صورة الغلاف',
        'book_file' => 'ملف الكتاب',
        'teacher_only' => 'للأساتذة فقط',
        'publish_date' => 'تاريخ النشر',
        'pages' => [
            'create' => 'إنشاء كتاب جديدة',
            'update' => 'تحديث الكتاب',
        ],
        'error' => 'خطأ',
        'messages' => [
            'empty' => 'لا توجد كتب',
            'image_hint' => 'سيتم تغيير حجم الصورة التي تم تحميلها إلى 720 × 1080 بكسل.',
            'created' => 'تم انشاء الكتاب',
            'updated' => 'تم تحديث بيانات الكتاب',
            'deleted' => 'تم حذف الكتاب',
            'submit_error' => 'حدث خطأ أثناء تحديث الكتاب',
            'unauthorized_update' => 'لا يمكنك تحديث هذا الكتاب',
            'unauthorized_create' => 'لا يمكنك إنشاء هذا الكتاب',
        ],
    ],

    'event' => [
        'event' => 'الحدث',
        'events' => 'الأحداث',
        'trashed' => 'الأحداث المحذوفة',
        'unauthorized' => 'غير مصرح',
        'id' => 'الرقم المعرف',
        'title' => 'العنوان',
        'description' => 'الوصف',
        'no_events' => 'لا توجد أحداث',
        'event_date' => 'تاريخ الحدث',
        'publish_date' => 'تاريخ النشر',
        'start_date' => 'تاريخ البدء',
        'end_date' => 'تاريخ الانتهاء',
        'pages' => [
            'create' => 'إنشاء حدث جديد',
            'update' => 'تحديث الحدث',
        ],
        'error' => 'خطأ',
        'messages' => [
            'empty' => 'لا توجد أحداث',
            'created' => 'تم انشاء الحدث',
            'updated' => 'تم تحديث بيانات الحدث',
            'deleted' => 'تم حذف الحدث',
            'submit_error' => 'حدث خطأ أثناء تحديث الحدث',
            'unauthorized_update' => 'لا يمكنك تحديث هذا الحدث',
        ],
    ],

    'exam' => [
        'exam' => 'الامتحان',
        'exams' => 'الامتحانات',
        'trashed' => 'الامتحانات المحذوفة',
        'id' => 'الرقم المعرف',
        'title' => 'العنوان',
        'quizes' => 'الامتحانات',
        'description' => 'الوصف',
        'cover_photo' => 'صورة الغلاف',
        'exam_file' => 'ملف الامتحان',
        'teacher_only' => 'للأساتذة فقط',
        'due_date' => 'تاريخ الاستحقاق',
        'duration' => 'المدة',
        'publish_date' => 'تاريخ النشر',
        'pages' => [
            'create' => 'إنشاء امتحان جديد',
            'update' => 'تحديث الامتحان',
        ],
        'messages' => [
            'empty' => 'لا توجد امتحانات',
            'image_hint' => 'سيتم تغيير حجم الصورة التي تم تحميلها إلى 720 × 1080 بكسل.',
            'created' => 'تم انشاء الامتحان',
            'updated' => 'تم تحديث بيانات الامتحان',
            'deleted' => 'تم حذف الامتحان',
            'submit_error' => 'حدث خطأ أثناء تحديث الامتحان',
        ],
        'Total_Questions' => 'إجمالي الامتحانات',
        'Total_Answers' => 'إجمالي الإجابات',
        'viewQuestions' => 'عرض الامتحانات',
        'StudentAnswers' => 'إجابات الطلاب',
    ],

    'examStudentAnswer' => [
        'id' => 'الرقم المعرف',
        'examStudentAnswer' => 'إجابة الطالب',
        'examStudentAnswers' => 'إجابات الطلاب',
        'trashed' => 'إجابات الطلاب المحذوفة',
        'exam' => 'الامتحان',
        'student' => 'الطالب',
        'question' => 'السؤال',
        'answer' => 'الإجابة',
        'score' => 'النتيجة',
        'complete_date' => 'تاريخ الانتهاء',
        'messages' => [
            'empty' => 'لا توجد إجابات للطلاب',
            'created' => 'تم انشاء إجابة الطالب',
            'updated' => 'تم تحديث بيانات إجابة الطالب',
            'deleted' => 'تم حذف إجابة الطالب',
            'submit_error' => 'حدث خطأ أثناء تحديث إجابة الطالب',
        ],
        'studenAnswerFor' => 'إجابة الطالب لـ',
        'StudentName' => 'اسم الطالب',
        'scoreLabel' => 'النتيجة',
        'correctAnswers' => 'الإجابات الصحيحة',
        'wrongAnswers' => 'الإجابات الخاطئة',
        'emptyAnswers' => 'الإجابات الفارغة',
        'feedbackLabel' => 'التعليقات',
        'startDateLabel' => 'تاريخ البدء',
        'completeDateLabel' => 'تاريخ الانتهاء',
        'scoreDateLabel' => 'تاريخ النتيجة',
        'individualAnswers' => 'إجابات الطلاب',
        'Answer' => 'الإجابات',
        'status' => 'الحالة',
        'StudentAnswer' => 'إجابات الطلاب',
        'showSolution' => 'إظهار الحل',
    ],

    'examQuestions' => [
        'examQuestions' => 'أسئلة الامتحان',
        'type' => 'النوع',
        'question' => 'السؤال',
        'options' => 'الخيارات',
        'correct_answer' => 'الإجابة الصحيحة',
        'require_solution' => 'تتطلب حل',
        'points' => 'النقاط',
        'image' => 'الصورة',
        'attachment' => 'المرفق',
        'view_attachment' => 'عرض المرفق',
        'view_image' => 'عرض الصورة',
        'hide_correct_answer' => 'إخفاء الإجابة الصحيحة',
        'show_correct_answer' => 'إظهار الإجابة الصحيحة',
        'hide_exam_answers' => 'إخفاء إجابات الامتحان',
        'show_exam_answers' => 'إظهار إجابات الامتحان',
        'examAnswers' => 'إجابات الامتحان',
        'score' => 'النتيجة',
        'correct' => 'صحيح',
        'yes' => 'نعم',
        'no' => 'لا',
        'studentExamAttempt' => 'محاولات الامتحان للطالب',
        'studentName'   => 'اسم الطالب',
        'examStartDate' => 'تاريخ البدء',
        'examCompleteDate' => 'تاريخ الانتهاء',
        'studentScore' => 'النتيجة',
        'feedback' => 'التعليقات',
        'noStudentDetails' => 'لا توجد بيانات للطالب',
    ]
];
