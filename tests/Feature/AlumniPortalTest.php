<?php

namespace Tests\Feature;

use App\Models\AlumniAccount;
use App\Models\AlumniDocument;
use App\Models\User;
use App\Notifications\AlumniResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AlumniPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_alumni_registration_is_separate_and_immediately_allows_document_access(): void
    {
        $this->get('/')->assertOk()->assertSee('LOGIN ALUMNI');
        $this->get('/login')->assertOk()->assertSee('Masuk ke ruang belajar');
        $this->get('/alumni/login')->assertOk()->assertSee('PORTAL ALUMNI');
        $this->post('/alumni/register', [
            'name' => 'Alumni Baru',
            'email' => 'alumni@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('alumni.documents'));

        $account = AlumniAccount::where('email', 'alumni@gmail.com')->firstOrFail();
        $this->assertSame('alumni', $account->role);
        $this->assertDatabaseMissing('users', ['email' => 'alumni@gmail.com']);
        $this->get('/alumni/documents')->assertOk()->assertSee('Belum ada dokumen');
    }

    public function test_registration_requires_every_field_and_a_domain_with_dns(): void
    {
        $this->from('/alumni/register')
            ->post('/alumni/register', [])
            ->assertSessionHasErrors(['name', 'email', 'password', 'password_confirmation']);

        $this->from('/alumni/register')
            ->post('/alumni/register', [
                'name' => 'Alumni',
                'email' => 'alumni@domain-yang-tidak-ada.invalid',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_alumni_can_request_a_password_reset_without_exposing_account_existence(): void
    {
        Notification::fake();
        $account = AlumniAccount::create([
            'name' => 'Alumni',
            'email' => 'alumni@example.com',
            'password' => 'password123',
        ]);

        $this->post('/alumni/forgot-password', ['email' => $account->email])
            ->assertRedirect()
            ->assertSessionHas('status');
        Notification::assertSentTo($account, AlumniResetPassword::class);

        $this->post('/alumni/forgot-password', ['email' => 'unknown@example.com'])
            ->assertRedirect()
            ->assertSessionHas('status');
    }

    public function test_alumni_can_download_private_pdfs_but_only_admins_can_manage_them(): void
    {
        Storage::fake('local');
        $admin = AlumniAccount::create([
            'name' => 'Admin Alumni',
            'email' => 'admin@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);
        $this->actingAs($admin, 'alumni')->get('/alumni/admin/documents')->assertOk();
        $member = AlumniAccount::create([
            'name' => 'Alumni',
            'email' => 'alumni@example.com',
            'password' => 'password123',
        ]);
        $this->actingAs($member, 'alumni')->get('/alumni/admin/documents')->assertForbidden();

        $this->actingAs($admin, 'alumni')->post('/alumni/admin/documents', [
            'title' => 'Panduan Visa',
            'description' => 'Informasi pengajuan visa.',
            'file' => UploadedFile::fake()->create('visa.pdf', 20, 'application/pdf'),
        ])->assertRedirect(route('alumni.admin.documents'));

        $document = AlumniDocument::firstOrFail();
        Storage::disk('local')->assertExists($document->path);
        $this->actingAs($admin, 'alumni')
            ->get(route('alumni.documents.download', $document))
            ->assertDownload('visa.pdf');

        $learningUser = User::factory()->create(['role' => 'student']);
        $this->actingAs($learningUser, 'web')
            ->post('/alumni/login', [
                'email' => $learningUser->email,
                'password' => 'password123',
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_alumni_logout_does_not_log_out_the_elearning_guard(): void
    {
        $learningUser = User::factory()->create(['role' => 'student']);
        $alumni = AlumniAccount::create([
            'name' => 'Alumni',
            'email' => 'alumni@example.com',
            'password' => 'password123',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($learningUser, 'web')
            ->actingAs($alumni, 'alumni')
            ->post('/alumni/logout')
            ->assertRedirect(route('alumni.login'));

        Auth::shouldUse('web');
        $this->get('/elearning/courses')->assertOk();
    }

    public function test_alumni_admin_can_be_promoted_without_email_verification(): void
    {
        $account = AlumniAccount::create([
            'name' => 'Admin Alumni',
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);
        $this->artisan('alumni:make-admin', ['email' => $account->email])->assertExitCode(0);
        $this->assertSame('admin', $account->fresh()->role);
    }
}
