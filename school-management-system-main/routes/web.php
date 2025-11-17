<?php

use App\Http\Controllers\Web\Admin\Auth\AuthController;
use App\Http\Controllers\Web\Admin\Auth\RegisteredController;
use App\Http\Controllers\Web\Admin\Banner\BannerController;
use App\Http\Controllers\Web\Admin\Brand\BrandController;
use App\Http\Controllers\Web\Admin\Category\CategoriesController;
use App\Http\Controllers\Web\Admin\Dashboard\DashboardController;
use App\Http\Controllers\Web\Admin\Post\PostController;
use App\Http\Controllers\Web\Admin\Product\ProductController;
use App\Http\Controllers\Web\Admin\Province\GoogleLocationController;
use App\Http\Controllers\Web\Admin\Province\ProvinceController;
use App\Http\Controllers\Web\Admin\Service\ServiceController;
use App\Http\Controllers\Web\Admin\Slideshow\SlideShowController;
use App\Http\Controllers\Web\Admin\SubCategory\SubCategoriesController;
use App\Http\Controllers\Web\Admin\Subscription\AdminPlanController;
use App\Http\Controllers\Web\Admin\Subscription\AdminSubscriptionController;
use App\Http\Controllers\Web\Admin\Subscription\AdminUserSubscriptionController;
// use App\Http\Controllers\Web\Admin\Security\LoginLogController;
use App\Http\Controllers\Web\Admin\User\UserController;
use App\Http\Controllers\Web\Admin\Teacher\TeacherController;
use App\Http\Controllers\Web\Admin\Student\StudentController;
use App\Http\Controllers\Web\Admin\Parent\ParentController;
use App\Http\Controllers\Web\Admin\Class\ClassController;
use App\Http\Controllers\Web\Admin\Enrollment\EnrollmentController;
use App\Http\Controllers\Web\Admin\Attendance\AttendanceController;
use App\Http\Controllers\Web\Admin\Grade\GradeController;
use App\Http\Controllers\Web\Admin\Announcement\AnnouncementController;
use App\Http\Controllers\Web\Admin\Message\MessageController;
use App\Http\Controllers\Web\Admin\IdCard\IdCardController;
use App\Http\Controllers\Web\Admin\Timetable\TimetableController;
use App\Http\Controllers\Web\Admin\Promotion\PromotionController as AdminPromotionController;
use App\Http\Controllers\Web\Admin\Report\ReportController;
use App\Http\Controllers\Web\Admin\Role\RoleController;
use App\Http\Controllers\Web\Admin\Fee\FeeController;
use App\Http\Controllers\Web\Admin\Event\EventController as AdminEventController;
use App\Http\Controllers\Web\Admin\Guest\GuestController as AdminGuestController;
use App\Http\Controllers\Web\Front\About\AboutController;
use App\Http\Controllers\Web\Front\Contact\ContactController;
use App\Http\Controllers\Web\Front\FrontController;
use App\Http\Controllers\Web\Front\Function\FunctionController;
use App\Http\Controllers\Web\Front\Privacy\PrivacyController;
use App\Http\Controllers\Web\Front\ShowcaseController;
use App\Http\Controllers\Web\Front\Promotion\PromotionController as FrontPromotionController;
use App\Http\Controllers\Web\User\Auth\UserAuthController;
use App\Http\Controllers\Web\User\Auth\UserEmailVerifiedController;
use App\Http\Controllers\Web\User\Dashboard\UserDashboardController;
use App\Http\Controllers\Web\User\Event\UserEventController;
use App\Http\Controllers\Web\User\Guest\UserGuestController;
use App\Http\Controllers\Web\User\Invite\UserInviteController;
use App\Http\Controllers\Web\User\Setting\UserSettingController;
use App\Http\Controllers\Web\User\Subscription\UserSubscriptionController;
use App\Http\Controllers\Web\Student\Auth\StudentAuthController;
use App\Http\Controllers\Web\Parent\Auth\ParentAuthController;
use App\Http\Middleware\CheckUserSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Homepage - Shows login options
Route::get('/', [\App\Http\Controllers\Web\Front\FrontController::class, 'index'])->name('home');

// Language switching
Route::post('/language/switch', [\App\Http\Controllers\Web\LanguageController::class, 'switch'])->name('language.switch');

// Frontend Routes

Route::prefix('user')->group(function () {
    Route::get('/login', [UserAuthController::class, 'create'])->name('login');
    Route::post('/login', [UserAuthController::class, 'login'])->name('login.store');

    Route::get('/register', [UserAuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [UserAuthController::class, 'register'])->name('register.store');

    Route::middleware('user')->group(function () {
        // Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [UserAuthController::class, 'logout'])->name('logout');

        // Route::get('/setting', [UserSettingController::class, 'index'])->name('setting');
        // Route::post('/setting', [UserSettingController::class, 'save'])->name('setting.save');
    });
});

// Teacher Authentication Routes
Route::prefix('teacher')->group(function () {
    Route::get('/login', [\App\Http\Controllers\Web\Teacher\Auth\TeacherAuthController::class, 'create'])->name('teacher.login');
    Route::post('/login', [\App\Http\Controllers\Web\Teacher\Auth\TeacherAuthController::class, 'login'])->name('teacher.login.store');

    Route::middleware(['auth', \App\Http\Middleware\TeacherHandleInertiaRequests::class])->group(function () {
        Route::post('/logout', [\App\Http\Controllers\Web\Teacher\Auth\TeacherAuthController::class, 'logout'])->name('teacher.logout');
        Route::get('/dashboard', [\App\Http\Controllers\Web\Teacher\Dashboard\TeacherDashboardController::class, 'index'])->name('teacher.dashboard');
        
        // Teacher Grades Management
        Route::get('/grades', [\App\Http\Controllers\Web\Teacher\Grade\TeacherGradeController::class, 'index'])->name('teacher.grades.index');
        Route::get('/grades/create', [\App\Http\Controllers\Web\Teacher\Grade\TeacherGradeController::class, 'create'])->name('teacher.grades.create');
        Route::post('/grades', [\App\Http\Controllers\Web\Teacher\Grade\TeacherGradeController::class, 'store'])->name('teacher.grades.store');
        Route::get('/grades/{id}/edit', [\App\Http\Controllers\Web\Teacher\Grade\TeacherGradeController::class, 'edit'])->name('teacher.grades.edit');
        Route::put('/grades/{id}', [\App\Http\Controllers\Web\Teacher\Grade\TeacherGradeController::class, 'update'])->name('teacher.grades.update');
        
        // Teacher Attendance Management
        Route::get('/attendances', [\App\Http\Controllers\Web\Teacher\Attendance\TeacherAttendanceController::class, 'index'])->name('teacher.attendances.index');
        Route::get('/attendances/create', [\App\Http\Controllers\Web\Teacher\Attendance\TeacherAttendanceController::class, 'create'])->name('teacher.attendances.create');
        Route::post('/attendances', [\App\Http\Controllers\Web\Teacher\Attendance\TeacherAttendanceController::class, 'store'])->name('teacher.attendances.store');
        Route::get('/attendances/{id}/edit', [\App\Http\Controllers\Web\Teacher\Attendance\TeacherAttendanceController::class, 'edit'])->name('teacher.attendances.edit');
        Route::put('/attendances/{id}', [\App\Http\Controllers\Web\Teacher\Attendance\TeacherAttendanceController::class, 'update'])->name('teacher.attendances.update');
        
        // Teacher Assessment Management
        Route::get('/assessments', [\App\Http\Controllers\Web\Teacher\Assessment\TeacherAssessmentController::class, 'index'])->name('teacher.assessments.index');
        Route::get('/assessments/create', [\App\Http\Controllers\Web\Teacher\Assessment\TeacherAssessmentController::class, 'create'])->name('teacher.assessments.create');
        Route::post('/assessments', [\App\Http\Controllers\Web\Teacher\Assessment\TeacherAssessmentController::class, 'store'])->name('teacher.assessments.store');
        Route::get('/assessments/{id}/edit', [\App\Http\Controllers\Web\Teacher\Assessment\TeacherAssessmentController::class, 'edit'])->name('teacher.assessments.edit');
        Route::put('/assessments/{id}', [\App\Http\Controllers\Web\Teacher\Assessment\TeacherAssessmentController::class, 'update'])->name('teacher.assessments.update');
        Route::delete('/assessments/{id}', [\App\Http\Controllers\Web\Teacher\Assessment\TeacherAssessmentController::class, 'destroy'])->name('teacher.assessments.destroy');
        
        // Teacher Classes
        Route::get('/classes', [\App\Http\Controllers\Web\Teacher\Class\TeacherClassController::class, 'index'])->name('teacher.classes.index');
        Route::get('/classes/{id}', [\App\Http\Controllers\Web\Teacher\Class\TeacherClassController::class, 'show'])->name('teacher.classes.show');
        
        // Teacher Students
        Route::get('/students', [\App\Http\Controllers\Web\Teacher\Student\TeacherStudentController::class, 'index'])->name('teacher.students.index');
        Route::get('/students/{id}', [\App\Http\Controllers\Web\Teacher\Student\TeacherStudentController::class, 'show'])->name('teacher.students.show');
        
        // Teacher Timetable
        Route::get('/timetable', [\App\Http\Controllers\Web\Teacher\Timetable\TeacherTimetableController::class, 'index'])->name('teacher.timetable.index');
        
        // Teacher Announcements
        Route::get('/announcements', [\App\Http\Controllers\Web\Teacher\Announcement\TeacherAnnouncementController::class, 'index'])->name('teacher.announcements.index');
        Route::get('/announcements/{id}', [\App\Http\Controllers\Web\Teacher\Announcement\TeacherAnnouncementController::class, 'show'])->name('teacher.announcements.show');
    });
});

// Student Authentication Routes
Route::prefix('student')->group(function () {
    Route::get('/login', [StudentAuthController::class, 'create'])->name('student.login');
    Route::post('/login', [StudentAuthController::class, 'login'])->name('student.login.store');

    Route::middleware(['auth', \App\Http\Middleware\StudentHandleInertiaRequests::class])->group(function () {
        Route::post('/logout', [StudentAuthController::class, 'logout'])->name('student.logout');
        Route::get('/dashboard', [\App\Http\Controllers\Web\Student\Dashboard\StudentDashboardController::class, 'index'])->name('student.dashboard');
        
        // Student Classes
        Route::get('/classes', [\App\Http\Controllers\Web\Student\Class\StudentClassController::class, 'index'])->name('student.classes.index');
        Route::get('/classes/{id}', [\App\Http\Controllers\Web\Student\Class\StudentClassController::class, 'show'])->name('student.classes.show');
        
        // Student Grades
        Route::get('/grades', [\App\Http\Controllers\Web\Student\Grade\StudentGradeController::class, 'index'])->name('student.grades.index');
        
        // Student Attendance
        Route::get('/attendances', [\App\Http\Controllers\Web\Student\Attendance\StudentAttendanceController::class, 'index'])->name('student.attendances.index');
        
        // Student Timetable
        Route::get('/timetable', [\App\Http\Controllers\Web\Student\Timetable\StudentTimetableController::class, 'index'])->name('student.timetable.index');
        
        // Student Announcements
        Route::get('/announcements', [\App\Http\Controllers\Web\Student\Announcement\StudentAnnouncementController::class, 'index'])->name('student.announcements.index');
        Route::get('/announcements/{id}', [\App\Http\Controllers\Web\Student\Announcement\StudentAnnouncementController::class, 'show'])->name('student.announcements.show');
    });
});

// Parent Authentication Routes
Route::prefix('parent')->group(function () {
    Route::get('/login', [ParentAuthController::class, 'create'])->name('parent.login');
    Route::post('/login', [ParentAuthController::class, 'login'])->name('parent.login.store');

    Route::middleware(['auth', \App\Http\Middleware\ParentHandleInertiaRequests::class])->group(function () {
        Route::post('/logout', [ParentAuthController::class, 'logout'])->name('parent.logout');
        Route::get('/dashboard', [\App\Http\Controllers\Web\Parent\Dashboard\ParentDashboardController::class, 'index'])->name('parent.dashboard');
    });
});

Route::prefix('admin')->group(function () {

    // Admin Authentication Routes
    Route::get('/login', [AuthController::class, 'create'])->name('admin.index');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.store');

//    Route::get('/register', [RegisteredController::class, 'create'])->name('admin.register.index');
//    Route::post('/register', [RegisteredController::class, 'store'])->name('admin.register.store');

    // Admin Authenticated Routes (using auth middleware)
    Route::middleware('admin')->group(function () {
        // Dashboard Route
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

        // UserSidebar Management Routes
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/user/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/user/store', [UserController::class, 'store'])->name('users.store');
        Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
        Route::post('/user/update/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/user/delete/{id}', [UserController::class, 'delete'])->name('users.delete');

        // Teachers Management
        Route::resource('teachers', TeacherController::class)->names([
            'index' => 'admin.teachers.index',
            'create' => 'admin.teachers.create',
            'store' => 'admin.teachers.store',
            'show' => 'admin.teachers.show',
            'edit' => 'admin.teachers.edit',
            'update' => 'admin.teachers.update',
            'destroy' => 'admin.teachers.destroy',
        ]);

        // Students Management
        Route::resource('students', StudentController::class)->names([
            'index' => 'admin.students.index',
            'create' => 'admin.students.create',
            'store' => 'admin.students.store',
            'show' => 'admin.students.show',
            'edit' => 'admin.students.edit',
            'update' => 'admin.students.update',
            'destroy' => 'admin.students.destroy',
        ]);

        // Parents Management
        Route::resource('parents', ParentController::class)->names([
            'index' => 'admin.parents.index',
            'create' => 'admin.parents.create',
            'store' => 'admin.parents.store',
            'show' => 'admin.parents.show',
            'edit' => 'admin.parents.edit',
            'update' => 'admin.parents.update',
            'destroy' => 'admin.parents.destroy',
        ]);

        // Subjects Management
        Route::resource('subjects', \App\Http\Controllers\Web\Admin\Subject\SubjectController::class)->names([
            'index' => 'admin.subjects.index',
            'create' => 'admin.subjects.create',
            'store' => 'admin.subjects.store',
            'show' => 'admin.subjects.show',
            'edit' => 'admin.subjects.edit',
            'update' => 'admin.subjects.update',
            'destroy' => 'admin.subjects.destroy',
        ]);

        // Roles Management
        Route::resource('roles', RoleController::class)->names([
            'index' => 'admin.roles.index',
            'create' => 'admin.roles.create',
            'store' => 'admin.roles.store',
            'show' => 'admin.roles.show',
            'edit' => 'admin.roles.edit',
            'update' => 'admin.roles.update',
            'destroy' => 'admin.roles.destroy',
        ]);

        // Fees Management
        Route::resource('fees', FeeController::class)->names([
            'index' => 'admin.fees.index',
            'create' => 'admin.fees.create',
            'store' => 'admin.fees.store',
            'show' => 'admin.fees.show',
            'edit' => 'admin.fees.edit',
            'update' => 'admin.fees.update',
            'destroy' => 'admin.fees.destroy',
        ]);
        
        // Fee Payments
        Route::get('/fees/{id}/payments/create', [FeeController::class, 'createPayment'])->name('admin.fees.payments.create');
        Route::post('/fees/{id}/payments', [FeeController::class, 'storePayment'])->name('admin.fees.payments.store');
        Route::get('/fees/{feeId}/payments/{paymentId}/record', [FeeController::class, 'recordPayment'])->name('admin.fees.payments.record');
        Route::put('/fees/{feeId}/payments/{paymentId}', [FeeController::class, 'updatePayment'])->name('admin.fees.payments.update');
        Route::get('/fee-payments/{id}', [FeeController::class, 'showPayment'])->name('admin.fee-payments.show');
        Route::get('/fee-payments', [FeeController::class, 'paymentsIndex'])->name('admin.fee-payments.index');

        // Classes Management
        Route::resource('classes', ClassController::class)->names([
            'index' => 'admin.classes.index',
            'create' => 'admin.classes.create',
            'store' => 'admin.classes.store',
            'show' => 'admin.classes.show',
            'edit' => 'admin.classes.edit',
            'update' => 'admin.classes.update',
            'destroy' => 'admin.classes.destroy',
        ]);

        // Enrollments Management
        Route::resource('enrollments', EnrollmentController::class)->names([
            'index' => 'admin.enrollments.index',
            'create' => 'admin.enrollments.create',
            'store' => 'admin.enrollments.store',
            'show' => 'admin.enrollments.show',
            'edit' => 'admin.enrollments.edit',
            'update' => 'admin.enrollments.update',
            'destroy' => 'admin.enrollments.destroy',
        ]);

        // Attendance Management
        Route::resource('attendances', AttendanceController::class)->names([
            'index' => 'admin.attendances.index',
            'create' => 'admin.attendances.create',
            'store' => 'admin.attendances.store',
            'show' => 'admin.attendances.show',
            'edit' => 'admin.attendances.edit',
            'update' => 'admin.attendances.update',
            'destroy' => 'admin.attendances.destroy',
        ]);

        // Grades Management
        Route::resource('grades', GradeController::class)->names([
            'index' => 'admin.grades.index',
            'create' => 'admin.grades.create',
            'store' => 'admin.grades.store',
            'show' => 'admin.grades.show',
            'edit' => 'admin.grades.edit',
            'update' => 'admin.grades.update',
            'destroy' => 'admin.grades.destroy',
        ]);

        // Assessments Management
        Route::get('/assessments', [\App\Http\Controllers\Web\Admin\Assessment\AssessmentController::class, 'index'])->name('admin.assessments.index');
        Route::get('/assessments/{id}', [\App\Http\Controllers\Web\Admin\Assessment\AssessmentController::class, 'show'])->name('admin.assessments.show');
        Route::delete('/assessments/{id}', [\App\Http\Controllers\Web\Admin\Assessment\AssessmentController::class, 'destroy'])->name('admin.assessments.destroy');

        // ID Cards Management
        Route::resource('id-cards', IdCardController::class)->names([
            'index' => 'admin.id-cards.index',
            'create' => 'admin.id-cards.create',
            'store' => 'admin.id-cards.store',
            'show' => 'admin.id-cards.show',
            'edit' => 'admin.id-cards.edit',
            'update' => 'admin.id-cards.update',
            'destroy' => 'admin.id-cards.destroy',
        ]);

        // Timetables Management
        Route::resource('timetables', TimetableController::class)->names([
            'index' => 'admin.timetables.index',
            'create' => 'admin.timetables.create',
            'store' => 'admin.timetables.store',
            'show' => 'admin.timetables.show',
            'edit' => 'admin.timetables.edit',
            'update' => 'admin.timetables.update',
            'destroy' => 'admin.timetables.destroy',
        ]);

        // Promotions Management
        Route::get('/promotions/bulk-promote', [AdminPromotionController::class, 'bulkPromoteView'])->name('admin.promotions.bulk-promote');
        Route::post('/promotions/bulk-promote', [AdminPromotionController::class, 'bulkPromote'])->name('admin.promotions.bulk-promote.store');
        Route::post('/promotions/{id}/approve', [AdminPromotionController::class, 'approve'])->name('admin.promotions.approve');
        Route::post('/promotions/{id}/reject', [AdminPromotionController::class, 'reject'])->name('admin.promotions.reject');
        Route::resource('promotions', AdminPromotionController::class)->names([
            'index' => 'admin.promotions.index',
            'create' => 'admin.promotions.create',
            'store' => 'admin.promotions.store',
            'show' => 'admin.promotions.show',
            'destroy' => 'admin.promotions.destroy',
        ]);

        // Reports Management
        Route::get('/reports/generate/student-performance', [ReportController::class, 'generateStudentPerformance'])->name('admin.reports.generate.student-performance');
        Route::get('/reports/generate/class-performance', [ReportController::class, 'generateClassPerformance'])->name('admin.reports.generate.class-performance');
        Route::get('/reports/generate/attendance', [ReportController::class, 'generateAttendance'])->name('admin.reports.generate.attendance');
        Route::get('/reports/generate/grade-distribution', [ReportController::class, 'generateGradeDistribution'])->name('admin.reports.generate.grade-distribution');
        Route::get('/reports/generate/teacher-workload', [ReportController::class, 'generateTeacherWorkload'])->name('admin.reports.generate.teacher-workload');
        Route::get('/reports/generate/enrollment', [ReportController::class, 'generateEnrollment'])->name('admin.reports.generate.enrollment');
        Route::resource('reports', ReportController::class)->names([
            'index' => 'admin.reports.index',
            'create' => 'admin.reports.create',
            'show' => 'admin.reports.show',
            'destroy' => 'admin.reports.destroy',
        ]);

        // Announcements Management
        Route::resource('announcements', AnnouncementController::class)->names([
            'index' => 'admin.announcements.index',
            'create' => 'admin.announcements.create',
            'store' => 'admin.announcements.store',
            'show' => 'admin.announcements.show',
            'edit' => 'admin.announcements.edit',
            'update' => 'admin.announcements.update',
            'destroy' => 'admin.announcements.destroy',
        ]);

        // Messages Management
        Route::get('/messages/mark-read/{id}', [MessageController::class, 'markAsRead'])->name('admin.messages.markRead');
        Route::resource('messages', MessageController::class)->names([
            'index' => 'admin.messages.index',
            'create' => 'admin.messages.create',
            'store' => 'admin.messages.store',
            'show' => 'admin.messages.show',
            'edit' => 'admin.messages.edit',
            'update' => 'admin.messages.update',
            'destroy' => 'admin.messages.destroy',
        ]);

        // Logout Route
        Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

        // Security: Login Logs
        Route::get('/login-logs', [\App\Http\Controllers\Web\Admin\Security\LoginLogController::class, 'index'])->name('loginlogs.index');
    });
});
