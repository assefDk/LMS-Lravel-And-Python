<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesAndUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run() {

    DB::table('users')->insert([
            [
                'name'=>'Admin',
                'email'=>'admin@example.com',
                'password'=>bcrypt('password'),
                'role'=>'admin',
                'created_at'=>now(), 'updated_at'=>now()
            ],
            [
                'name'=>'Teacher',
                'email'=>'teacher@example.com',
                'password'=>bcrypt('password'),
                'role'=>'teacher',
                'created_at'=>now(), 'updated_at'=>now()
            ],
            [
                'name'=>'student',
                'email'=>'student@example.com',
                'password'=>bcrypt('password'),
                'role'=>'student',
                'created_at'=>now(), 'updated_at'=>now()
            ],
        ]);
    }
}
