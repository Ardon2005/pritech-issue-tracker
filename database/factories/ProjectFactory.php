<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    protected static array $names = [
        'Website Redesign',
        'Mobile App Launch',
        'Internal CRM',
        'Payment Gateway Integration',
        'Customer Support Portal',
        'Marketing Dashboard',
        'Inventory Management System',
        'E-commerce Platform',
    ];

    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('-2 months', 'now');

        return [
            'name' => $this->faker->unique()->randomElement(self::$names),
            'description' => $this->faker->randomElement([
                'Improve performance and user experience across the platform.',
                'Build and ship the next major release for our clients.',
                'Replace the legacy system with a modern, maintainable solution.',
                'Add new features requested by the support and sales teams.',
            ]),
            'start_date' => $start,
            'deadline' => $this->faker->dateTimeBetween($start, '+2 months'),
        ];
    }
}
