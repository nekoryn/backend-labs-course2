<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $moderatorRole = Role::where('name', Role::MODERATOR)->firstOrFail();
        $readerRole = Role::where('name', Role::READER)->firstOrFail();

        User::updateOrCreate(
            ['email' => 'moderator@example.com'],
            [
                'name' => 'Модератор',
                'password' => 'password',
                'email_verified_at' => now(),
                'role_id' => $moderatorRole->id,
            ],
        );

        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
                'email_verified_at' => now(),
                'role_id' => $readerRole->id,
            ],
        );

        User::whereNull('role_id')->update(['role_id' => $readerRole->id]);

        Article::factory()->count(10)->create();
    }
}
