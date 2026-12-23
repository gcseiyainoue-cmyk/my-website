<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Note::factory()->create([
            'user_id' => $user->id,
            'title' => 'Laravelのルーティングについて',
            'body' => 'Laravelのルーティング機能は非常に強力で、WebルートやAPIルートを簡単に定義できます。',
            'status' => 'published',
        ]);

        Note::factory()->create([
            'user_id' => $user->id,
            'title' => 'Vue 3とInertia.jsの連携',
            'body' => 'Inertia.jsを使うことで、SPAのような滑らかなユーザー体験をBladeテンプレートの感覚で構築できます。',
            'status' => 'published',
        ]);

        Note::factory()->create([
            'user_id' => $user->id,
            'title' => '今後の機能追加予定（下書き）',
            'body' => 'メモの編集機能や削除機能、タグ付け機能を今後追加する予定です。',
            'status' => 'draft',
        ]);
    }
}
