<script setup>
import {computed} from "vue";
import {Link} from "@inertiajs/vue3";
import TeacherLayout from "../../Layouts/TeacherLayout.vue";

const title = [{label: "Dashboard", href: route("teacher.dashboard")}];

const props = defineProps({
    teacher: Object,
    classes: Array,
    recentAttendance: Array,
    recentGrades: Array,
    announcements: Array,
    stats: Object,
    idCard: {
        type: Object,
        default: null,
    },
});

const getCurrentTime = () => {
    const now = new Date();
    const hours = now.getHours();
    if (hours < 12) return 'Good Morning';
    if (hours < 18) return 'Good Afternoon';
    return 'Good Evening';
};
</script>

<template>
    <TeacherLayout :title="title" :id-card="idCard">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
            <!-- Welcome Section -->
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-md overflow-hidden border border-gray-200 dark:border-gray-700">
                <div class="absolute inset-0 opacity-5">
                    <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, currentColor 1px, transparent 0); background-size: 40px 40px;"></div>
                </div>
                
                <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-blue-500/10 via-cyan-500/10 to-teal-500/10 rounded-full blur-3xl"></div>
                
                <div class="relative z-10 p-8 md:p-10">
                    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                        <div class="flex-1">
                            <div class="flex items-center gap-4 mb-3">
                                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center shadow-lg">
                                    <i class="fas fa-chalkboard-teacher text-white text-2xl"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">{{ getCurrentTime() }}</p>
                                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">
                                        {{ teacher?.user?.full_name || 'Teacher' }}
                                    </h1>
                                    <p class="text-gray-600 dark:text-gray-400">
                                        Employee ID: {{ teacher?.employee_id || 'N/A' }} | {{ teacher?.subject_specialization || 'N/A' }}
                                    </p>
                                </div>
                            </div>
                            <p class="text-gray-600 dark:text-gray-300 text-lg">
                                Welcome to your Teacher Portal - Manage your classes and students
                            </p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-blue-900/30 dark:to-cyan-900/30 rounded-xl px-5 py-3 border border-blue-200 dark:border-blue-800">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-calendar-day text-blue-600 dark:text-blue-400"></i>
                                    <div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">Today</p>
                                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ new Date().toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="h-1.5 bg-gradient-to-r from-blue-500 to-blue-600"></div>
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="w-14 h-14 rounded-xl bg-blue-100 dark:bg-blue-900/40 flex items-center justify-center">
                                <i class="fas fa-book-reader text-blue-600 dark:text-blue-400 text-2xl"></i>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Total</p>
                                <p class="text-3xl font-bold text-blue-600 dark:text-blue-400">
                                    {{ stats?.total_classes || 0 }}
                                </p>
                            </div>
                        </div>
                        <h3 class="text-gray-700 dark:text-gray-300 font-semibold text-lg">My Classes</h3>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="h-1.5 bg-gradient-to-r from-emerald-500 to-emerald-600"></div>
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="w-14 h-14 rounded-xl bg-emerald-100 dark:bg-emerald-900/40 flex items-center justify-center">
                                <i class="fas fa-user-graduate text-emerald-600 dark:text-emerald-400 text-2xl"></i>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Total</p>
                                <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-400">
                                    {{ stats?.total_students || 0 }}
                                </p>
                            </div>
                        </div>
                        <h3 class="text-gray-700 dark:text-gray-300 font-semibold text-lg">Students</h3>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="h-1.5 bg-gradient-to-r from-purple-500 to-purple-600"></div>
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="w-14 h-14 rounded-xl bg-purple-100 dark:bg-purple-900/40 flex items-center justify-center">
                                <i class="fas fa-clipboard-check text-purple-600 dark:text-purple-400 text-2xl"></i>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Records</p>
                                <p class="text-3xl font-bold text-purple-600 dark:text-purple-400">
                                    {{ stats?.total_attendance || 0 }}
                                </p>
                            </div>
                        </div>
                        <h3 class="text-gray-700 dark:text-gray-300 font-semibold text-lg">Attendance</h3>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="h-1.5 bg-gradient-to-r from-amber-500 to-amber-600"></div>
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="w-14 h-14 rounded-xl bg-amber-100 dark:bg-amber-900/40 flex items-center justify-center">
                                <i class="fas fa-chart-line text-amber-600 dark:text-amber-400 text-2xl"></i>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Records</p>
                                <p class="text-3xl font-bold text-amber-600 dark:text-amber-400">
                                    {{ stats?.total_grades || 0 }}
                                </p>
                            </div>
                        </div>
                        <h3 class="text-gray-700 dark:text-gray-300 font-semibold text-lg">Grades</h3>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- My Classes -->
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-cyan-500 p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                <i class="fas fa-book-reader text-white"></i>
                            </div>
                            <h2 class="text-xl font-bold text-white">My Classes</h2>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div v-if="classes && classes.length > 0" class="space-y-4">
                            <div
                                v-for="classItem in classes"
                                :key="classItem.id"
                                class="p-4 rounded-lg bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 hover:shadow-md transition-shadow"
                            >
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-blue-900 dark:text-blue-300 text-lg mb-1">
                                            {{ classItem.name || 'N/A' }}
                                        </h3>
                                        <p class="text-sm text-blue-700 dark:text-blue-400 mb-2">
                                            Code: {{ classItem.code || 'N/A' }} | Year: {{ classItem.academic_year || 'N/A' }}
                                        </p>
                                        <div class="flex items-center gap-4 text-sm text-blue-600 dark:text-blue-400">
                                            <span>
                                                <i class="fas fa-user-graduate mr-1"></i>
                                                {{ classItem.enrollments?.length || 0 }} Students
                                            </span>
                                            <span>
                                                <i class="fas fa-calendar mr-1"></i>
                                                {{ classItem.status || 'N/A' }}
                                            </span>
                                        </div>
                                    </div>
                                    <span :class="[
                                        'inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium',
                                        classItem.status === 'active' 
                                            ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300'
                                            : 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300'
                                    ]">
                                        <i :class="classItem.status === 'active' ? 'fas fa-check' : 'fas fa-pause'"></i>
                                        {{ classItem.status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div v-else class="text-center py-8">
                            <i class="fas fa-book-reader text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
                            <p class="text-gray-500 dark:text-gray-400">No classes assigned yet.</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Announcements -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gradient-to-r from-rose-500 to-pink-500 p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                <i class="fas fa-bullhorn text-white"></i>
                            </div>
                            <h2 class="text-xl font-bold text-white">Announcements</h2>
                        </div>
                    </div>
                    
                    <div class="p-4">
                        <div v-if="announcements && announcements.length > 0" class="space-y-3">
                            <div
                                v-for="announcement in announcements"
                                :key="announcement.id"
                                class="p-3 rounded-lg bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800"
                            >
                                <h4 class="font-semibold text-rose-900 dark:text-rose-300 text-sm mb-1">
                                    {{ announcement.title }}
                                </h4>
                                <p class="text-xs text-rose-700 dark:text-rose-400 line-clamp-2 mb-2">
                                    {{ announcement.content }}
                                </p>
                                <div class="flex items-center justify-between text-xs text-rose-600 dark:text-rose-500">
                                    <span>{{ announcement.class_model?.name || 'General' }}</span>
                                    <span>{{ announcement.created_at ? new Date(announcement.created_at).toLocaleDateString() : 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        <div v-else class="text-center py-6">
                            <i class="fas fa-bullhorn text-3xl text-gray-300 dark:text-gray-600 mb-2"></i>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">No announcements</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Attendance and Grades -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Attendance -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-500 to-pink-500 p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                <i class="fas fa-clipboard-check text-white"></i>
                            </div>
                            <h2 class="text-xl font-bold text-white">Recent Attendance</h2>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div v-if="recentAttendance && recentAttendance.length > 0" class="space-y-3">
                            <div
                                v-for="attendance in recentAttendance"
                                :key="attendance.id"
                                class="p-4 rounded-lg bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800"
                            >
                                <div class="flex items-start justify-between mb-2">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <h4 class="font-semibold text-purple-900 dark:text-purple-300">
                                                {{ attendance.student?.user?.full_name || 'N/A' }}
                                            </h4>
                                            <span class="text-xs text-purple-600 dark:text-purple-400">
                                                ({{ attendance.class_model?.name || 'N/A' }})
                                            </span>
                                        </div>
                                        <p class="text-sm text-purple-700 dark:text-purple-400">
                                            {{ attendance.date ? new Date(attendance.date).toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: 'numeric' }) : 'N/A' }}
                                        </p>
                                    </div>
                                    <span :class="[
                                        'inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium',
                                        attendance.status === 'present' ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' :
                                        attendance.status === 'late' ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300' :
                                        attendance.status === 'excused' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300' :
                                        'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300'
                                    ]">
                                        <i :class="
                                            attendance.status === 'present' ? 'fas fa-check' :
                                            attendance.status === 'late' ? 'fas fa-clock' :
                                            attendance.status === 'excused' ? 'fas fa-info' :
                                            'fas fa-times'
                                        "></i>
                                        {{ attendance.status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div v-else class="text-center py-6">
                            <i class="fas fa-clipboard-check text-3xl text-gray-300 dark:text-gray-600 mb-2"></i>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">No attendance records</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Grades -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gradient-to-r from-amber-500 to-orange-500 p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                <i class="fas fa-chart-line text-white"></i>
                            </div>
                            <h2 class="text-xl font-bold text-white">Recent Grades</h2>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div v-if="recentGrades && recentGrades.length > 0" class="space-y-3">
                            <div
                                v-for="grade in recentGrades"
                                :key="grade.id"
                                class="p-4 rounded-lg bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800"
                            >
                                <div class="flex items-start justify-between mb-2">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <h4 class="font-semibold text-amber-900 dark:text-amber-300">
                                                {{ grade.assessment_name }}
                                            </h4>
                                            <span class="text-xs text-amber-600 dark:text-amber-400">
                                                ({{ grade.student?.user?.full_name || 'N/A' }})
                                            </span>
                                        </div>
                                        <p class="text-sm text-amber-700 dark:text-amber-400">
                                            {{ grade.class_model?.name || 'N/A' }}
                                        </p>
                                    </div>
                                    <span :class="[
                                        'inline-flex items-center px-2 py-1 rounded text-xs font-bold',
                                        grade.letter_grade === 'A' ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' :
                                        grade.letter_grade === 'B' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300' :
                                        grade.letter_grade === 'C' ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300' :
                                        grade.letter_grade === 'D' ? 'bg-orange-100 dark:bg-orange-900/30 text-orange-800 dark:text-orange-300' :
                                        'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300'
                                    ]">
                                        {{ grade.letter_grade }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-amber-600 dark:text-amber-400">
                                        {{ grade.score }}/{{ grade.max_score }} ({{ grade.percentage }}%)
                                    </span>
                                    <span class="text-amber-500 dark:text-amber-400">
                                        {{ grade.assessment_date ? new Date(grade.assessment_date).toLocaleDateString() : 'N/A' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div v-else class="text-center py-6">
                            <i class="fas fa-chart-line text-3xl text-gray-300 dark:text-gray-600 mb-2"></i>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">No grades available</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </TeacherLayout>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

