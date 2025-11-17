<?php

namespace App\Plugin\AdminSidebar;

use App\Plugin\Interface\Plugin;
use App\Plugin\ModelView\MenuItem;

class SchoolManagement extends Plugin
{
    public function sidebar(): MenuItem
    {
        $teachers = MenuItem::create("Teachers")
            ->route("admin.teachers.index")
            ->active(["admin/teachers/*"]);

        $students = MenuItem::create("Students")
            ->route("admin.students.index")
            ->active(["admin/students/*"]);

        $parents = MenuItem::create("Parents")
            ->route("admin.parents.index")
            ->active(["admin/parents/*"]);

        $subjects = MenuItem::create("Subjects")
            ->route("admin.subjects.index")
            ->active(["admin/subjects/*"]);

        $classes = MenuItem::create("Classes")
            ->route("admin.classes.index")
            ->active(["admin/classes/*"]);

        $enrollments = MenuItem::create("Enrollments")
            ->route("admin.enrollments.index")
            ->active(["admin/enrollments/*"]);

        $assessments = MenuItem::create("Assessments")
            ->route("admin.assessments.index")
            ->active(["admin/assessments/*"]);

        $idCards = MenuItem::create("ID Cards")
            ->route("admin.id-cards.index")
            ->active(["admin/id-cards/*"]);

        $timetables = MenuItem::create("Timetables")
            ->route("admin.timetables.index")
            ->active(["admin/timetables/*"]);

        $promotions = MenuItem::create("Promotions")
            ->route("admin.promotions.index")
            ->active(["admin/promotions/*"]);

        $fees = MenuItem::create("Fees")
            ->route("admin.fees.index")
            ->active(["admin/fees/*", "admin/fee-payments/*"]);

        $children = [$teachers, $students, $parents, $subjects, $classes, $enrollments, $assessments, $idCards, $timetables, $promotions, $fees];
        $activePaths = array_merge(...array_map(fn($item) => $item->getActivePath(), $children));
        $icon = <<<HTML
            <i class="fa-solid fa-school"></i>
        HTML;

        return MenuItem::create("School Management")
            ->route("admin.teachers.index")
            ->icon($icon)
            ->active($activePaths)
            ->addChildren($children);
    }
}

