<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds a realistic demo dataset:
 *
 *  - One known login (demo@spark.test / password) for manual testing.
 *  - A set of other members, each with a completed profile.
 *  - A couple of seeded conversations so the inbox is not empty.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Predictable account to log in with during review/testing.
        $demo = User::factory()
            ->has(Profile::factory()->state([
                'age' => 29,
                'gender' => 'Non-binary',
                'location' => 'Brooklyn, NY',
                'bio' => 'Coffee, long walks, and terrible puns. Say hi!',
            ]))
            ->create([
                'name' => 'Demo User',
                'email' => 'demo@spark.test',
                'password' => Hash::make('password'),
            ]);

        // A pool of other members to browse, each with a profile.
        $members = User::factory(12)
            ->has(Profile::factory())
            ->create();

        // Seed two conversations between the demo user and other members so the
        // messaging UI has content out of the box.
        foreach ($members->take(2) as $member) {
            $conversation = Conversation::factory()->create();
            $conversation->participants()->attach([$demo->id, $member->id]);

            // A short back-and-forth, alternating senders.
            $senders = [$member->id, $demo->id, $member->id];
            $last = null;
            foreach ($senders as $senderId) {
                $last = Message::factory()->create([
                    'conversation_id' => $conversation->id,
                    'user_id' => $senderId,
                ]);
            }

            $conversation->update(['last_message_at' => $last->created_at]);
        }
    }
}
