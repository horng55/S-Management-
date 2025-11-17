<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\ParentUser;
use App\Models\ClassModel;
use App\Models\Enrollment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@schoolme.com',
            'type' => 'admin',
            'status' => 'active',
            'verified' => true,
            'password' => Hash::make('password123'),
        ]);

        // Create Teachers
        $teachers = [
            [
                'name' => 'John Smith',
                'username' => 'jsmith',
                'email' => 'john.smith@schoolme.com',
                'employee_id' => 'T001',
                'subject_specialization' => 'Mathematics',
                'qualification' => 'M.Sc. Mathematics',
                'hire_date' => '2020-01-15',
            ],
            [
                'name' => 'Sarah Johnson',
                'username' => 'sjohnson',
                'email' => 'sarah.johnson@schoolme.com',
                'employee_id' => 'T002',
                'subject_specialization' => 'English Literature',
                'qualification' => 'M.A. English',
                'hire_date' => '2019-08-20',
            ],
            [
                'name' => 'Michael Chen',
                'username' => 'mchen',
                'email' => 'michael.chen@schoolme.com',
                'employee_id' => 'T003',
                'subject_specialization' => 'Science',
                'qualification' => 'Ph.D. Physics',
                'hire_date' => '2021-03-10',
            ],
        ];

        $createdTeachers = [];
        foreach ($teachers as $teacherData) {
            $user = User::create([
                'name' => $teacherData['name'],
                'username' => $teacherData['username'],
                'email' => $teacherData['email'],
                'type' => 'teacher',
                'status' => 'active',
                'verified' => true,
                'password' => Hash::make('password123'),
                'gender' => 'male',
            ]);

            $teacher = Teacher::create([
                'user_id' => $user->id,
                'employee_id' => $teacherData['employee_id'],
                'subject_specialization' => $teacherData['subject_specialization'],
                'qualification' => $teacherData['qualification'],
                'hire_date' => $teacherData['hire_date'],
                'status' => 'active',
            ]);

            $createdTeachers[] = $teacher;
        }

        // Create Parents
        $parents = [
            [
                'name' => 'David Williams',
                'username' => 'dwilliams',
                'email' => 'david.williams@example.com',
                'relationship' => 'Father',
                'address' => '123 Main Street, City',
                'emergency_contact' => '+855123456789',
            ],
            [
                'name' => 'Emily Brown',
                'username' => 'ebrown',
                'email' => 'emily.brown@example.com',
                'relationship' => 'Mother',
                'address' => '456 Oak Avenue, City',
                'emergency_contact' => '+855987654321',
            ],
            [
                'name' => 'Robert Davis',
                'username' => 'rdavis',
                'email' => 'robert.davis@example.com',
                'relationship' => 'Father',
                'address' => '789 Pine Road, City',
                'emergency_contact' => '+855112233445',
            ],
        ];

        $createdParents = [];
        foreach ($parents as $parentData) {
            $user = User::create([
                'name' => $parentData['name'],
                'username' => $parentData['username'],
                'email' => $parentData['email'],
                'type' => 'parent',
                'status' => 'active',
                'verified' => true,
                'password' => Hash::make('password123'),
            ]);

            $parent = ParentUser::create([
                'user_id' => $user->id,
                'relationship' => $parentData['relationship'],
                'address' => $parentData['address'],
                'emergency_contact' => ['phone' => $parentData['emergency_contact']],
            ]);

            $createdParents[] = $parent;
        }

        // Create Students
        $students = [
            [
                'name' => 'Emma Williams',
                'username' => 'ewilliams',
                'email' => 'emma.williams@schoolme.com',
                'student_id' => 'S001',
                'parent_id' => $createdParents[0]->id,
                'admission_date' => '2023-09-01',
                'gender' => 'female',
            ],
            [
                'name' => 'James Brown',
                'username' => 'jbrown',
                'email' => 'james.brown@schoolme.com',
                'student_id' => 'S002',
                'parent_id' => $createdParents[1]->id,
                'admission_date' => '2023-09-01',
                'gender' => 'male',
            ],
            [
                'name' => 'Sophia Davis',
                'username' => 'sdavis',
                'email' => 'sophia.davis@schoolme.com',
                'student_id' => 'S003',
                'parent_id' => $createdParents[2]->id,
                'admission_date' => '2023-09-01',
                'gender' => 'female',
            ],
            [
                'name' => 'Lucas Williams',
                'username' => 'lwilliams',
                'email' => 'lucas.williams@schoolme.com',
                'student_id' => 'S004',
                'parent_id' => $createdParents[0]->id,
                'admission_date' => '2024-09-01',
                'gender' => 'male',
            ],
            [
                'name' => 'Olivia Brown',
                'username' => 'obrown',
                'email' => 'olivia.brown@schoolme.com',
                'student_id' => 'S005',
                'parent_id' => $createdParents[1]->id,
                'admission_date' => '2024-09-01',
                'gender' => 'female',
            ],
        ];

        $createdStudents = [];
        foreach ($students as $studentData) {
            $user = User::create([
                'name' => $studentData['name'],
                'username' => $studentData['username'],
                'email' => $studentData['email'],
                'type' => 'student',
                'status' => 'active',
                'verified' => true,
                'password' => Hash::make('password123'),
                'gender' => $studentData['gender'],
            ]);

            $student = Student::create([
                'user_id' => $user->id,
                'parent_id' => $studentData['parent_id'],
                'student_id' => $studentData['student_id'],
                'admission_date' => $studentData['admission_date'],
                'status' => 'active',
            ]);

            $createdStudents[] = $student;
        }

        // Create Classes
        $currentYear = date('Y');
        $academicYear = ($currentYear - 1) . '-' . $currentYear;

        $classes = [
            [
                'name' => 'Grade 10A - Mathematics',
                'code' => 'MATH-10A',
                'teacher_id' => $createdTeachers[0]->id,
                'description' => 'Advanced Mathematics for Grade 10',
                'academic_year' => $academicYear,
                'max_students' => 30,
            ],
            [
                'name' => 'Grade 10A - English',
                'code' => 'ENG-10A',
                'teacher_id' => $createdTeachers[1]->id,
                'description' => 'English Literature for Grade 10',
                'academic_year' => $academicYear,
                'max_students' => 30,
            ],
            [
                'name' => 'Grade 10A - Science',
                'code' => 'SCI-10A',
                'teacher_id' => $createdTeachers[2]->id,
                'description' => 'General Science for Grade 10',
                'academic_year' => $academicYear,
                'max_students' => 30,
            ],
            [
                'name' => 'Grade 9B - Mathematics',
                'code' => 'MATH-9B',
                'teacher_id' => $createdTeachers[0]->id,
                'description' => 'Mathematics for Grade 9',
                'academic_year' => $academicYear,
                'max_students' => 25,
            ],
        ];

        $createdClasses = [];
        foreach ($classes as $classData) {
            $class = ClassModel::create([
                'name' => $classData['name'],
                'code' => $classData['code'],
                'teacher_id' => $classData['teacher_id'],
                'description' => $classData['description'],
                'academic_year' => $classData['academic_year'],
                'status' => 'active',
                'max_students' => $classData['max_students'],
            ]);

            $createdClasses[] = $class;
        }

        // Create Enrollments
        $enrollments = [
            ['student_id' => $createdStudents[0]->id, 'class_id' => $createdClasses[0]->id],
            ['student_id' => $createdStudents[0]->id, 'class_id' => $createdClasses[1]->id],
            ['student_id' => $createdStudents[0]->id, 'class_id' => $createdClasses[2]->id],
            ['student_id' => $createdStudents[1]->id, 'class_id' => $createdClasses[0]->id],
            ['student_id' => $createdStudents[1]->id, 'class_id' => $createdClasses[1]->id],
            ['student_id' => $createdStudents[2]->id, 'class_id' => $createdClasses[2]->id],
            ['student_id' => $createdStudents[2]->id, 'class_id' => $createdClasses[0]->id],
            ['student_id' => $createdStudents[3]->id, 'class_id' => $createdClasses[3]->id],
            ['student_id' => $createdStudents[4]->id, 'class_id' => $createdClasses[3]->id],
        ];

        foreach ($enrollments as $enrollmentData) {
            Enrollment::create([
                'student_id' => $enrollmentData['student_id'],
                'class_id' => $enrollmentData['class_id'],
                'enrollment_date' => now(),
                'status' => 'active',
            ]);
        }

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('📧 Admin Login: admin@schoolme.com / password123');
        $this->command->info('👨‍🏫 Created ' . count($createdTeachers) . ' teachers');
        $this->command->info('👨‍👩‍👧 Created ' . count($createdParents) . ' parents');
        $this->command->info('👨‍🎓 Created ' . count($createdStudents) . ' students');
        $this->command->info('📚 Created ' . count($createdClasses) . ' classes');
        $this->command->info('📝 Created ' . count($enrollments) . ' enrollments');
    }
}
