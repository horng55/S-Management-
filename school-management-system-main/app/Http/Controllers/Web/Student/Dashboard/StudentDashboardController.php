<?php

namespace App\Http\Controllers\Web\Student\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;
use App\Models\Enrollment;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Announcement;
use App\Models\IdCard;
use Inertia\Inertia;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)
            ->with(['user', 'enrollments.classModel.teachers.user', 'grades.classModel', 'attendances.classModel'])
            ->first();

        if (!$student) {
            Auth::logout();
            return redirect()->route('student.login')
                ->withErrors(['email' => 'Student record not found.']);
        }

        // Get enrolled classes
        $enrollments = $student->enrollments()
            ->where('status', 'active')
            ->with('classModel.teachers.user')
            ->latest()
            ->get();

        // Get recent grades (last 10)
        $recentGrades = $student->grades()
            ->with('classModel')
            ->latest('assessment_date')
            ->limit(10)
            ->get();

        // Get recent attendance (last 10)
        $recentAttendance = $student->attendances()
            ->with('classModel')
            ->latest('date')
            ->limit(10)
            ->get();

        // Get class announcements
        $classIds = $enrollments->pluck('class_id')->toArray();
        $announcements = Announcement::whereIn('class_id', $classIds)
            ->with('classModel')
            ->latest()
            ->limit(5)
            ->get();

        // Get active ID card
        $idCard = IdCard::where('student_id', $student->id)
            ->where('status', 'active')
            ->with('student.user')
            ->latest('issue_date')
            ->first();

        // Calculate statistics
        $stats = [
            'total_classes' => $enrollments->count(),
            'total_grades' => $student->grades()->count(),
            'present_count' => $student->attendances()->where('status', 'present')->count(),
            'total_attendance' => $student->attendances()->count(),
        ];

        return Inertia::render('Student/Dashboard', [
            'student' => $student,
            'enrollments' => $enrollments,
            'recentGrades' => $recentGrades,
            'recentAttendance' => $recentAttendance,
            'announcements' => $announcements,
            'stats' => $stats,
            'idCard' => $idCard,
        ]);
    }
}
