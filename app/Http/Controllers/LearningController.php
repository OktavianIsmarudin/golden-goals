<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\LearningMaterial;
use App\Models\MentorSlot;
use App\Models\StudentMentorRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LearningController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $data = ['slots' => collect(), 'mentors' => collect(), 'requests' => collect(), 'approvedStudents' => collect(), 'materials' => collect(), 'assignments' => collect()];

        if ($user->isRole('mentor')) {
            $data['slots'] = $user->mentorSlots()->latest()->get();
            $data['requests'] = $user->mentorRequests()->with('student', 'slot')->where('status', 'pending')->latest()->get();
            $data['approvedStudents'] = $user->mentorRequests()->with('student')->where('status', 'approved')->latest()->get();
            $data['materials'] = $user->mentorMaterials()->latest()->get();
            $data['assignments'] = $user->mentorAssignments()->latest()->get();
        } elseif ($user->isRole('student')) {
            $data['mentors'] = \App\Models\User::query()->where('role', 'mentor')->orderBy('name')->get();
            $data['requests'] = $user->studentRequests()->with('mentor', 'slot')->latest()->get();
            $data['materials'] = LearningMaterial::query()->latest()->get();
            $data['assignments'] = Assignment::query()->latest()->get();
        }

        return view('elearning.dashboard', $data);
    }

    public function storeSlot(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'intake_day' => ['required', Rule::in([10, 25])],
            'weekday' => ['nullable', 'integer', 'between:0,6'],
            'starts_at' => ['required', 'date_format:H:i'],
            'ends_at' => ['required', 'date_format:H:i', 'after:starts_at'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);
        $request->user()->mentorSlots()->create($data);
        return back()->with('status', 'Slot mentor berhasil ditambahkan.');
    }

    public function updateSlot(Request $request, MentorSlot $slot): RedirectResponse
    {
        abort_unless($slot->mentor_id === $request->user()->id, 403);
        $data = $request->validate([
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'is_active' => ['required', 'boolean'],
        ]);
        $slot->update($data);

        return back()->with('status', 'Kuota mentor berhasil diperbarui.');
    }

    public function requestMentor(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mentor_id' => ['required', 'exists:users,id'],
            'intake_day' => ['required', Rule::in([10, 25])],
            'mentor_slot_id' => ['nullable', 'exists:mentor_slots,id'],
        ]);
        abort_unless(\App\Models\User::query()->whereKey($data['mentor_id'])->where('role', 'mentor')->exists(), 422);
        $existingRequest = StudentMentorRequest::query()
            ->where('student_id', $request->user()->id)
            ->where('intake_day', $data['intake_day'])
            ->whereIn('status', ['pending', 'approved'])
            ->exists();
        if ($existingRequest) {
            return back()->with('status', 'Anda sudah mengajukan mentor pada periode ini.');
        }
        $request->user()->studentRequests()->updateOrCreate(
            ['intake_day' => $data['intake_day'], 'status' => 'pending'],
            ['mentor_id' => $data['mentor_id'], 'mentor_slot_id' => $data['mentor_slot_id'] ?? null]
        );
        return back()->with('status', 'Request mentor berhasil dikirim.');
    }

    public function approveRequest(StudentMentorRequest $studentMentorRequest): RedirectResponse
    {
        abort_unless($studentMentorRequest->mentor_id === auth()->id() && $studentMentorRequest->status === 'pending', 403);
        if ($studentMentorRequest->course_id) {
            $course = Course::query()->whereKey($studentMentorRequest->course_id)->where('is_active', true)->first();
            if (!$course) {
                return back()->with('status', 'Course tidak tersedia.');
            }
            if ($course->enrollments()->where('status', 'active')->count() >= $course->capacity) {
                return back()->with('status', 'Kapasitas course sudah penuh.');
            }
        }
        DB::transaction(function () use ($studentMentorRequest) {
            if ($studentMentorRequest->course_id) {
                $course = Course::query()->whereKey($studentMentorRequest->course_id)->where('is_active', true)->first();
                if (!$course) {
                    return;
                }
                $activeCount = $course->enrollments()->where('status', 'active')->count();
                if ($activeCount >= $course->capacity) {
                    throw new \Symfony\Component\HttpKernel\Exception\HttpException(422, 'Kapasitas course sudah penuh.');
                }
            }
            $studentMentorRequest->update(['status' => 'approved', 'approved_at' => now()]);
            if ($studentMentorRequest->course_id) {
                CourseEnrollment::updateOrCreate([
                    'course_id' => $studentMentorRequest->course_id,
                    'student_id' => $studentMentorRequest->student_id,
                ], ['status' => 'active']);
                return;
            }
            Course::query()->where('mentor_id', $studentMentorRequest->mentor_id)
                ->where('intake_day', $studentMentorRequest->intake_day)
                ->where('is_active', true)
                ->each(function (Course $course) use ($studentMentorRequest) {
                    $activeCount = $course->enrollments()->where('status', 'active')->count();
                    abort_if($activeCount >= $course->capacity, 422, 'Kapasitas course pada periode ini sudah penuh.');
                    CourseEnrollment::updateOrCreate([
                        'course_id' => $course->id,
                        'student_id' => $studentMentorRequest->student_id,
                    ], ['status' => 'active']);
                });
        });
        return back()->with('status', 'Student berhasil disetujui.');
    }

    public function updateStudentStatus(Request $request, \App\Models\User $user): RedirectResponse
    {
        abort_unless($user->role === 'student', 404);
        abort_unless(
            $request->user()->isRole('super_admin')
                || StudentMentorRequest::query()->where('mentor_id', auth()->id())->where('student_id', $user->id)->where('status', 'approved')->exists(),
            403
        );
        $data = $request->validate(['student_status' => [Rule::in(['active', 'alumni'])]]);
        if ($data['student_status'] === 'active') {
            abort_unless($request->user()->isRole('super_admin'), 403);
        }
        $isSuperAdmin = $request->user()->isRole('super_admin');
        DB::transaction(function () use ($user, $data, $isSuperAdmin) {
            if ($data['student_status'] === 'alumni') {
                $user->update(['student_status' => 'alumni']);
                $user->courseEnrollments()->update(['status' => 'inactive']);
                StudentMentorRequest::query()
                    ->where('student_id', $user->id)
                    ->whereIn('status', ['pending', 'approved'])
                    ->delete();
                return;
            }

            if ($isSuperAdmin) {
                $user->update(['student_status' => 'active']);
                $user->courseEnrollments()->update(['status' => 'inactive']);
                StudentMentorRequest::query()
                    ->where('student_id', $user->id)
                    ->whereIn('status', ['pending', 'approved'])
                    ->delete();
            }
        });
        $message = $data['student_status'] === 'alumni'
            ? 'Student dinonaktifkan dan masuk ke daftar alumni.'
            : 'Student diaktifkan kembali dan dapat mengajukan course baru.';
        return back()->with('status', $message);
    }

    public function storeMaterial(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'body' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,mp4,webm', 'max:51200'],
        ]);
        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('learning-materials');
            $data['file_name'] = $request->file('file')->getClientOriginalName();
        }
        unset($data['file']);
        $request->user()->mentorMaterials()->create($data);
        return back()->with('status', 'Materi berhasil disimpan.');
    }

    public function storeAssignment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'instructions' => ['required', 'string'],
            'deadline' => ['required', 'date'],
            'late_tolerance_value' => ['required', 'integer', 'min:0'],
            'late_tolerance_unit' => [Rule::in(['seconds', 'minutes', 'hours', 'days'])],
        ]);
        $multipliers = ['seconds' => 1, 'minutes' => 60, 'hours' => 3600, 'days' => 86400];
        $data['late_tolerance_seconds'] = $data['late_tolerance_value'] * $multipliers[$data['late_tolerance_unit']];
        unset($data['late_tolerance_value'], $data['late_tolerance_unit']);
        $request->user()->mentorAssignments()->create($data);
        return back()->with('status', 'Assignment berhasil dibuat.');
    }

    public function submitAssignment(Request $request, Assignment $assignment): RedirectResponse
    {
        $data = $request->validate([
            'answer' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'max:51200'],
            'link' => ['nullable', 'url', 'max:2048'],
        ]);
        abort_unless(array_filter([$data['answer'] ?? null, $request->file('file'), $data['link'] ?? null]), 422);
        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('assignment-submissions');
        }
        $submittedAt = now();
        $deadline = Carbon::parse($assignment->deadline);
        $data['is_late'] = $submittedAt->greaterThan($deadline->copy()->addSeconds($assignment->late_tolerance_seconds));
        $data['submitted_at'] = $submittedAt;
        $data['student_id'] = $request->user()->id;
        unset($data['file']);
        AssignmentSubmission::updateOrCreate(['assignment_id' => $assignment->id, 'student_id' => $request->user()->id], $data);
        return back()->with('status', 'Tugas berhasil dikumpulkan.');
    }
}
