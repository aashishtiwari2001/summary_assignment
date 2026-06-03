<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Note;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;

class NoteApiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_notes_flow_and_vector_search(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password')
        ]);
        Sanctum::actingAs($user);

        // 1. Create a Note (triggers generateEmbedding)
        $response = $this->postJson('/api/notes', [
            'title' => 'AI and Deep Learning',
            'content' => 'Artificial intelligence is transforming the world. Deep learning uses neural networks to learn representations from data.',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true);

        $noteId = $response->json('data.id');
        $this->assertNotNull($noteId);

        $note = Note::find($noteId);
        $this->assertNotNull($note->embedding);

        // 2. Generate Summary (triggers generateSummary)
        $summaryResponse = $this->getJson("/api/notes/{$noteId}/summary");
        $summaryResponse->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertNotEmpty($summaryResponse->json('summary'));
        $note->refresh();
        $this->assertNotNull($note->summary);

        // 3. Search note by vector embedding
        $searchResponse = $this->getJson('/api/notes/search/embedding?q=neural networks');
        $searchResponse->assertStatus(200)
            ->assertJsonPath('success', true);

        $results = $searchResponse->json('results');
        $this->assertNotEmpty($results);
        $this->assertEquals($noteId, $results[0]['id']);
    }
}
