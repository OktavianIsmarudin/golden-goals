<?php

namespace App\Http\Controllers;

use App\Models\ActivityProgress;
use App\Models\Course;
use App\Models\CourseActivity;
use App\Models\CourseActivitySubmission;
use App\Models\CourseEnrollment;
use App\Models\CourseSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use App\Models\StudentMentorRequest;
use App\Models\MentorSlot;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $availableSlots = collect();
        $availableCourses = collect();
        $mentorSlots = collect();
        $mentorRequests = collect();
        $mentorStudents = collect();
        $courses = $user->isRole('mentor')
            ? $user->courses()->withCount(['enrollments as active_enrollments_count' => fn ($query) => $query->where('status', 'active')])->with('sections.activities')->latest()->get()
            : Course::query()->where('is_active', true)
                ->whereHas('enrollments', fn ($query) => $query->where('student_id', $user->id)->where('status', 'active'))
                ->with('mentor', 'sections.activities')->latest()->get();

        if ($user->isRole('student')) {
            $requestedCourseIds = StudentMentorRequest::query()
                ->where('student_id', $user->id)
                ->whereIn('status', ['pending', 'approved'])
                ->whereNotNull('course_id')
                ->pluck('course_id');
            $availableCourses = Course::query()
                ->where('is_active', true)
                ->with('mentor')
                ->withCount(['enrollments as active_enrollments_count' => fn ($query) => $query->where('status', 'active')])
                ->orderBy('intake_day')
                ->orderBy('title')
                ->get()
                ->filter(fn (Course $course) => $course->active_enrollments_count < $course->capacity)
                ->reject(fn (Course $course) => $requestedCourseIds->contains($course->id))
                ->values();
        } elseif ($user->isRole('mentor')) {
            $mentorSlots = $user->mentorSlots()
                ->withCount(['requests as reserved_count' => fn ($query) => $query->whereIn('status', ['pending', 'approved'])])
                ->latest()
                ->get();
            $mentorStudents = $user->mentorRequests()
                ->with('student')
                ->where('status', 'approved')
                ->latest()
                ->get();
            $mentorRequests = $user->mentorRequests()
                ->with('student', 'slot', 'course')
                ->where('status', 'pending')
                ->latest()
                ->get();
        }

        return view('elearning.courses', compact('courses', 'availableSlots', 'availableCourses', 'mentorSlots', 'mentorRequests', 'mentorStudents'));
    }

    public function requestMentor(Request $request): RedirectResponse
    {
        $data = $request->validate(['mentor_slot_id' => ['required', 'exists:mentor_slots,id']]);
        $slot = MentorSlot::query()
            ->whereKey($data['mentor_slot_id'])
            ->where('is_active', true)
            ->withCount(['requests as reserved_count' => fn ($query) => $query->whereIn('status', ['pending', 'approved'])])
            ->firstOrFail();
        abort_if($slot->reserved_count >= $slot->capacity, 422, 'Kuota slot ini sudah penuh.');
        $existingRequest = StudentMentorRequest::query()
            ->where('student_id', $request->user()->id)
            ->where('intake_day', $slot->intake_day)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();
        if ($existingRequest) {
            return back()->with('status', 'Anda sudah mengajukan mentor pada periode ini.');
        }

        StudentMentorRequest::updateOrCreate(
            ['student_id' => $request->user()->id, 'intake_day' => $slot->intake_day, 'status' => 'pending'],
            ['mentor_id' => $slot->mentor_id, 'mentor_slot_id' => $slot->id]
        );

        return back()->with('status', 'Pengajuan mentor berhasil dikirim.');
    }

    public function requestCourse(Request $request): RedirectResponse
    {
        $data = $request->validate(['course_id' => ['required', 'exists:courses,id']]);
        $course = Course::query()
            ->whereKey($data['course_id'])
            ->where('is_active', true)
            ->withCount(['enrollments as active_enrollments_count' => fn ($query) => $query->where('status', 'active')])
            ->firstOrFail();

        if ($course->active_enrollments_count >= $course->capacity) {
            return back()->with('status', 'Kapasitas course ini sudah penuh.');
        }

        $existingRequest = StudentMentorRequest::query()
            ->where('student_id', $request->user()->id)
            ->where('course_id', $course->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();
        if ($existingRequest) {
            return back()->with('status', 'Anda sudah mengajukan course ini.');
        }

        StudentMentorRequest::create([
            'student_id' => $request->user()->id,
            'mentor_id' => $course->mentor_id,
            'mentor_slot_id' => null,
            'course_id' => $course->id,
            'intake_day' => $course->intake_day,
            'status' => 'pending',
        ]);

        return back()->with('status', 'Pengajuan course berhasil dikirim kepada mentor.');
    }

    public function show(Request $request, Course $course): View
    {
        $this->authorizeCourse($request, $course);
        $course->load('mentor', 'sections.activities.submissions.student', 'enrollments.student');
        $progress = $request->user()->isRole('student')
            ? ActivityProgress::query()->where('student_id', $request->user()->id)->pluck('completed_at', 'course_activity_id')
            : collect();
        $submissions = $request->user()->isRole('student')
            ? CourseActivitySubmission::query()->where('student_id', $request->user()->id)->get()->keyBy('course_activity_id')
            : collect();

        return view('elearning.course', compact('course', 'progress', 'submissions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'intake_day' => ['required', Rule::in([10, 25])],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);
        $data['capacity'] = $data['capacity'] ?? 1;
        $course = $request->user()->courses()->create($data);
        StudentMentorRequest::query()
            ->where('mentor_id', $request->user()->id)
            ->where('intake_day', $course->intake_day)
            ->where('status', 'approved')
            ->each(fn (StudentMentorRequest $requestItem) => CourseEnrollment::firstOrCreate([
                'course_id' => $course->id,
                'student_id' => $requestItem->student_id,
            ], ['status' => 'active']));
        return redirect()->route('elearning.courses.show', $course)->with('status', 'Course berhasil dibuat.');
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeMentorCourse($request, $course);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string'],
            'capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'is_active' => ['required', 'boolean'],
        ]);
        $course->update($data);

        return back()->with('status', 'Course berhasil diperbarui.');
    }

    public function destroy(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeMentorCourse($request, $course);
        $course->delete();

        return redirect()->route('elearning.courses')
            ->with('status', 'Course berhasil dihapus beserta seluruh konten dan enrollmennya.');
    }

    public function storeSection(Request $request, Course $course): RedirectResponse
    {
        $this->authorizeMentorCourse($request, $course);
        $data = $request->validate(['title' => ['required', 'string', 'max:160']]);
        $course->sections()->create(['title' => $data['title'], 'sort_order' => $course->sections()->count()]);
        return back()->with('status', 'Section berhasil ditambahkan.');
    }

    public function destroySection(Request $request, CourseSection $section): RedirectResponse
    {
        $section->load('course');
        $this->authorizeMentorCourse($request, $section->course);
        $section->delete();

        return redirect()->route('elearning.courses.show', $section->course)
            ->with('status', 'Bagian course dan seluruh kontennya berhasil dihapus.');
    }

    public function storeActivity(Request $request, CourseSection $section): RedirectResponse
    {
        $section->load('course');
        $this->authorizeMentorCourse($request, $section->course);
        $data = $request->validate([
            'type' => ['required', Rule::in(['video', 'file', 'text', 'assignment', 'schedule'])],
            'title' => ['required', 'string', 'max:160'],
            'body' => ['nullable', 'string'],
            'url' => ['nullable', 'url', 'max:2048'],
            'file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,mp4,webm,pdf,doc,docx', 'max:51200'],
            'deadline' => ['nullable', 'date'],
            'late_tolerance_value' => ['nullable', 'integer', 'min:0'],
            'late_tolerance_unit' => [Rule::in(['seconds', 'minutes', 'hours', 'days'])],
        ]);
        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('course-activities');
            $data['file_name'] = $request->file('file')->getClientOriginalName();
        }
        $multipliers = ['seconds' => 1, 'minutes' => 60, 'hours' => 3600, 'days' => 86400];
        $data['late_tolerance_seconds'] = ($data['late_tolerance_value'] ?? 0) * $multipliers[$data['late_tolerance_unit'] ?? 'seconds'];
        $data['sort_order'] = $section->activities()->count();
        unset($data['file'], $data['late_tolerance_value'], $data['late_tolerance_unit']);
        $section->activities()->create($data);
        return back()->with('status', 'Konten berhasil ditambahkan.');
    }

    public function complete(Request $request, CourseActivity $activity): RedirectResponse
    {
        $course = $activity->section()->with('course')->firstOrFail()->course;
        $this->authorizeStudentCourse($request, $course);
        ActivityProgress::updateOrCreate(
            ['course_activity_id' => $activity->id, 'student_id' => $request->user()->id],
            ['completed_at' => now()]
        );
        return back()->with('status', 'Aktivitas ditandai selesai.');
    }

    public function submit(Request $request, CourseActivity $activity): RedirectResponse
    {
        $course = $activity->section()->with('course')->firstOrFail()->course;
        $this->authorizeStudentCourse($request, $course);
        $data = $request->validate([
            'answer' => ['nullable', 'string'],
            'url' => ['nullable', 'url', 'max:2048'],
            'file' => ['nullable', 'file', 'max:51200'],
        ]);
        abort_unless(array_filter([$data['answer'] ?? null, $data['url'] ?? null, $request->file('file')]), 422);
        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('course-submissions');
        }
        $submittedAt = now();
        $deadline = $activity->deadline;
        $delta = $deadline ? $submittedAt->diffInSeconds($deadline, false) : 0;
        $late = $deadline && $submittedAt->greaterThan($deadline->copy()->addSeconds($activity->late_tolerance_seconds));
        $data['student_id'] = $request->user()->id;
        $data['submitted_at'] = $submittedAt;
        $data['is_late'] = $late;
        $data['deadline_delta_seconds'] = $delta;
        unset($data['file']);
        CourseActivitySubmission::updateOrCreate(
            ['course_activity_id' => $activity->id, 'student_id' => $request->user()->id],
            $data
        );
        ActivityProgress::updateOrCreate(
            ['course_activity_id' => $activity->id, 'student_id' => $request->user()->id],
            ['completed_at' => now()]
        );
        return back()->with('status', $late ? 'Tugas dikumpulkan melewati batas waktu.' : 'Tugas berhasil dikumpulkan tepat waktu.');
    }

    public function downloadSubmission(Request $request, CourseActivitySubmission $submission)
    {
        $submission->load('activity.section.course');
        $course = $submission->activity->section->course;
        abort_unless($request->user()->isRole('super_admin') || $course->mentor_id === $request->user()->id, 403);
        abort_unless($submission->file_path && Storage::exists($submission->file_path), 404);

        return Storage::download($submission->file_path);
    }

    private function authorizeCourse(Request $request, Course $course): void
    {
        $allowed = $request->user()->isRole('super_admin')
            || $course->mentor_id === $request->user()->id
            || CourseEnrollment::query()->where('course_id', $course->id)->where('student_id', $request->user()->id)->where('status', 'active')->exists();
        abort_unless($allowed, 403);
    }

    private function authorizeMentorCourse(Request $request, Course $course): void
    {
        abort_unless($request->user()->isRole('mentor') && $course->mentor_id === $request->user()->id, 403);
    }

    private function authorizeStudentCourse(Request $request, Course $course): void
    {
        abort_unless($request->user()->isRole('student'), 403);
        abort_unless(CourseEnrollment::query()->where('course_id', $course->id)->where('student_id', $request->user()->id)->where('status', 'active')->exists(), 403);
    }
}
