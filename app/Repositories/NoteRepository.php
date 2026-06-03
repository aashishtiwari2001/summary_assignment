<?php

namespace App\Repositories;


use App\Models\Note;
use HosseinHezami\LaravelGemini\Facades\Gemini;
use Illuminate\Support\Facades\Log;

class NoteRepository
{
    public function create(array $data)
    {
        return Note::create(
            [
                'title' => $data['title'],
                'content' => $data['content'],
                'summary' => $data['summary'] ?? null,
                'embedding' => $data['embedding'] ?? null,
            ]
        );
    }

    public function update(Note $note, array $data)
    {
        $note->update($data);

        return $note->fresh();
    }

    public function delete(Note $note)
    {
        return $note->delete();
    }

    public function findById(int $id)
    {
        return Note::findOrFail($id);
    }

    public function getAll(int $limit = 10)
    {
        return Note::latest()->paginate($limit);
    }

    public function generateEmbedding(string $text): array
    {
        try {
            $response = Gemini::embeddings([
                'model' => 'gemini-embedding-2',
                'content' => [
                    'parts' => [
                        [
                            'text' => $text
                        ]
                    ]
                ]
            ]);

            return $response['embedding']['values'] ?? [];
        } catch (\Throwable $e) {
            Log::error('Gemini embedding generation error: ' . $e->getMessage());
            return [];
        }
    }
}
