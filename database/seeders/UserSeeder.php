<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\Traits\DisableForeignKeys;
use Database\Seeders\Traits\TruncateTable;
use App\Models\User;
use DB;
use Hash;

class UserSeeder extends Seeder
{
    use DisableForeignKeys;
    use TruncateTable;
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->disableForeignKeys();
        User::truncate();

        User::insert([
            'name' =>"Websolution",
            'email' => "websolutioninfo24@gmail.com",
            'status' => 1,
            'phone' => "01728926770",
            'user_type' => 2,
            'address' => 'Dhaka',
            'email_verified_at' => NULL,
            'password' => '$2y$10$AnQ6muz5VgqUBSvVDMKSDuPJTEIR083g0XY5FIcKV2Wdcoqd03oPO',
            // 'password' => Hash::make('123456'),
           
        ]);

        $this->enableForeignKeys();
    }
}
