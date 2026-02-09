<?php

// Run this file with: php fix_admin_permissions.php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$adminId = 14;

// All permissions from admin navigation
$allPermissions = [
    // Dashboard
    'admin.dashboard',

    // Categories
    'admin.categories',

    // Courses
    'admin.courses',
    'admin.course.create',
    'admin.course.edit',
    'admin.coupons',
    'admin.course-requirements.index',
    'admin.course-requirements.create',
    'admin.course-requirements.edit',

    // Enrollment
    'admin.enroll.history',
    'admin.student.enroll',

    // Payment Report
    'admin.offline.payments',
    'admin.revenue',
    'admin.instructor.revenue',
    'admin.purchase.history',

    // Users
    'admin.admins.index',
    'admin.admins.create',
    'admin.admins.edit',
    'admin.admins.permission',
    'admin.instructor.index',
    'admin.instructor.create',
    'admin.instructor.edit',
    'admin.instructor.setting',
    'admin.student.index',
    'admin.student.create',
    'admin.student.edit',
    'admin.user-groups.index',
    'admin.user-group.create',
    'admin.user-group.edit',

    // Message
    'admin.message',

    // Contacts
    'admin.contacts',

    // Blogs
    'admin.blogs',
    'admin.blog.create',
    'admin.blog.edit',
    'admin.blog.pending',
    'admin.blog.category',
    'admin.blog.settings',

    // Knowledge Base
    'admin.knowledge.base',
    'admin.articles',
    'admin.articles.create',

    // Exams (Advanced Exam System)
    'admin.exam.index',
    'admin.exam.create',
    'admin.exam.edit',
    'admin.exam_category.index',
    'admin.exam_questions.index',
    'admin.exam_question.create',
    'admin.exam_question.edit',
    'admin.exam_question.import',
    'admin.exam_comment.index',
    'admin.exam_result.index',
    'admin.exam_result.detail',
    'admin.exam_reports',

    // Licenses
    'admin.license-types.index',
    'admin.license-type.create',
    'admin.license-type.edit',
    'admin.user-licenses.index',
    'admin.user-license.create',
    'admin.user-license.edit',
    'admin.user-license.show',
    'admin.user-license.manual-credit',
    'admin.tiers',
    'admin.tier.assignments',
    'admin.tier.assignment.history',
    'admin.in.person.trainings',
    'admin.in.person.training.create',
    'admin.in.person.training.edit',
    'admin.in.person.training.registrations',

    // Settings
    'admin.system.settings',
    'admin.website.settings',
    'admin.payment.settings',
    'admin.manage.language',
    'admin.language.phrase.edit',
    'admin.notification.settings',
    'admin.live.class.settings',
    'admin.certificate.settings',
    'admin.player.settings',
    'admin.vimeo.settings',
    'admin.open.ai.settings',
    'admin.pages',
    'admin.seo.settings',
    'admin.about',
    'admin.manage.profile',
];

// Use the model directly - it will handle JSON encoding via the cast
$permission = App\Models\Permission::updateOrCreate(
    ['admin_id' => $adminId],
    ['permissions' => $allPermissions]  // Pass array directly, not json_encode!
);

echo "Admin permissions added for user ID: $adminId\n";
echo "Total permissions: " . count($allPermissions) . "\n";
echo "Permission record ID: " . $permission->id . "\n";
echo "You can now access /admin/dashboard\n";

// Verify
$check = App\Models\Permission::where('admin_id', $adminId)->first();
echo "\nVerification - stored permissions count: " . count($check->permissions) . "\n";
