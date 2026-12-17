<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Administrateur', 'email' => 'admin@boutik.test', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Employé', 'email' => 'employe@boutik.test', 'password' => 'password', 'role' => 'employe']);
    }
}
