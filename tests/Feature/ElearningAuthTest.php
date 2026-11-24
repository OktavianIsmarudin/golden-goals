<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Assignment;
use App\Models\MentorSlot;
use App\Models\Course;
use App\Models\CourseActivitySubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ElearningAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_log_in_from_one_role_aware_login_page(): void
    {
        $user = User::factory()->create(['role' => 'mentor']);

        $this->get('/login')->assertOk()->assertSee('Masuk ke ruang belajar');
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('elearning.courses'));

        $this->get('/elearning/dashboard')->assertRedirect(route('elearning.courses'));
    }

    public function test_only_super_admin_can_create_mentor_or_student_accounts(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $this->actingAs($student)->post('/elearning/accounts', [
            'name' => 'New Mentor',
            'email' => 'mentor@example.com',
            'password' => 'password123',
            'role' => 'mentor',
        ])->assertForbidden();

        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin)->post('/elearning/accounts', [
            'name' => 'New Mentor',
            'email' => 'mentor@example.com',
            'password' => 'password123',
            'role' => 'mentor',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => 'mentor@example.com',
            'role' => 'mentor',
        ]);
    }

    public function test_super_admin_is_redirected_to_admin_overview_and_can_monitor_learning_data(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $mentor = User::factory()->create(['role' => 'mentor']);
        $course = Course::create([
            'mentor_id' => $mentor->id,
            'intake_day' => 10,
            'title' => 'PTE WHV Class',
        ]);
        $section = $course->sections()->create(['title' => 'Berpikir Analitis']);
        $section->activities()->create([
            'type' => 'assignment',
            'title' => 'Tugas berpikir analitis',
            'deadline' => now()->addDay(),
        ]);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('elearning.admin'));

        $this->get('/elearning/admin')
            ->assertOk()
            ->assertSee('Pengelolaan E-Learning')
            ->assertSee('PTE WHV Class')
            ->assertSee('Tugas berpikir analitis')
            ->assertSee('Daftar mentor');

        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get('/elearning/admin')
            ->assertForbidden();
    }

    public function test_mentor_can_create_slot_and_student_can_request_then_mentor_can_approve(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($mentor)->post('/elearning/slots', [
            'intake_day' => 10,
            'weekday' => 2,
            'starts_at' => '09:00',
            'ends_at' => '10:00',
            'capacity' => 3,
        ])->assertRedirect();

        $slot = MentorSlot::firstOrFail();
        $this->actingAs($student)->post('/elearning/mentor-requests', [
            'mentor_id' => $mentor->id,
            'intake_day' => 10,
            'mentor_slot_id' => $slot->id,
        ])->assertRedirect();

        $request = \App\Models\StudentMentorRequest::firstOrFail();
        $this->actingAs($mentor)->post("/elearning/requests/{$request->id}/approve")
            ->assertRedirect();

        $this->assertDatabaseHas('student_mentor_requests', ['id' => $request->id, 'status' => 'approved']);
    }

    public function test_mentor_assignment_accepts_configurable_late_tolerance(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor']);

        $this->actingAs($mentor)->post('/elearning/assignments', [
            'title' => 'Speaking practice',
            'instructions' => 'Record your answer.',
            'deadline' => now()->addDay()->format('Y-m-d H:i'),
            'late_tolerance_value' => 2,
            'late_tolerance_unit' => 'hours',
        ])->assertRedirect();

        $this->assertDatabaseHas('assignments', [
            'title' => 'Speaking practice',
            'late_tolerance_seconds' => 7200,
        ]);
    }

    public function test_mentor_can_create_course_and_student_sees_its_activities_after_approval(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        $student = User::factory()->create(['role' => 'student']);

        $courseResponse = $this->actingAs($mentor)->post('/elearning/courses', [
            'title' => 'PTE WHV Online',
            'description' => 'Kelas persiapan WHV.',
            'intake_day' => 10,
        ]);
        $course = Course::firstOrFail();
        $this->actingAs($mentor)->post("/elearning/courses/{$course->id}/sections", [
            'title' => 'Day 1',
        ])->assertRedirect();
        $section = $course->sections()->firstOrFail();
        $courseResponse->assertRedirect(route('elearning.courses.show', $course));

        $this->actingAs($mentor)->post("/elearning/sections/{$section->id}/activities", [
            'type' => 'assignment',
            'title' => 'Pengumpulan Berpikir Analitis',
            'body' => 'Kirim jawaban Anda.',
            'deadline' => now()->addHour()->format('Y-m-d H:i'),
            'late_tolerance_value' => 30,
            'late_tolerance_unit' => 'minutes',
        ])->assertRedirect();

        $this->actingAs($mentor)->post('/elearning/mentor-requests', [
            'mentor_id' => $mentor->id,
            'intake_day' => 10,
        ])->assertForbidden();

        $this->actingAs($student)->post('/elearning/mentor-requests', [
            'mentor_id' => $mentor->id,
            'intake_day' => 10,
        ])->assertRedirect();
        $request = \App\Models\StudentMentorRequest::firstOrFail();
        $this->actingAs($mentor)->post("/elearning/requests/{$request->id}/approve")->assertRedirect();

        $this->actingAs($student)->get("/elearning/courses/{$course->id}")
            ->assertOk()
            ->assertSee('Pengumpulan Berpikir Analitis')
            ->assertSee('Course Menu')
            ->assertSee('Berpikir Analitis');
    }

    public function test_student_submission_records_deadline_delta_and_late_status(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        $student = User::factory()->create(['role' => 'student']);
        $course = Course::create(['mentor_id' => $mentor->id, 'intake_day' => 10, 'title' => 'Speaking']);
        $section = $course->sections()->create(['title' => 'Berpikir Analitis']);
        $activity = $section->activities()->create([
            'type' => 'assignment',
            'title' => 'Tugas',
            'deadline' => now()->subMinutes(2),
            'late_tolerance_seconds' => 0,
        ]);
        \App\Models\CourseEnrollment::create(['course_id' => $course->id, 'student_id' => $student->id, 'status' => 'active']);

        $this->actingAs($student)->post("/elearning/activities/{$activity->id}/submit", [
            'answer' => 'Jawaban siswa',
        ])->assertRedirect();

        $this->assertDatabaseHas('activity_submissions', [
            'course_activity_id' => $activity->id,
            'student_id' => $student->id,
            'is_late' => true,
        ]);
    }

    public function test_student_courses_page_only_shows_mentor_slots_with_available_capacity(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        $student = User::factory()->create(['role' => 'student']);
        $slot = MentorSlot::create([
            'mentor_id' => $mentor->id,
            'intake_day' => 10,
            'starts_at' => '09:00',
            'ends_at' => '10:00',
            'capacity' => 1,
            'is_active' => true,
        ]);
        \App\Models\StudentMentorRequest::create([
            'student_id' => User::factory()->create(['role' => 'student'])->id,
            'mentor_id' => $mentor->id,
            'mentor_slot_id' => $slot->id,
            'intake_day' => 10,
            'status' => 'approved',
        ]);

        $this->actingAs($student)->get('/elearning/courses')
            ->assertOk()
            ->assertSee('Belum ada course yang tersedia untuk pengajuan.')
            ->assertSee('Pengambilan Course');
    }

    public function test_student_can_request_an_available_mentor_slot(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        $student = User::factory()->create(['role' => 'student']);
        $slot = MentorSlot::create([
            'mentor_id' => $mentor->id,
            'intake_day' => 25,
            'starts_at' => '13:00',
            'ends_at' => '14:00',
            'capacity' => 2,
            'is_active' => true,
        ]);

        $this->actingAs($student)->post('/elearning/mentor-requests/slot', [
            'mentor_slot_id' => $slot->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('student_mentor_requests', [
            'student_id' => $student->id,
            'mentor_slot_id' => $slot->id,
            'status' => 'pending',
        ]);
    }

    public function test_student_can_request_one_specific_course_and_mentor_approves_only_that_course(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        $student = User::factory()->create(['role' => 'student']);
        $course = Course::create([
            'mentor_id' => $mentor->id,
            'intake_day' => 10,
            'title' => 'PTE WHV Private',
            'capacity' => 5,
            'is_active' => true,
        ]);
        Course::create([
            'mentor_id' => $mentor->id,
            'intake_day' => 10,
            'title' => 'PTE Pro Study',
            'capacity' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($student)->post('/elearning/course-requests', [
            'course_id' => $course->id,
        ])->assertRedirect();

        $request = \App\Models\StudentMentorRequest::where('student_id', $student->id)->firstOrFail();
        $this->assertSame($course->id, $request->course_id);

        $this->actingAs($mentor)->post("/elearning/requests/{$request->id}/approve")->assertRedirect();

        $this->assertDatabaseHas('course_enrollments', [
            'course_id' => $course->id,
            'student_id' => $student->id,
            'status' => 'active',
        ]);
        $this->assertDatabaseMissing('course_enrollments', [
            'course_id' => Course::where('title', 'PTE Pro Study')->firstOrFail()->id,
            'student_id' => $student->id,
        ]);
    }

    public function test_student_cannot_request_the_same_intake_period_twice(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        $student = User::factory()->create(['role' => 'student']);
        $slot = MentorSlot::create([
            'mentor_id' => $mentor->id,
            'intake_day' => 10,
            'starts_at' => '09:00',
            'ends_at' => '10:00',
            'capacity' => 2,
            'is_active' => true,
        ]);

        $this->actingAs($student)->post('/elearning/mentor-requests/slot', [
            'mentor_slot_id' => $slot->id,
        ])->assertRedirect();

        $this->actingAs($student)->post('/elearning/mentor-requests/slot', [
            'mentor_slot_id' => $slot->id,
        ])
            ->assertRedirect()
            ->assertSessionHas('status', 'Anda sudah mengajukan mentor pada periode ini.');

        $this->assertDatabaseCount('student_mentor_requests', 1);

        $this->actingAs($student)->get('/elearning/courses')
            ->assertOk()
            ->assertDontSee($mentor->name);
    }

    public function test_mentor_can_open_quota_from_my_courses_page(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor']);

        $this->actingAs($mentor)->get('/elearning/courses')
            ->assertOk()
            ->assertDontSee('Buka Kuota Mentor');

        $this->actingAs($mentor)->post('/elearning/slots', [
            'intake_day' => 10,
            'starts_at' => '09:00',
            'ends_at' => '10:00',
            'capacity' => 5,
        ])->assertRedirect();

        $this->assertDatabaseHas('mentor_slots', [
            'mentor_id' => $mentor->id,
            'intake_day' => 10,
            'capacity' => 5,
        ]);
    }

    public function test_mentor_can_see_pending_student_requests_in_my_courses(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        $student = User::factory()->create(['role' => 'student']);
        \App\Models\StudentMentorRequest::create([
            'student_id' => $student->id,
            'mentor_id' => $mentor->id,
            'intake_day' => 10,
            'status' => 'pending',
        ]);

        $this->actingAs($mentor)->get('/elearning/courses')
            ->assertOk()
            ->assertSee('Pengajuan student')
            ->assertSee($student->name)
            ->assertSee('Setujui');
    }

    public function test_mentor_can_review_student_submission_and_download_file(): void
    {
        Storage::fake('local');
        $mentor = User::factory()->create(['role' => 'mentor']);
        $student = User::factory()->create(['role' => 'student']);
        $course = Course::create(['mentor_id' => $mentor->id, 'intake_day' => 10, 'title' => 'PTE Class']);
        $section = $course->sections()->create(['title' => 'Berpikir Analitis']);
        $activity = $section->activities()->create(['type' => 'assignment', 'title' => 'Tugas Analisis']);
        $file = UploadedFile::fake()->create('jawaban.pdf', 20, 'application/pdf');
        $path = $file->store('course-submissions');
        \App\Models\CourseActivitySubmission::create([
            'course_activity_id' => $activity->id,
            'student_id' => $student->id,
            'answer' => 'Deskripsi jawaban',
            'file_path' => $path,
            'submitted_at' => now(),
            'is_late' => false,
            'deadline_delta_seconds' => -60,
        ]);

        $this->actingAs($mentor)->get("/elearning/courses/{$course->id}")
            ->assertOk()
            ->assertSee('1 pengumpulan')
            ->assertSee($student->name)
            ->assertSee('Download file');

        $this->actingAs($mentor)->get("/elearning/submissions/" . \App\Models\CourseActivitySubmission::first()->id . "/download")
            ->assertOk()
            ->assertHeader('content-disposition');
    }

    public function test_student_profile_change_requires_admin_name_approval(): void
    {
        Storage::fake('public');
        $student = User::factory()->create([
            'role' => 'student',
            'name' => 'Nama Lama',
        ]);

        $this->actingAs($student)->post('/elearning/profile', [
            'name' => 'Nama Baru',
            'bio' => 'Sedang belajar PTE',
            'location' => 'Jakarta',
            'instagram' => 'https://instagram.com/siswa',
            'avatar' => UploadedFile::fake()->create('profile.jpg', 20, 'image/jpeg'),
        ])->assertRedirect();

        $student->refresh();
        $this->assertSame('Nama Lama', $student->name);
        $this->assertSame('Nama Baru', $student->pending_name);
        $this->assertSame('Sedang belajar PTE', $student->bio);
        $this->assertNotNull($student->avatar_path);

        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin)->post("/elearning/admin/names/{$student->id}/approve")->assertRedirect();
        $student->refresh();
        $this->assertSame('Nama Baru', $student->name);
        $this->assertNull($student->pending_name);
    }

    public function test_student_can_view_alumni_but_cannot_reactivate_them(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $alumni = User::factory()->create(['role' => 'student', 'student_status' => 'alumni']);

        $this->actingAs($student)->get('/elearning/alumni')
            ->assertOk()
            ->assertSee($alumni->name)
            ->assertDontSee('Aktifkan kembali');

        $this->actingAs($student)->post("/elearning/admin/students/{$alumni->id}/status", [
            'student_status' => 'active',
        ])->assertForbidden();

        $this->actingAs($student)->get("/elearning/profiles/{$alumni->id}")
            ->assertOk()
            ->assertSee($alumni->name)
            ->assertDontSee('Simpan profil');
    }

    public function test_mentor_can_delete_owned_course(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        $otherMentor = User::factory()->create(['role' => 'mentor']);
        $course = Course::create([
            'mentor_id' => $mentor->id,
            'intake_day' => 10,
            'title' => 'Course dihapus',
            'capacity' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($otherMentor)->delete("/elearning/courses/{$course->id}")
            ->assertForbidden();

        $this->actingAs($mentor)->delete("/elearning/courses/{$course->id}")
            ->assertRedirect(route('elearning.courses'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_mentor_can_edit_profile_view_alumni_and_is_listed_in_course_participants(): void
    {
        Storage::fake('public');
        $mentor = User::factory()->create(['role' => 'mentor', 'name' => 'Mentor Lama']);
        $student = User::factory()->create(['role' => 'student']);
        $course = Course::create([
            'mentor_id' => $mentor->id,
            'intake_day' => 10,
            'title' => 'PTE WHV Private',
            'capacity' => 5,
            'is_active' => true,
        ]);
        \App\Models\CourseEnrollment::create([
            'course_id' => $course->id,
            'student_id' => $student->id,
            'status' => 'active',
        ]);

        $this->actingAs($mentor)->get('/elearning/profile')
            ->assertOk()
            ->assertSee('Profil Mentor');

        $this->actingAs($mentor)->post('/elearning/profile', [
            'name' => 'Mentor Baru',
            'bio' => 'Mentor PTE',
            'location' => 'Jakarta',
            'linkedin' => 'https://linkedin.com/in/mentor',
            'avatar' => UploadedFile::fake()->create('mentor.jpg', 20, 'image/jpeg'),
        ])->assertRedirect();

        $mentor->refresh();
        $this->assertSame('Mentor Baru', $mentor->name);
        $this->assertSame('Mentor PTE', $mentor->bio);
        $this->assertNull($mentor->pending_name);

        $this->actingAs($mentor)->get('/elearning/alumni')
            ->assertOk();

        $this->actingAs($mentor)->get("/elearning/courses/{$course->id}?tab=participants")
            ->assertOk()
            ->assertSee('Mentor')
            ->assertSee('Mentor Baru');

        $this->actingAs($student)->get("/elearning/profiles/{$mentor->id}")
            ->assertOk()
            ->assertSee('Mentor Baru')
            ->assertDontSee('Simpan profil');
    }

    public function test_mentor_deactivation_moves_student_to_alumni_and_admin_reactivation_resets_course_history(): void
    {
        $mentor = User::factory()->create(['role' => 'mentor']);
        $student = User::factory()->create(['role' => 'student', 'student_status' => 'active']);
        $course = Course::create([
            'mentor_id' => $mentor->id,
            'intake_day' => 10,
            'title' => 'PTE WHV Private',
            'capacity' => 5,
            'is_active' => true,
        ]);
        $request = \App\Models\StudentMentorRequest::create([
            'student_id' => $student->id,
            'mentor_id' => $mentor->id,
            'course_id' => $course->id,
            'intake_day' => 10,
            'status' => 'approved',
        ]);
        \App\Models\CourseEnrollment::create([
            'course_id' => $course->id,
            'student_id' => $student->id,
            'status' => 'active',
        ]);

        $this->actingAs($mentor)->post("/elearning/students/{$student->id}/status", [
            'student_status' => 'alumni',
        ])->assertRedirect();

        $student->refresh();
        $this->assertSame('alumni', $student->student_status);
        $this->assertDatabaseMissing('student_mentor_requests', ['id' => $request->id]);
        $this->assertDatabaseHas('course_enrollments', [
            'course_id' => $course->id,
            'student_id' => $student->id,
            'status' => 'inactive',
        ]);

        $admin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($admin)->post("/elearning/admin/students/{$student->id}/status", [
            'student_status' => 'active',
        ])->assertRedirect();

        $student->refresh();
        $this->assertSame('active', $student->student_status);
        $this->assertDatabaseHas('course_enrollments', [
            'course_id' => $course->id,
            'student_id' => $student->id,
            'status' => 'inactive',
        ]);

        $this->actingAs($student)->get('/elearning/courses')
            ->assertOk()
            ->assertSee('PTE WHV Private')
            ->assertDontSee('View Course');
    }
}
