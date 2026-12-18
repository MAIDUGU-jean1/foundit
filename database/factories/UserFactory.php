<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'department' => fake()->randomElement([
                'Computer Science',
                'Software Engineering',
                'Electrical Engineering',
                'Biochemistry',
                'Economics',
                'Library & Information Science',
            ]),
            'student_id' => strtoupper(fake()->lexify('???')).'/2024/'.fake()->numerify('####'),
            'role' => UserRole::USER,
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function superAdmin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::SUPER,
            'office' => 'Student Affairs — Property Desk',
            'is_active' => true,
        ]);
    }

    public function admin(UserRole $role = UserRole::MODERATOR): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => $role,
            'office' => 'Student Affairs — Property Desk',
            'is_active' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
