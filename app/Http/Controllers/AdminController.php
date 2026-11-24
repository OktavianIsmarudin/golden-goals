<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseActivity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isRole('super_admin'), 403);
        $mentorId = $request->integer('mentor_id') ?: null;

        $mentors = User::query()->where('role', 'mentor')
            ->withCount(['courses', 'mentorSlots'])
            ->with('courses')
            ->orderBy('name')
            ->get();
        $studentsQuery = User::query()->where('role', 'student');
        if ($mentorId) {
            $studentsQuery->where(function ($query) use ($mentorId) {
                $query->whereHas('courseEnrollments.course', fn ($course) => $course->where('mentor_id', $mentorId))
                    ->orWhereHas('studentRequests', fn ($requestQuery) => $requestQuery->where('mentor_id', $mentorId)->where('status', 'approved'));
            });
        }
        $students = $studentsQuery
            ->withCount('courseEnrollments')
            ->orderBy('name')
            ->get();
        $coursesQuery = Course::query()->with('mentor')->withCount(['enrollments as active_enrollments_count' => fn ($query) => $query->where('status', 'active')]);
        $assignmentsQuery = CourseActivity::query()
            ->where('type', 'assignment')
            ->with('section.course.mentor')
            ->withCount('submissions');
        if ($mentorId) {
            $coursesQuery->where('mentor_id', $mentorId);
            $assignmentsQuery->whereHas('section.course', fn ($course) => $course->where('mentor_id', $mentorId));
        }
        $courses = $coursesQuery->latest()->get();
        $assignments = $assignmentsQuery->latest()->get();
        $pendingNames = User::query()->where('role', 'student')->whereNotNull('pending_name')->orderBy('name')->get();

        return view('elearning.admin', compact('mentors', 'students', 'courses', 'assignments', 'mentorId', 'pendingNames'));
    }

    public function alumni(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $alumniQuery = User::query()
            ->where('role', 'student')
            ->where('student_status', 'alumni');
        if ($search !== '') {
            $alumniQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }
        $alumni = $alumniQuery->withCount('courseEnrollments')->orderBy('name')->get();

        return view('elearning.alumni', compact('alumni', 'search'));
    }
}
