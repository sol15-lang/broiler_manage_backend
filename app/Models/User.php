<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role_id'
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
    public function farms()
    {
        return $this->belongsToMany(Farms::class, 'farm_users')
            ->withPivot('role_id')
            ->withTimestamps();
    }

    public function roles()
    {
        return $this->belongsToMany(Roles::class, 'farm_users')
            ->withPivot('farm_id')
            ->withTimestamps();
    }
    public function pivotRole()
    {
        return $this->belongsTo(Roles::class, 'role_id');
    }

    public function role(){
        return $this->belongsTo(Roles::class);
    }
    public function isAdmin():bool{
    return $this->role->id === 1;
    }
    public function isOwner():bool{
    return $this->role->id === 2;
    }
    public function isManager():bool{
    return $this->role->id === 3;
    }
    public function isWorker():bool{
    return $this->role->id === 4;
    }

    public function abilities(){
        $roleId=$this->role->id ?? null;
        return[
            'admin'=>$this->isAdmin(),
            'user'=>$this->isOwner(),
            'teacher'=>$this->isManager(),
            'student'=>$this->isWorker(),

        ];
    }
}
