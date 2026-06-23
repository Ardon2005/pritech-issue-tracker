<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    protected static array $pool = [
        ['name' => 'Bug', 'color' => '#ef4444'],
        ['name' => 'Feature', 'color' => '#3b82f6'],
        ['name' => 'Urgent', 'color' => '#dc2626'],
        ['name' => 'Frontend', 'color' => '#8b5cf6'],
        ['name' => 'Backend', 'color' => '#10b981'],
        ['name' => 'Documentation', 'color' => '#6b7280'],
        ['name' => 'Enhancement', 'color' => '#f59e0b'],
        ['name' => 'Testing', 'color' => '#06b6d4'],
    ];

    public function definition(): array
    {
        return $this->faker->unique()->randomElement(self::$pool);
    }
}
