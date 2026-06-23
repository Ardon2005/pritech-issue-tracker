<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Issue;
use App\Models\Project;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Bonus: two demo users for Policies / member assignment testing
        $owner = User::factory()->create([
            'name' => 'Ardon Qerimi',
            'email' => 'ardon@example.com',
            'password' => bcrypt('password'),
        ]);

        $teammate = User::factory()->create([
            'name' => 'Test Teammate',
            'email' => 'teammate@example.com',
            'password' => bcrypt('password'),
        ]);

        $tags = Tag::factory(6)->create();

        Project::factory(4)
            ->create(['user_id' => $owner->id])
            ->each(function (Project $project) use ($tags, $teammate) {
                Issue::factory(rand(4, 8))
                    ->create(['project_id' => $project->id])
                    ->each(function (Issue $issue) use ($tags, $teammate) {
                        $issue->tags()->attach(
                            $tags->random(rand(0, 3))->pluck('id')->toArray()
                        );

                        if (rand(0, 1)) {
                            $issue->members()->attach($teammate->id);
                        }

                        Comment::factory(rand(0, 6))->create(['issue_id' => $issue->id]);
                    });
            });
    }
}
