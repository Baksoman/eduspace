<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Topic;
use App\Services\TopicService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TopicController extends Controller
{
    public function __construct(
        private readonly TopicService $topicService
    ) {}

    public function store(Request $request, Classroom $classroom): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $this->topicService->create($classroom, $validated);

        return back()->with('success', 'Topik berhasil dibuat.');
    }

    public function update(Request $request, Classroom $classroom, Topic $topic): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $this->topicService->update($topic, $validated);

        return back()->with('success', 'Topik diperbarui.');
    }

    public function destroy(Classroom $classroom, Topic $topic): RedirectResponse
    {
        $this->topicService->delete($topic);

        return back()->with('success', 'Topik dihapus.');
    }

    public function reorder(Request $request, Classroom $classroom): RedirectResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['required', 'string'],
        ]);

        $this->topicService->reorder($validated['order']);

        return back()->with('success', 'Urutan topik diperbarui.');
    }
}
