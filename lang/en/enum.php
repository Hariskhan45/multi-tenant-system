<?php

return [
    'submission_type' => [
        'home_schooler' => 'Homeschooler',
        'retrograduate' => 'Retrograduate',
    ],

    'allowed_type' => [
        'none' => 'None',
        'home_schooler' => 'Homeschooler',
        'retrograduate' => 'Retrograduate',
        'all' => 'All',
    ],

    'submission_status' => [
        'waiting_documents' => 'Waiting Documents',
        'waiting_payments' => 'Waiting Payment',
        'pending_approval' => 'Pending Approval',
        'change_request' => 'Change Request',
        'rejected' => 'Rejected',
        'approved' => 'Approved',
        'approved_version' => 'Approved Printed Version',
    ],

    'stage_level' => [
        'primary' => 'Primary',
        'intermediate' => 'Intermediate',
        'science' => 'High (Science)',
        'literature' => 'High (Literature)',
        'vocational' => 'Vocational',
    ],

    'payment_status' => [
        'pending' => 'Pending',
        'done' => 'Done',
        'failed' => 'Failed',
    ],

    'payment_method' => [
        'tabadul' => 'Tabadul',
        'jizdanik' => 'Jizdanik',
        'zaincash' => 'Zaincash',
        'evoucher' => 'E-Voucher',
    ],

    'user_role' => [
        'pre_student' => 'Candidate',
        'student' => 'Student',
        'teacher' => 'Teacher',
    ],

    'gender' => [
        'notset' => '-',
        'male' => 'Male',
        'female' => 'Female',
        'gender' => 'Gender',
    ],

    "school_type" => [
        'governmental' => 'Governmental',
        'private' => 'Private',
    ],

    'transcode_status' => [
        'none' => 'Not Specified',
        'pending' => 'Pending',
        'transcoding' => 'Transcoding',
        'completed' => 'Completed',
        'failed' => 'Failed',
    ],
];
