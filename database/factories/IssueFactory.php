<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

class IssueFactory extends Factory
{
    protected static array $titles = [
        'Login button does not respond on mobile',
        'Add dark mode toggle to settings',
        'Fix broken pagination on search results',
        'Optimize database queries on dashboard',
        'Email notifications not being sent',
        'Add export to CSV feature',
        'Improve loading speed on homepage',
        'Fix typo in checkout confirmation page',
        'Add validation for phone number field',
        'Crash when uploading large images',
        'Update API documentation',
        'Add filtering by date range',
    ];

    protected static array $descriptions = [
        'Reported by a user during testing, needs to be reproduced and fixed.',
        'This was flagged during the last sprint review and needs attention.',
        'Affects multiple users, should be prioritized.',
        'Came up during QA testing on the staging environment.',
        'Requested by the product team for the next release.',
    ];

    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'title' => $this->faker->randomElement(self::$titles),
            'description' => $this->faker->randomElement(self::$descriptions),
            'status' => $this->faker->randomElement(['open', 'in_progress', 'closed']),
            'priority' => $this->faker->randomElement(['low', 'medium', 'high']),
            'due_date' => $this->faker->optional()->dateTimeBetween('now', '+1 month'),
        ];
    }
}
