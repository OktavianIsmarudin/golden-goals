<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'student_status',
        'avatar_path',
        'bio',
        'location',
        'instagram',
        'facebook',
        'linkedin',
        'tiktok',
        'youtube',
        'pending_name',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function mentorSlots(): HasMany { return $this->hasMany(MentorSlot::class, 'mentor_id'); }
    public function mentorRequests(): HasMany { return $this->hasMany(StudentMentorRequest::class, 'mentor_id'); }
    public function studentRequests(): HasMany { return $this->hasMany(StudentMentorRequest::class, 'student_id'); }
    public function mentorMaterials(): HasMany { return $this->hasMany(LearningMaterial::class, 'mentor_id'); }
    public function mentorAssignments(): HasMany { return $this->hasMany(Assignment::class, 'mentor_id'); }
    public function courses(): HasMany { return $this->hasMany(Course::class, 'mentor_id'); }
    public function courseEnrollments(): HasMany { return $this->hasMany(CourseEnrollment::class, 'student_id'); }
}
