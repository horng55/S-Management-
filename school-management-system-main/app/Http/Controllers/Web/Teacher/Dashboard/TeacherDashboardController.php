<?php

namespace App\Http\Controllers\Web\Teacher\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Teacher;
use App\Models\ClassModel;
use App\Models\Enrollment;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Announcement;
use App\Models\IdCard;
use Inertia\Inertia;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $teacher = Teacher::where('user_id', $user->id)
            ->with(['user', 'classes.enrollments.student.user', 'classes.teachers.user', 'classes.subjects'])
            ->first();

        if (!$teacher) {
            Auth::logout();
            return redirect()->route('teacher.login')
                ->withErrors(['email' => 'Teacher record not found.']);
        }

        // Get assigned classes
        $classes = $teacher->classes()
            ->select('classes.*')
            ->where('classes.status', 'active')
            ->with(['enrollments.student.user', 'teachers.user', 'subjects'])
            ->latest('classes.created_at')
            ->get();

        // Get all students in teacher's classes
        $classIds = $classes->pluck('id')->toArray();
        $totalStudents = Enrollment::whereIn('class_id', $classIds)
            ->where('status', 'active')
            ->distinct('student_id')
            ->count('student_id');

        // Get recent attendance records for teacher's classes (last 15)
        $recentAttendance = Attendance::whereIn('class_id', $classIds)
            ->with(['student.user', 'classModel'])
            ->latest('date')
            ->limit(15)
            ->get();

        // Get recent grades for teacher's classes (last 15)
        $recentGrades = Grade::whereIn('class_id', $classIds)
            ->with(['student.user', 'classModel'])
            ->latest('assessment_date')
            ->limit(15)
            ->get();

        // Get class announcements
        $announcements = Announcement::whereIn('class_id', $classIds)
            ->with('classModel')
            ->latest()
            ->limit(10)
            ->get();

        // Get active ID card
        $idCard = IdCard::where('teacher_id', $teacher->id)
            ->where('status', 'active')
            ->with('teacher.user')
            ->latest('issue_date')
            ->first();

        // Calculate statistics
        $stats = [
            'total_classes' => $classes->count(),
            'total_students' => $totalStudents,
            'total_attendance' => Attendance::whereIn('class_id', $classIds)->count(),
            'total_grades' => Grade::whereIn('class_id', $classIds)->count(),
        ];

        return Inertia::render('Teacher/Dashboard', [
            'teacher' => $teacher,
            'classes' => $classes,
            'recentAttendance' => $recentAttendance,
            'recentGrades' => $recentGrades,
            'announcements' => $announcements,
            'stats' => $stats,
            'idCard' => $idCard,
        ]);
    }
}
