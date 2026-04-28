<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Note;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Kuch Users banayein
        $user1 = User::create([
            'first_name' => 'Ahmed',
            'last_name' => 'Ali',
            'username' => 'ahmed123',
            'email' => 'ahmed@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $user2 = User::create([
            'first_name' => 'Sara',
            'last_name' => 'Khan',
            'username' => 'sara_k',
            'email' => 'sara@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // 2. Kuch Tags banayein
        $tags = ['Laravel', 'PHP', 'Database', 'Coding'];
        $tagIds = [];
        foreach ($tags as $tagName) {
            $tag = Tag::create([
                'name' => $tagName,
                'slug' => Str::slug($tagName),
            ]);
            $tagIds[] = $tag->id;
        }

        // 3. Kuch Notes banayein
        for ($i = 1; $i <= 5; $i++) {
            $note = Note::create([
                'user_id' => $user1->id,
                'title' => "Ahmed ki pehli Note $i",
                'body' => "Yeh ek sample note ka body text hai jo Ahmed ne likha hai.",
                'is_public' => true,
                'slug' => Str::slug("Ahmed ki pehli Note $i"),
            ]);

            // Note ke sath random tags lagayein
            $note->tags()->attach(array_rand(array_flip($tagIds), 2));

            // Note par views record karein
            DB::table('note_views')->insert([
                'note_id' => $note->id,
                'user_id' => $user2->id,
                'ip_address' => '127.0.0.1',
                'viewed_at' => now(),
            ]);
        }

        // 4. Follows aur Likes
        DB::table('follows')->insert([
            'follower_id' => $user2->id,
            'followed_id' => $user1->id,
            'created_at' => now(),
        ]);

        DB::table('likes')->insert([
            'user_id' => $user2->id,
            'note_id' => 1, // Pehli note ki ID
            'created_at' => now(),
        ]);
    }
}