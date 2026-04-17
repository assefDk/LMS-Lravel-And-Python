<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['name', 'email', 'password', 'role'];



    public function isAdmin(): bool {
        return $this->role === 'admin';
    }

    public function isTeacher(): bool {
        return $this->role === 'teacher';
    }

    public function isStudent(): bool {
        return $this->role === 'student';
    }

    public static function teachersCount()
    {
        return Schema::hasTable('users')
            ? static::where('role', 'teacher')->count()
            : 0;
    }

    public static function studentsCount()
    {
        return Schema::hasTable('users')
            ? static::where('role', 'student')->count()
            : 0;
    }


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


    public function profile() {
        return $this->hasOne(Profile::class);
    }

    public function courses() { // كمدرس
        return $this->hasMany(Course::class, 'teacher_id');
    }

    public function enrollments() {
        return $this->hasMany(Enrollment::class);
    }
 

    public function aiJobs() {
        return $this->hasMany(AiJob::class, 'created_by');
    }


}
