<?php

return [
    'submission' => [
        'submissions' => 'Submissions',
        'name' => 'Full Name',
        'mother_name' => 'Mother Name',
        'birth_date' => 'Birth Date',
        'student_type' => 'Student Type',
        'sub_status' => 'Submission Status',
        'sub_date' => 'Submission Date',
        'reg_no' => 'Registration No.',
        'phone' => 'Phone Number',
        'personal_info' => 'Personal Information',
        'address' => 'Address',
        'neighborhood' => 'Neighborhood',
        'locality' => 'Locality',
        'alley' => 'Alley',
        'house' => 'House',
        'school' => 'School',
        'prev_school' => 'Previous School',
        'fail_years' => 'Failure Years',
        'leave_years' => 'Leave Years',
        'abs_days' => 'Absence Days',
        'notes' => 'Notes',
        'uploaded_documents' => 'Uploaded Documents',
        'personal_photo' => 'Personal Photo',
        'national_id' => 'National ID',
        'residence_card' => 'Residence Card',
        'status_form' => 'Student Status Form',
        'written_undertaking' => 'Parents Written Undertaking',
        'last_edu_doc' => 'Last Educational Document',
        'front_side' => 'Front Side',
        'back_side' => 'Back Side',
        'payment' => 'Payment',
        'years' => 'Years',
        'days' => 'Days',
        'document' => 'Document',
        'doc_num' => 'Document No.',
        'doc_date' => 'Document Date',
        'doc_send_to' => 'Send To',
        'type' => 'Type',
        'status' => 'Status',
        'date' => 'Date',
        'from_date' => 'Date From',
        'to_date' => 'Date To',
        'comment' => 'Comment',
        'actions' => [
            'view_history' => 'View History',
            'change_status' => 'Change Status'
        ],
        'gender' => 'Gender',
        'printed' => 'Printed Version',
        'latest' => 'Latest Version',
        'district' => 'District',
        'subdistrict' => 'Sub-District',
        'qr' => 'QR Code',
        'open_version' => 'Show Printed Version',
        'identity' => 'Identity',
        'identity_no' => 'Identity Number',
        'identity_date' => 'Issuing Date',
        'profession' => 'Profession',
        'workplace' => 'Workplace',
        'date_updated' => 'Last Update Date',
        'error_loading_histories' => 'Error loading histories',
        'error_sending_notification' => 'Error sending notification',
        'no_submissions' => 'No Submissions',
        'score_date' => 'Score Date',
        'score' => 'Score',
        'feed_back' => 'Feed Back',

    ],

    'general' => [
        'general_error' => 'Something went wrong, please try again',
    ],

    'payment' => [
        'method' => 'Payment Method',
        'total' => 'Total',
        'transaction' => 'Transaction ID',
        'status' => 'Status',
        'date' => 'Date',
        'failed_payments' => 'Failed Payment',
        'payment_status' => 'Payment Status',
    ],

    'role' => [
        'roles' => 'Roles',
        'name' => 'Role Name',
        'actions' => [
            'create' => 'Create a new role',
        ],
        'messages' => [
            'empty' => 'No Roles'
        ]
    ],

    'school' => [
        'school' => 'School',
        'schools' => 'Schools',
        'trashed' => 'Trashed Schools',
        'id' => 'ID',
        'name' => 'School Name',
        'code' => 'Code',
        'pages' => [
            'create' => 'Create a new school',
        ],
        'messages' => [
            'empty' => 'No Schools',
            'error_fetching_schools' => 'Error fetching schools',
        ],
        'export_schools' => 'Export Schools',
        'import_schools' => 'Import Schools',
        'file' => 'File',
        'import_error'=> "you can't do it now, please wait for the current import process to finish"
    ],

    'subject' => [
        'subject' => 'Subject',
        'subjects' => 'Subjects',
        'trashed' => 'Trashed Subjects',
        'id' => 'ID',
        'name' => 'Subject Name',
        'all' => 'All Subjects',
        'pages' => [
            'create' => 'Create a new subject',
        ],
        'messages' => [
            'empty' => 'No Subjects'
        ]
    ],

    'admin' => [
        'id' => 'ID',
        'admins' => 'Administrators',
        'trashed' => 'Trashed Administrators',
        'count' => 'Admins Count',
        'name' => 'Name',
        'username' => 'Username',
        'email' => 'Email',
        'password' => 'Password',
        'password_confirmation' => 'Password Confirmation',
        'actions' => [
            'create' => 'Create new administrator'
        ],
        'messages' => [
            'empty' => 'No Administrators',
        ]
    ],

    'directorate' => [
        'directorate' => 'Directorate',
        'directorates' => 'Directorates',
        'trashed' => 'Trashed Directorates',
        'id' => 'ID',
        'name' => 'Directorate Name',
        'all' => 'All Directorates',
        'messages' => [
            'empty' => 'No Directorates',
            'error_fetching' => 'Error fetching directorates'
        ],
        'pages' => [
            'create' => 'Create a new directorate'
        ]
    ],

    'stage' => [
        'id' => 'ID',
        'stage' => 'Grade',
        'stages' => 'Grades',
        'trashed' => 'Trashed Grades',
        'name' => 'Grade Name',
        'level' => 'Grade Level',
        'order' => 'Grade Order',
        'type' => 'Grade Allowed Types',
        'all' => 'All Grades',
        'pages' => [
            'create' => 'Create a new grade',
        ],
        'messages' => [
            'empty' => 'No grades',
        ]
    ],

    'homeWorks' => [
        'id' => 'ID',
        'homeWork' => 'Home Work',
        'homeWorks' => 'Home Works',
        'title' => 'Home Work Name',
        'description' => 'Description',
        'attachment' => 'Attachment',
        'messages' => [
            'empty' => 'No Home Works',
            'created' => 'Home Work Created',
            'updated' => 'Home Work Updated',
            'deleted' => 'Home Work Deleted',
        ],
        'publish_date' => 'Publish Date',
        'due_date' => 'Due Date',
        'view_attachment' => 'View Attachment',
        'homeWork_submissions' => 'Home Work Submissions',
    ],

    'announcement' => [
        'id' => 'ID',
        'announcement' => 'Announcement',
        'announcements' => 'Announcements',
        'title' => 'Announcement Name',
        'description' => 'Description',
        'cover_photo' => 'Cover Photo',
        'attachment' => 'Attachment',
        'class' => 'Class',
        'stage' => 'Stage',
        'directorate' => 'Directorate',
        'teacher_only' => 'Teachers Only',
        'admin_only' => 'Admins Only',
        'date_updated' => 'Date Updated',
        'messages' => [
            'empty' => 'No Announcements',
            'created' => 'Announcement Created',
            'updated' => 'Announcement Updated',
            'deleted' => 'Announcement Deleted',
            'at_least_one' => 'At least one of the following fields must be filled: Directorate, Grade or Class',
        ],
        'pages' => [
            'create' => 'Create a new Announcement',
            'update' => 'Update Announcement',
        ],
        'publish_date' => 'Publish Date',
        'view_attachment' => 'View Attachment',
        'date_created' => 'Date Created',
        'teacher' => 'Teacher',
        'admin' => 'Admin',
        'announcement_board' => 'Announcement Board',
        'download_attachment' => 'Download Attachment',
        'read_more' => 'Read More',
        'no_announcements' => 'No Announcements',
    ],

    'announcements_label' => [
        'id' => 'ID',
        'announcements_label' => 'Announcement Label',
        'announcements_labels' => 'Announcement Labels',
        'no_announcementLabels' => 'No Announcement Labels',
        'all_colors' => 'All Colors',
        'title' => 'Announcement Label Name',
        'color' => 'Announcement Label Color',
        'all_titles' => 'All Announcement Labels',
        'name' => 'Announcement Label Name',
        'messages' => [
            'empty' => 'No Announcement Labels',
            'created' => 'Announcement Label Created',
            'updated' => 'Announcement Label Updated',
            'deleted' => 'Announcement Label Deleted',
        ],
        'pages' => [
            'create' => 'Create a new Announcement Label',
            'update' => 'Update Announcement Label',
        ],

        'color_error' => 'Please enter a color in hexadecimal format',
    ],


    'history' => [
        'history' => 'History',
        'student' => 'The Student',
        'unknown' => 'Admin (Deleted)',
        'messages' => [
            'changed_status_to' => 'changed status to',
            'did' => '', // for arabic language only -> 'قام او قامت'
            'no_history' => 'Nothig has been changed so far'
        ],
    ],

    'plan' => [
        'retrograduate_price' => 'Retrograduate Price (IQD)',
        'homeschooler_price' => 'Home Schooler Price (IQD)',
    ],


    'academic_year' => [
        'academic_year' => 'Academic Year',
        'academic_years' => 'Academic Years',
        'trashed' => 'Trashed Academic Years',
        'id' => 'ID',
        'year' => 'Year',
        'active' => 'Active',
        'from_date' => 'From Date',
        'to_date' => 'To Date',
        'messages' => [
            'empty' => 'No Academic Years',
        ],
        'actions' => [
            'create' => 'Create a new academic year'
        ]
    ],

    'class' => [
        'class' => 'Class',
        'classes' => 'Classes',
        'directorate' => 'Directorate',
        'stage' => 'Stage',
        'trashed' => 'Trashed Classes',
        'id' => 'ID',
        'name' => 'Class Name',
        'all' => 'All Classes',
        'messages' => [
            'empty' => 'No Classes',
            'created' => 'Class Created',
            'updated' => 'Class Updated',
            'deleted' => 'Class Deleted',
            'error_fetching_classes' => 'Error fetching classes',
        ],
        'actions' => [
            'create' => 'Create a new class'
        ]
    ],

    'student' => [
        'count' => 'Students Count',
        'student' => 'Student',
        'students' => 'Students',
        'directorate' => 'Directorate',
        'stage' => 'Stage',
        'trashed' => 'Trashed Students',
        'id' => 'ID',
        'name' => 'Name',
        'all' => 'All Students',
        'messages' => [
            'empty' => 'No Students',
            'updated' => 'Student Updated',
        ],
        'actions' => [
            'create' => 'Create a new student'
        ],
    ],
    'teacher' => [
        'count' => 'Teachers Count',
        'teacher' => 'Teacher',
        'unauthorized' => 'Unauthorized',
        'teachers' => 'Teachers',
        'trashed' => 'Trashed Teachers',
        'id' => 'ID',
        'name' => 'Teacher Name',
        'all' => 'All Teachers',
        'messages' => [
            'empty' => 'No Teachers',
            'created' => 'Teacher Created',
            'updated' => 'Teacher Updated',
            'deleted' => 'Teacher Deleted',
            'unauthorized_create' => 'You are not authorized to create a new teacher',
            'unauthorized_update' => 'You are not authorized to update this teacher',
        ],
        'actions' => [
            'create' => 'Create a new teacher'
        ]
    ],

    'course' => [
        'course' => 'Course',
        'retry_transcoding' => 'Retry Transcoding',
        'continue_upload' => 'Continue Uploading',
        'unauthorized' => 'Unauthorized',
        'error' => 'Error',
        'upload_complete' => 'Upload Complete',
        'error_deleting_video' => 'Error deleting video',
        'video_deleted_successfully' => 'Video deleted successfully',
        'error_uploading' => 'Error uploading video',
        'delete_video' => 'Delete Video',
        'courses' => 'Courses',
        'trashed' => 'Trashed Courses',
        'id' => 'ID',
        'title' => 'Title',
        'description' => 'Description',
        'cover_photo' => 'Cover Photo',
        'lecturer' => 'Lecturer Name',
        'teacher_only' => 'For Teachers Only',
        'publish_date' => 'Publish Date',
        'pages' => [
            'create' => 'Create a new course',
            'update' => 'Update course',
            'upload_video' => 'Upload Video',
        ],
        'drop_or_upload' => 'Drop or upload a video file',
        'messages' => [
            'empty' => 'No Courses',
            'image_hint' => 'The uploaded image will be resized to 1280x720 pixels.',
            'created' => 'Course Created',
            'updated' => 'Course Updated',
            'error' => 'Error updating course unit',
            'submit_error' => 'Error submitting course',
            'deleted' => 'Course Deleted',
            'there_was_something_wrong' => 'There was something wrong',
            'unauthorized_update' => 'You are not authorized to update this course',
            'unauthorized_create' => 'You are not authorized to create a new course',
            'video_sent_for_transcode' => 'Video sent for transcoding again.',
        ],
        'section' => [
            'section' => 'Section',
            'sections' => 'Sections',
            'add_section' => 'Add New Section',
            'title' => 'Title',
            'description' => 'Description',
            'publish_date' => 'Publish Date',
            'unit' => [
                'unit' => 'Unit',
                'units' => 'Units',
                'add_unit' => 'Add New Unit',
                'details' => 'Unit Details',
                'status' => 'Transcodeing Status',
                'title' => 'Title',
                'description' => 'Description',
                'publish_date' => 'Publish Date',
                'video_path' => 'Source Video',
                'duration' => 'Video Duration',
                'm3u8_url' => 'M3U8 URL',
                'encoded_urls' => 'Encoded URLs',
                'attachment' => [
                    'attachment' => 'Attachment',
                    'attachments' => 'Attachments',
                    'add_attachment' => 'Add New Attachment',
                    'title' => 'Title',
                    'file_path' => 'Attachment File',
                    'extension' => 'Extension',
                ]
            ]
        ]
    ],

    'book' => [
        'book' => 'Book',
        'books' => 'Books',
        'unauthorized' => 'Unauthorized',
        'trashed' => 'Trashed Books',
        'id' => 'ID',
        'title' => 'Title',
        'description' => 'Description',
        'error' => 'Error',
        'cover_photo' => 'Cover Photo',
        'book_file' => 'Book File',
        'teacher_only' => 'For Teachers Only',
        'publish_date' => 'Publish Date',
        'pages' => [
            'create' => 'Create a new book',
            'update' => 'Update book',
        ],
        'messages' => [
            'empty' => 'No Books',
            'image_hint' => 'The uploaded image will be resized to 720x1080 pixels.',
            'created' => 'Book Created',
            'updated' => 'Book Updated',
            'deleted' => 'Book Deleted',
            'submit_error' => 'Error submitting book',
            'unauthorized_update' => 'You are not authorized to update this book',
            'unauthorized_create' => 'You are not authorized to create a new book',
        ]
    ],

    'event' => [
        'event' => 'Event',
        'events' => 'Events',
        'trashed' => 'Trashed Events',
        'id' => 'ID',
        'title' => 'Title',
        'description' => 'Description',
        'no_events' => 'No Events',
        'teacher_only' => 'For Teachers Only',
        'publish_date' => 'Publish Date',
        'start_date' => 'Start Date',
        'end_date' => 'End Date',
        'pages' => [
            'create' => 'Create a new event',
            'update' => 'Update event',
        ],
        'error' => 'Error',
        'messages' => [
            'empty' => 'No Events',
            'created' => 'Event Created',
            'updated' => 'Event Updated',
            'deleted' => 'Event Deleted',
            'submit_error' => 'Error submitting event',
            'unauthorized_update' => 'You are not authorized to update this event',
        ]
    ],

    'exam' => [
        'exam' => 'Exam',
        'exams' => 'Exams',
        'trashed' => 'Trashed Exams',
        'id' => 'ID',
        'title' => 'Title',
        'quizes' => 'Quizzes',
        'description' => 'Description',
        'teacher_only' => 'For Teachers Only',
        'publish_date' => 'Publish Date',
        'due_date' => 'Due Date',
        'duration' => 'Duration',
        'class' => 'Class',
        'subject' => 'Subject',
        'pages' => [
            'create' => 'Create a new exam',
            'update' => 'Update exam',
        ],
        'messages' => [
            'empty' => 'No Exams',
            'created' => 'Exam Created',
            'updated' => 'Exam Updated',
            'deleted' => 'Exam Deleted',
            'submit_error' => 'Error submitting exam',
        ],
        'Total_Questions' => 'Total Questions',
        'Total_Answers' => 'Total Answers',
        'viewQuestions' => 'View Questions',
        'StudentAnswers' => 'Student Answers',
    ],

    'examStudentAnswer' => [
        'id' => 'ID',
        'examStudentAnswer' => 'Exam Student Answer',
        'examStudentAnswers' => 'Exam Student Answers',
        'trashed' => 'Trashed Exam Student Answers',
        'exam' => 'Exam',
        'student' => 'Student',
        'start_date' => 'Start Date',
        'complete_date' => 'Complete Date',
        'score_date' => 'Score Date',
        'score' => 'Score',
        'correct' => 'Correct',
        'wrong' => 'Wrong',
        'empty' => 'Empty',
        'feedback' => 'Feedback',
        'messages' => [
            'empty' => 'No Exam Student Answers',
            'created' => 'Exam Student Answer Created',
            'updated' => 'Exam Student Answer Updated',
            'deleted' => 'Exam Student Answer Deleted',
            'submit_error' => 'Error submitting exam student answer',
        ],
        'studenAnswerFor' => 'Student&rsquo;s Answer for',
        'StudentName' => 'Student Name',
        'scoreLabel' => 'Score',
        'correctAnswers' => 'Correct Answers',
        'wrongAnswers' => 'Wrong Answers',
        'emptyAnswers' => 'Empty Answers',
        'feedbackLabel' => 'Feedback',
        'startDateLabel' => 'Start Date',
        'completeDateLabel' => 'Complete Date',
        'scoreDateLabel' => 'Score Date',
        'individualAnswers' => 'Individual Answers',
        'Answer' => 'Answer',
        'status' => 'Status',
        'StudentAnswer' => 'Student Answer',
        'showSolution' => 'Show Solution',
    ],

    'examQuestions' => [
        'examQuestions' => 'Exam Questions',
        'type' => 'Type',
        'question' => 'Question',
        'options' => 'Options',
        'correct_answer' => 'Correct Answer',
        'require_solution' => 'Require Solution',
        'point' => 'Point',
        'image' => 'Image',
        'attachment' => 'Attachment',
        'view_attachment' => 'View Attachment',
        'view_image' => 'View Image',
        'hide_correct_answer' => 'Hide Correct Answer',
        'show_correct_answer' => 'Show Correct Answer',
        'hide_exam_answers' => 'Hide Exam Answers',
        'show_exam_answers' => 'Show Exam Answers',
        'examAnswers' => 'Exam Answers',
        'score' => 'Score',
        'correct' => 'Correct',
        'yes' => 'Yes',
        'no' => 'No',
        'studentExamAttempt' => 'Student Exam Attempts',
        'studentName' => 'Student Name',
        'examStartDate' => 'Exam Start Date',
        'examCompleteDate' => 'Exam Complete Date',
        'studentScore' => 'Student Score',
        'feedback' => 'Feedback',
        'noStudentDetails' => 'No Student Details',
    ]
];
