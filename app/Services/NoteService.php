<?php

namespace App\Services;

use App\Repositories\NoteRepository;
use App\Models\Note;
use HosseinHezami\LaravelGemini\Facades\Gemini;

class NoteService
{
    public function __construct(
        protected NoteRepository $noteRepository,
    ) {}

    public function create(array $data)
    {
        $text = $data['title'] . ' ' . $data['content'];

        $embedding = $this->noteRepository
            ->generateEmbedding($text);

        $data['embedding'] = $embedding;

        return $this->noteRepository->create($data);
    }

    public function update($note, array $data)
    {
        return $this->noteRepository->update($note, $data);
    }

    public function delete($note)
    {
        return $this->noteRepository->delete($note);
    }

    public function getById($id)
    {
        return $this->noteRepository->findById($id);
    }

    public function getAll($limit)
    {
        return $this->noteRepository->getAll($limit);
    }


    public function generateSummary(Note $note): string
    {
        $content = $note->content;

        $response = Gemini::text()
            ->model('gemini-2.5-flash')
            ->system('You are an expert at summarizing notes. Create a 3-bullet point summary.')
            ->prompt("Please summarize the following note content: \n\n" . $content)
            ->maxTokens(2048)
            ->generate();

        return $response->content();
    }

    public function syncEmbedding(Note $note): void
    {
        $embedding = $this->noteRepository->generateEmbedding($note->content);

        $note->update(['embedding' => $embedding]);
    }

    // find the notes
    public function searchByVector(string $queryText)
    {
        $queryVector = $this->noteRepository->generateEmbedding($queryText);

        if (empty($queryVector)) {
            return collect();
        }

        $notes = Note::whereNotNull('embedding')->get();

        return $notes->sortByDesc(function ($note) use ($queryVector) {
            $embedding = $note->embedding;
            if (is_string($embedding)) {
                $embedding = json_decode($embedding, true);
            }
            return $this->cosineSimilarity($queryVector, is_array($embedding) ? $embedding : []);
        })->take(5); 
    }

    private function cosineSimilarity(array $vecA, array $vecB): float
    {
        if (empty($vecA) || empty($vecB) || count($vecA) !== count($vecB)) {
            return 0.0;
        }

        $dotProduct = 0;
        $normA = 0;
        $normB = 0;

        foreach ($vecA as $i => $value) {
            if (!isset($vecB[$i])) {
                continue;
            }
            $dotProduct += $value * $vecB[$i];
            $normA += $value ** 2;
            $normB += $vecB[$i] ** 2;
        }

        if ($normA === 0.0 || $normB === 0.0) {
            return 0.0;
        }

        return $dotProduct / (sqrt($normA) * sqrt($normB));
    }
}
