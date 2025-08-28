<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //create post
        // DB::table('posts')->insert([

        // ]);
        Post::create([
            'title'=>"post 1",
            'body'=>"body post 1",
            'user_id'=> 3,
            'image' => 'posts/b8S36iBXel5N1CfkvTdvTekRLTjseK8eofcGzdek.png'

        ]);

            Post::create([
            'title'=>"post 2",
            'body'=>"body post 2",
            'user_id'=> 3,
            'image' => 'posts/ZIXwO0KIEnWGWatWonrksnXnfj3JEjNTptQ2xTTM.png'

        ]);
    }
}
