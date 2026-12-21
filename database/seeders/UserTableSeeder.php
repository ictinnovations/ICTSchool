<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Institute;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

/**
 * Seeds an administrator and a blank school record on a new install.
 *
 * Safe to run again: each part only writes when its table is still empty, so an
 * upgrade (or every start of the Docker image) leaves existing data alone.
 * The sample students in sql/ load only when SEED_DEMO_DATA=true.
 */
class UserTableSeeder extends Seeder
{
    public function run(): void
    {
        $this->users();
        $this->institute();
        $this->demoData();
    }

    protected function users(): void
    {
        if (DB::table('users')->count() > 0) {
            $this->command->info('Users already present, left alone.');

            return;
        }

        User::create([
            'firstname' => 'School',
            'lastname' => 'Administrator',
            'login' => 'admin',
            'email' => 'admin@example.com',
            'group' => 'Admin',
            'desc' => 'Default administrator created by the installer',
            'password' => Hash::make('123456'),
        ]);

        $this->command->warn('Created the admin account with the default password. Change it now.');
    }

    protected function institute(): void
    {
        if (Institute::count() > 0) {
            return;
        }

        Institute::create([
            'name' => 'ICTSchool',
            'establish' => date('Y'),
            'email' => '',
            'web' => '',
            'phoneNo' => '',
            'address' => '',
        ]);

        $this->command->info('School record created. Set your details under Settings > Institute.');
    }

    protected function demoData(): void
    {
        if (! filter_var(env('SEED_DEMO_DATA', false), FILTER_VALIDATE_BOOLEAN)) {
            return;
        }

        foreach (['Student' => 'student.sql'] as $table => $file) {
            $path = base_path('sql/' . $file);
            if (! is_file($path) || ! Schema::hasTable($table) || DB::table($table)->count() > 0) {
                continue;
            }
            DB::unprepared(file_get_contents($path));
            $this->command->info("Sample data loaded into {$table}.");
        }
    }
}
