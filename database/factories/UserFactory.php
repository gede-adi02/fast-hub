<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state (akun User/mahasiswa).
     *
     * Password diberikan polos karena model meng-hash otomatis lewat cast "hashed".
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nim' => fake()->unique()->numerify('23########'),
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password_hash' => 'password',
            'study_program' => fake()->randomElement(['Informatika', 'Sistem Informasi', 'Teknik Elektro']),
            'role' => Role::USER,
            'is_active' => true,
        ];
    }

    /**
     * Akun Admin (nim dan study_program opsional untuk Admin).
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'nim' => null,
            'study_program' => null,
            'role' => Role::ADMIN,
        ]);
    }

    /**
     * Akun yang dinonaktifkan.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
