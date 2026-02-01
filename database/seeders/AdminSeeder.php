<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('admins')->truncate();
        Schema::enableForeignKeyConstraints();

        $admins = [
            [
                'name' => 'Administrator',
                'email' => 'Administrator@gmail.com',
                'password' => Hash::make('12345678'),
            ],
        ];
        DB::table('admins')->insert($admins);
    }
}