<script setup>
import App from "../Layouts/App.vue";
import {useGlobalStore} from "../Global/Global.js";
import {computed} from 'vue';
import {Link} from '@inertiajs/vue3';

const title = [{label: "Dashboard", href: route("dashboard.index")}];
const store = useGlobalStore();

// Get current admin info
const currentAdmin = store.currentAdmin;

const props = defineProps({
    stats: Object,
    recentEnrollments: Array,
    recentAnnouncements: Array,
    pendingPayments: Array,
});

// Stats cards with real data from backend
const statsCards = computed(() => [
    {
        icon: 'fas fa-chalkboard-teacher',
        label: 'Teachers',
        value: props.stats?.total_teachers || 0,
        route: 'admin.teachers.index',
        color: 'from-blue-500 to-blue-600',
        bgColor: 'bg-blue-50 dark:bg-blue-900/20',
        iconBg: 'bg-blue-100 dark:bg-blue-900/40',
        iconColor: 'text-blue-600 dark:text-blue-400',
        borderColor: 'border-blue-200 dark:border-blue-800'
    },
    {
        icon: 'fas fa-user-graduate',
        label: 'Students',
        value: props.stats?.total_students || 0,
        route: 'admin.students.index',
        color: 'from-emerald-500 to-emerald-600',
        bgColor: 'bg-emerald-50 dark:bg-emerald-900/20',
        iconBg: 'bg-emerald-100 dark:bg-emerald-900/40',
        iconColor: 'text-emerald-600 dark:text-emerald-400',
        borderColor: 'border-emerald-200 dark:border-emerald-800'
    },
    {
        icon: 'fas fa-users',
        label: 'Parents',
        value: props.stats?.total_parents || 0,
        route: 'admin.parents.index',
        color: 'from-indigo-500 to-indigo-600',
        bgColor: 'bg-indigo-50 dark:bg-indigo-900/20',
        iconBg: 'bg-indigo-100 dark:bg-indigo-900/40',
        iconColor: 'text-indigo-600 dark:text-indigo-400',
        borderColor: 'border-indigo-200 dark:border-indigo-800'
    },
    {
        icon: 'fas fa-book-reader',
        label: 'Active Classes',
        value: props.stats?.total_classes || 0,
        route: 'admin.classes.index',
        color: 'from-amber-500 to-amber-600',
        bgColor: 'bg-amber-50 dark:bg-amber-900/20',
        iconBg: 'bg-amber-100 dark:bg-amber-900/40',
        iconColor: 'text-amber-600 dark:text-amber-400',
        borderColor: 'border-amber-200 dark:border-amber-800'
    },
    {
        icon: 'fas fa-clipboard-list',
        label: 'Enrollments',
        value: props.stats?.total_enrollments || 0,
        route: 'admin.enrollments.index',
        color: 'from-teal-500 to-teal-600',
        bgColor: 'bg-teal-50 dark:bg-teal-900/20',
        iconBg: 'bg-teal-100 dark:bg-teal-900/40',
        iconColor: 'text-teal-600 dark:text-teal-400',
        borderColor: 'border-teal-200 dark:border-teal-800'
    },
    {
        icon: 'fas fa-bullhorn',
        label: 'Announcements',
        value: props.stats?.total_announcements || 0,
        route: 'admin.announcements.index',
        color: 'from-rose-500 to-rose-600',
        bgColor: 'bg-rose-50 dark:bg-rose-900/20',
        iconBg: 'bg-rose-100 dark:bg-rose-900/40',
        iconColor: 'text-rose-600 dark:text-rose-400',
        borderColor: 'border-rose-200 dark:border-rose-800'
    },
    {
        icon: 'fas fa-book',
        label: 'Subjects',
        value: props.stats?.total_subjects || 0,
        route: 'admin.subjects.index',
        color: 'from-green-500 to-green-600',
        bgColor: 'bg-green-50 dark:bg-green-900/20',
        iconBg: 'bg-green-100 dark:bg-green-900/40',
        iconColor: 'text-green-600 dark:text-green-400',
        borderColor: 'border-green-200 dark:border-green-800'
    },
    {
        icon: 'fas fa-money-bill-wave',
        label: 'Fees',
        value: props.stats?.total_fees || 0,
        route: 'admin.fees.index',
        color: 'from-yellow-500 to-amber-500',
        bgColor: 'bg-yellow-50 dark:bg-yellow-900/20',
        iconBg: 'bg-yellow-100 dark:bg-yellow-900/40',
        iconColor: 'text-yellow-600 dark:text-yellow-400',
        borderColor: 'border-yellow-200 dark:border-yellow-800'
    },
    {
        icon: 'fas fa-percentage',
        label: 'Attendance Rate',
        value: `${props.stats?.attendance_rate || 0}%`,
        route: 'admin.attendances.index',
        color: 'from-cyan-500 to-blue-500',
        bgColor: 'bg-cyan-50 dark:bg-cyan-900/20',
        iconBg: 'bg-cyan-100 dark:bg-cyan-900/40',
        iconColor: 'text-cyan-600 dark:text-cyan-400',
        borderColor: 'border-cyan-200 dark:border-cyan-800'
    },
    {
        icon: 'fas fa-chart-line',
        label: 'Avg Grade',
        value: `${props.stats?.average_grade || 0}%`,
        route: 'admin.grades.index',
        color: 'from-purple-500 to-pink-500',
        bgColor: 'bg-purple-50 dark:bg-purple-900/20',
        iconBg: 'bg-purple-100 dark:bg-purple-900/40',
        iconColor: 'text-purple-600 dark:text-purple-400',
        borderColor: 'border-purple-200 dark:border-purple-800'
    }
]);

const quickActions = [
    { 
        icon: 'fas fa-user-plus', 
        label: 'Add Teacher', 
        route: 'admin.teachers.create', 
        color: 'blue',
        description: 'Register a new teacher'
    },
    { 
        icon: 'fas fa-user-graduate', 
        label: 'Add Student', 
        route: 'admin.students.create', 
        color: 'emerald',
        description: 'Enroll a new student'
    },
    { 
        icon: 'fas fa-book', 
        label: 'Create Class', 
        route: 'admin.classes.create', 
        color: 'amber',
        description: 'Set up a new class'
    },
    { 
        icon: 'fas fa-bullhorn', 
        label: 'New Announcement', 
        route: 'admin.announcements.create', 
        color: 'rose',
        description: 'Post an announcement'
    }
];

const getCurrentTime = () => {
    const now = new Date();
    const hours = now.getHours();
    if (hours < 12) return 'Good Morning';
    if (hours < 18) return 'Good Afternoon';
    return 'Good Evening';
};
</script>

<template>
    <App :title="title">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
            
            <!-- Welcome Section -->
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-md overflow-hidden border border-gray-200 dark:border-gray-700">
                <!-- Background Pattern -->
                <div class="absolute inset-0 opacity-5">
                    <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, currentColor 1px, transparent 0); background-size: 40px 40px;"></div>
                </div>
                
                <!-- Gradient Overlay -->
                <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-blue-500/10 via-emerald-500/10 to-teal-500/10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-72 h-72 bg-gradient-to-tr from-indigo-500/10 via-purple-500/10 to-pink-500/10 rounded-full blur-3xl"></div>
                
                <div class="relative z-10 p-8 md:p-10">
                    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                        <div class="flex-1">
                            <div class="flex items-center gap-4 mb-3">
                                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-emerald-500 rounded-2xl flex items-center justify-center shadow-lg">
                                    <i class="fas fa-graduation-cap text-white text-2xl"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">{{ getCurrentTime() }}</p>
                                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white">
                                        {{ currentAdmin?.full_name || 'Admin' }}
                                    </h1>
                                </div>
                            </div>
                            <p class="text-gray-600 dark:text-gray-300 text-lg">
                                Welcome to your School Management Dashboard
                            </p>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="bg-gradient-to-br from-blue-50 to-emerald-50 dark:from-blue-900/30 dark:to-emerald-900/30 rounded-xl px-5 py-3 border border-blue-200 dark:border-blue-800">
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
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                <Link 
                    v-for="(stat, index) in statsCards" 
                    :key="index"
                    :href="route(stat.route)"
                    class="group relative bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-md transition-all duration-300 overflow-hidden border border-gray-200 dark:border-gray-700 hover:-translate-y-1"
                >
                    <!-- Top Accent Bar -->
                    <div :class="['h-1.5 bg-gradient-to-r', stat.color]"></div>
                    
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div :class="['w-14 h-14 rounded-xl flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3', stat.iconBg]">
                                <i :class="[stat.icon, stat.iconColor, 'text-2xl']"></i>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Total</p>
                                <p :class="['text-3xl font-bold', stat.iconColor]">
                                    {{ typeof stat.value === 'string' ? stat.value : stat.value.toLocaleString() }}
                                </p>
                            </div>
                        </div>
                        <h3 class="text-gray-700 dark:text-gray-300 font-semibold text-lg">{{ stat.label }}</h3>
                        <div class="mt-3 flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 transition-colors">
                            <span>View all</span>
                            <i class="fas fa-arrow-right transform group-hover:translate-x-1 transition-transform"></i>
                        </div>
                    </div>
                    
                    <!-- Hover Effect -->
                    <div :class="['absolute inset-0 bg-gradient-to-br opacity-0 group-hover:opacity-5 transition-opacity duration-300', stat.color]"></div>
                </Link>
            </div>

            <!-- Pending Payments Alert -->
            <div v-if="pendingPayments && pendingPayments.length > 0" class="bg-gradient-to-r from-red-50 to-orange-50 dark:from-red-900/20 dark:to-orange-900/20 border-l-4 border-red-500 rounded-lg p-4">
                <div class="flex items-start gap-3">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-red-500 text-2xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-red-900 dark:text-red-300 mb-2">
                            Pending Fee Payments ({{ pendingPayments.length }})
                        </h3>
                        <div class="space-y-2">
                            <div
                                v-for="payment in pendingPayments"
                                :key="payment.id"
                                class="flex items-center justify-between p-2 bg-white dark:bg-gray-800 rounded"
                            >
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white">
                                        {{ payment.fee?.name || 'N/A' }} - {{ payment.student?.user?.full_name || 'N/A' }}
                                    </p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        Due: {{ payment.due_date ? new Date(payment.due_date).toLocaleDateString() : 'N/A' }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-red-600 dark:text-red-400">
                                        ${{ parseFloat(payment.remaining_amount || 0).toFixed(2) }}
                                    </p>
                                    <span :class="[
                                        'inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-medium',
                                        payment.status === 'overdue' ? 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300' :
                                        payment.status === 'partial' ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300' :
                                        'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300'
                                    ]">
                                        {{ payment.status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <Link
                            :href="route('admin.fee-payments.index', { status: 'pending' })"
                            class="mt-3 inline-flex items-center gap-2 text-sm font-medium text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300"
                        >
                            View All Pending Payments
                            <i class="fas fa-arrow-right"></i>
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & System Info -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                
                <!-- Quick Actions -->
                <div class="lg:col-span-1 bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-emerald-500 p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                <i class="fas fa-bolt text-white"></i>
                            </div>
                            <h2 class="text-xl font-bold text-white">Quick Actions</h2>
                        </div>
                    </div>
                    
                    <div class="p-4 space-y-2">
                        <Link 
                            v-for="(action, index) in quickActions" 
                            :key="index"
                            :href="route(action.route)"
                            class="group flex items-center gap-4 p-4 rounded-lg bg-gray-50 dark:bg-gray-700/50 hover:bg-gray-100 dark:hover:bg-gray-700 transition-all duration-300 border border-transparent hover:border-gray-200 dark:hover:border-gray-600"
                        >
                            <div :class="[
                                'w-12 h-12 rounded-lg flex items-center justify-center transition-all duration-300 group-hover:scale-110',
                                action.color === 'blue' ? 'bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400' :
                                action.color === 'emerald' ? 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400' :
                                action.color === 'amber' ? 'bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400' :
                                'bg-rose-100 dark:bg-rose-900/40 text-rose-600 dark:text-rose-400'
                            ]">
                                <i :class="[action.icon, 'text-lg']"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                    {{ action.label }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ action.description }}</p>
                            </div>
                            <i class="fas fa-chevron-right text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-400 group-hover:translate-x-1 transition-all"></i>
                        </Link>
                    </div>
                </div>

                <!-- System Information -->
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-500 p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                <i class="fas fa-info-circle text-white"></i>
                            </div>
                            <h2 class="text-xl font-bold text-white">System Overview</h2>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="p-5 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 border border-blue-200 dark:border-blue-800">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 bg-blue-500/20 dark:bg-blue-500/30 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-server text-blue-600 dark:text-blue-400 text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Server Status</p>
                                        <div class="flex items-center gap-2">
                                            <span class="w-2.5 h-2.5 bg-green-500 rounded-full animate-pulse shadow-lg shadow-green-500/50"></span>
                                            <p class="text-lg font-bold text-gray-900 dark:text-white">Online</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="p-5 rounded-xl bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 border border-purple-200 dark:border-purple-800">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 bg-purple-500/20 dark:bg-purple-500/30 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-database text-purple-600 dark:text-purple-400 text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Database</p>
                                        <div class="flex items-center gap-2">
                                            <span class="w-2.5 h-2.5 bg-green-500 rounded-full animate-pulse shadow-lg shadow-green-500/50"></span>
                                            <p class="text-lg font-bold text-gray-900 dark:text-white">Connected</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="p-5 rounded-xl bg-gradient-to-br from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-800/20 border border-amber-200 dark:border-amber-800">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 bg-amber-500/20 dark:bg-amber-500/30 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-shield-alt text-amber-600 dark:text-amber-400 text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Security</p>
                                        <p class="text-lg font-bold text-gray-900 dark:text-white">Active</p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-5 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900/20 dark:to-emerald-800/20 border border-emerald-200 dark:border-emerald-800">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 bg-emerald-500/20 dark:bg-emerald-500/30 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-clock text-emerald-600 dark:text-emerald-400 text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">System Uptime</p>
                                        <p class="text-lg font-bold text-gray-900 dark:text-white">99.9%</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <!-- Recent Enrollments -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gradient-to-r from-teal-500 to-cyan-500 p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                    <i class="fas fa-user-plus text-white"></i>
                                </div>
                                <h2 class="text-xl font-bold text-white">Recent Enrollments</h2>
                            </div>
                            <Link
                                :href="route('admin.enrollments.index')"
                                class="text-white/80 hover:text-white text-sm font-medium"
                            >
                                View All
                            </Link>
                        </div>
                    </div>
                    
                    <div class="p-4">
                        <div v-if="recentEnrollments && recentEnrollments.length > 0" class="space-y-3">
                            <div
                                v-for="enrollment in recentEnrollments"
                                :key="enrollment.id"
                                class="p-3 rounded-lg bg-teal-50 dark:bg-teal-900/20 border border-teal-200 dark:border-teal-800"
                            >
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <p class="font-semibold text-teal-900 dark:text-teal-300">
                                            {{ enrollment.student?.user?.full_name || 'N/A' }}
                                        </p>
                                        <p class="text-sm text-teal-700 dark:text-teal-400">
                                            {{ enrollment.class_model?.name || 'N/A' }}
                                        </p>
                                        <p class="text-xs text-teal-600 dark:text-teal-500 mt-1">
                                            {{ enrollment.enrollment_date ? new Date(enrollment.enrollment_date).toLocaleDateString() : 'N/A' }}
                                        </p>
                                    </div>
                                    <span :class="[
                                        'inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-medium',
                                        enrollment.status === 'active' 
                                            ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300'
                                            : 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300'
                                    ]">
                                        {{ enrollment.status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div v-else class="text-center py-6">
                            <i class="fas fa-user-plus text-3xl text-gray-300 dark:text-gray-600 mb-2"></i>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">No recent enrollments</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Announcements -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="bg-gradient-to-r from-rose-500 to-pink-500 p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                    <i class="fas fa-bullhorn text-white"></i>
                                </div>
                                <h2 class="text-xl font-bold text-white">Recent Announcements</h2>
                            </div>
                            <Link
                                :href="route('admin.announcements.index')"
                                class="text-white/80 hover:text-white text-sm font-medium"
                            >
                                View All
                            </Link>
                        </div>
                    </div>
                    
                    <div class="p-4">
                        <div v-if="recentAnnouncements && recentAnnouncements.length > 0" class="space-y-3">
                            <div
                                v-for="announcement in recentAnnouncements"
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
                            <p class="text-gray-500 dark:text-gray-400 text-sm">No recent announcements</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fee Payment Statistics -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="bg-gradient-to-r from-yellow-500 to-amber-500 p-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center">
                                <i class="fas fa-money-bill-wave text-white"></i>
                            </div>
                            <h2 class="text-xl font-bold text-white">Fee Payment Overview</h2>
                        </div>
                        <Link
                            :href="route('admin.fee-payments.index')"
                            class="text-white/80 hover:text-white text-sm font-medium"
                        >
                            View All Payments
                        </Link>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div class="text-center p-4 rounded-lg bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800">
                            <p class="text-sm text-yellow-600 dark:text-yellow-400 mb-1">Total Fees</p>
                            <p class="text-2xl font-bold text-yellow-900 dark:text-yellow-300">
                                ${{ parseFloat(stats?.total_fee_amount || 0).toFixed(2) }}
                            </p>
                        </div>
                        <div class="text-center p-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800">
                            <p class="text-sm text-green-600 dark:text-green-400 mb-1">Total Collected</p>
                            <p class="text-2xl font-bold text-green-900 dark:text-green-300">
                                ${{ parseFloat(stats?.total_paid || 0).toFixed(2) }}
                            </p>
                        </div>
                        <div class="text-center p-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                            <p class="text-sm text-red-600 dark:text-red-400 mb-1">Pending Amount</p>
                            <p class="text-2xl font-bold text-red-900 dark:text-red-300">
                                ${{ parseFloat(stats?.total_pending || 0).toFixed(2) }}
                            </p>
                        </div>
                        <div class="text-center p-4 rounded-lg bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800">
                            <p class="text-sm text-blue-600 dark:text-blue-400 mb-1">Pending Count</p>
                            <p class="text-2xl font-bold text-blue-900 dark:text-blue-300">
                                {{ stats?.pending_payments_count || 0 }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </App>
</template>

<style scoped>
/* Text gradient support */
.bg-clip-text {
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}
</style>
