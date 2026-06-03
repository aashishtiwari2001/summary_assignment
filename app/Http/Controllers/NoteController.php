<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Models\Note;
use App\Services\NoteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function __construct(
        protected NoteService $noteService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $limit = $request->get('limit', 10);

        $notes = $this->noteService->getAll($limit);

        return response()->json([
            'success' => true,
            'data' => $notes
        ]);
    }

    public function store(StoreNoteRequest $request): JsonResponse
    {
        $note = $this->noteService->create(
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Note created',
            'data' => $note
        ], 201);
    }

    public function show(Note $note): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $note
        ]);
    }

    public function update(
        UpdateNoteRequest $request,
        Note $note
    ): JsonResponse {

        $note = $this->noteService->update(
            $note,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Note updated',
            'data' => $note
        ]);
    }

    public function destroy(Note $note): JsonResponse
    {
        $this->noteService->delete($note);

        return response()->json([
            'success' => true,
            'message' => 'Note deleted'
        ]);
    }




    public function summary(Note $note): JsonResponse
    {
        try {
            $summary = $this->noteService->generateSummary($note);

            $note->update(['summary' => $summary]);

            return response()->json([
                'success' => true,
                'summary' => $summary
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate summary: ' . $e->getMessage()
            ], 500);
        }
    }

    public function embedding(Request $request): JsonResponse
    {
        $query = $request->query('q');

        if (!$query) {
            return response()->json(['error' => 'Query parameter "q" is required'], 400);
        }

        try {
            $results = $this->noteService->searchByVector($query);

            return response()->json([
                'success' => true,
                'results' => $results->values()->map(function ($note) {
                    return [
                        'id' => $note->id,
                        'title' => $note->title,
                        'summary' => $note->summary,
                    ];
                })
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
