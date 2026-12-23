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
    public function test_authenticated_user_can_view_note_create_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('notes.create'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page->component('Notes/Create'));
    }

    public function test_authenticated_user_can_create_note(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('notes.store'), [
            'title' => '新しいメモのタイトル',
            'body' => '新しいメモの本文',
            'status' => 'published',
        ]);

        $response->assertRedirect(route('notes.index'));

        $this->assertDatabaseHas('notes', [
            'user_id' => $user->id,
            'title' => '新しいメモのタイトル',
            'body' => '新しいメモの本文',
            'status' => 'published',
        ]);
    }

    public function test_note_creation_requires_valid_data(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('notes.store'), [
            'title' => '',
            'status' => 'invalid-status',
        ]);

        $response->assertSessionHasErrors(['title', 'status']);
    }

    public function test_authenticated_user_can_view_note_edit_screen(): void
    {
        $user = User::factory()->create();
        $note = Note::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('notes.edit', $note->id));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Notes/Edit')
            ->has('note')
            ->where('note.id', $note->id)
        );
    }

    public function test_authenticated_user_can_update_note(): void
    {
        $user = User::factory()->create();
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'title' => '旧タイトル',
            'body' => '旧本文',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($user)->put(route('notes.update', $note->id), [
            'title' => '新タイトル',
            'body' => '新本文',
            'status' => 'published',
        ]);

        $response->assertRedirect(route('notes.index'));

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'user_id' => $user->id,
            'title' => '新タイトル',
            'body' => '新本文',
            'status' => 'published',
        ]);
    }

    public function test_note_update_requires_valid_data(): void
    {
        $user = User::factory()->create();
        $note = Note::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->put(route('notes.update', $note->id), [
            'title' => '',
            'status' => 'invalid-status',
        ]);

        $response->assertSessionHasErrors(['title', 'status']);
    }
}


