<?php

namespace App\Http\Controllers\Web\Admin\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\ParentUser;
use App\Models\ClassModel;
use App\Models\Enrollment;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Announcement;
use App\Models\FeePayment;
use App\Models\Fee;
use App\Models\Subject;
use App\Models\Timetable;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic counts
        $totalTeachers = Teacher::count();
        $totalStudents = Student::count();
        $totalParents = ParentUser::count();
        $totalClasses = ClassModel::where('status', 'active')->count();
        $totalEnrollments = Enrollment::where('status', 'active')->count();
        $totalAnnouncements = Announcement::count();
        $totalSubjects = Subject::where('status', 'active')->count();
        $totalFees = Fee::where('status', 'active')->count();

        // Attendance statistics
        $totalAttendance = Attendance::count();
        $presentCount = Attendance::where('status', 'present')->count();
        $attendanceRate = $totalAttendance > 0 ? round(($presentCount / $totalAttendance) * 100, 1) : 0;

        // Fee payment statistics
        $totalFeeAmount = FeePayment::sum('amount');
        $totalPaid = FeePayment::where('status', 'paid')->sum('amount_paid');
        $totalPending = FeePayment::whereIn('status', ['pending', 'overdue', 'partial'])->sum('remaining_amount');
        $pendingPaymentsCount = FeePayment::whereIn('status', ['pending', 'overdue', 'partial'])->count();
        $paidPaymentsCount = FeePayment::where('status', 'paid')->count();

        // Grade statistics
        $totalGrades = Grade::count();
        $averageGrade = Grade::avg('percentage') ? round(Grade::avg('percentage'), 1) : 0;

        // Recent activities
        $recentEnrollments = Enrollment::with(['student.user', 'classModel'])
            ->latest()
            ->limit(5)
            ->get();

        $recentAnnouncements = Announcement::with('classModel')
            ->latest()
            ->limit(5)
            ->get();

        $pendingPayments = FeePayment::whereIn('status', ['pending', 'overdue', 'partial'])
            ->with(['fee', 'student.user'])
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get();

        $stats = [
            'total_users' => User::count(),
            'total_teachers' => $totalTeachers,
            'total_students' => $totalStudents,
            'total_parents' => $totalParents,
            'total_classes' => $totalClasses,
            'total_enrollments' => $totalEnrollments,
            'total_announcements' => $totalAnnouncements,
            'total_subjects' => $totalSubjects,
            'total_fees' => $totalFees,
            'total_attendance' => $totalAttendance,
            'present_count' => $presentCount,
            'attendance_rate' => $attendanceRate,
            'total_fee_amount' => $totalFeeAmount,
            'total_paid' => $totalPaid,
            'total_pending' => $totalPending,
            'pending_payments_count' => $pendingPaymentsCount,
            'paid_payments_count' => $paidPaymentsCount,
            'total_grades' => $totalGrades,
            'average_grade' => $averageGrade,
        ];

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'recentEnrollments' => $recentEnrollments,
            'recentAnnouncements' => $recentAnnouncements,
            'pendingPayments' => $pendingPayments,
        ]);
    }
}
