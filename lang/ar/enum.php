<?php

return [
    'submission_type' => [
        'home_schooler' => 'انتساب',
        'retrograduate' => 'خارجي',
    ],

    'allowed_type' => [
        'none' => 'لا شيء',
        'home_schooler' => 'انتساب',
        'retrograduate' => 'خارجي',
        'all' => 'الجميع',
    ],

    'submission_status' => [
        'waiting_documents' => 'في انتظار الوثائق',
        'waiting_payments' => 'في انتظار الدفع',
        'pending_approval' => 'بانتظار الموافقة',
        'change_request' => 'طلب تعديل',
        'rejected' => 'مرفوض',
        'approved' => 'موافق عليه',
        'approved_version' => 'موافقة على النسخة المطبوعة',
    ],

    'stage_level' => [
        'primary' => 'الابتدائية',
        'intermediate' => 'المتوسطة',
        'science' => 'الاعدادية (العلمي)',
        'literature' => 'الاعدادية (الادبي)',
        'vocational' => 'المهني',
    ],

    'payment_status' => [
        'pending' => 'في انتظار',
        'done' => 'منجز',
        'failed' => 'فشل',
    ],

    'payment_method' => [
        'tabadul' => 'تبادل',
        'jizdanik' => 'جزدانك',
        'zaincash' => 'زين كاش',
        'evoucher' => 'القسيمة الالكترونية',
    ],

    'user_role' => [
        'pre_student' => 'مرشح',
        'student' => 'طالب',
        'teacher' => 'مدرس',
    ],

    'gender' => [
        'notset' => '-',
        'male' => 'ذكر',
        'female' => 'أنثى',
        'gender' => 'الجنس',
    ],

    "school_type" => [
        'governmental' => 'حكومي',
        'private' => 'أهلي',
    ],

    'transcode_status' => [
        'none' => 'غير محدد',
        'pending' => 'في الانتظار',
        'transcoding' => 'تحويل الشفرة',
        'completed' => 'مكتمل',
        'failed' => 'فشل',
    ],
];
