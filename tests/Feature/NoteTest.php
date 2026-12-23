<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_notes_index_requires_authentication(): void
    {
        $response = $this->get('/notes');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_their_notes(): void
    {
        $user = User::factory()->create();

        Note::factory()->create([
            'user_id' => $user->id,
            'title' => 'テストメモタイトル',
            'body' => 'テストメモ本文',
            'status' => 'published',
        ]);

        $response = $this->actingAs($user)->get('/notes');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Notes/Index')
            ->has('notes', 1)
            ->where('notes.0.title', 'テストメモタイトル')
        );
    }
}
