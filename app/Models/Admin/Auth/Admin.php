<?php

namespace App\Models\Admin\Auth;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{

    protected $primaryKey = 'id_admin';
    
    protected $fillable = [
        'id_admin',
        'name',
        'email',
        'password',
    ];

    protected $table = 'admins';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public static function getAdminByEmail($email){
        return Admin::where('email', $email)->first();
    }


    public static function register(){
        return Admin::create([
            'id_admin' => 'f3fe59df-7cda-4299-adcd-2edd2502c02a',
            'name' => 'admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt('123456789'),
        ]);
    }
}
