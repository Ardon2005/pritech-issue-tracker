<?php

namespace Database\Factories;

use App\Models\Issue;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    protected static array $bodies = [
        'I can confirm this happens on my machine too.',
        'Working on a fix for this now.',
        'Should we bump the priority on this one?',
        'This looks related to the API change from last week.',
        'Fixed in the latest commit, please re-test.',
        'Can you share the steps to reproduce?',
    ];

    public function definition(): array
    {
        return [
            'issue_id' => Issue::factory(),
            'author_name' => $this->faker->name(),
            'body' => $this->faker->randomElement(self::$bodies),
        ];
    }
}
