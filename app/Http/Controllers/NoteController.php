<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class NoteController extends Controller
{
    public function index(Request $request): View
    {
        $query = Note::query();

        if ($request->has('search') && $request->search != '') {
            $query->search($request->search);
        }

        if ($request->has('category') && $request->category != '') {
            $query->byCategory($request->category);
        }

        $notes = $query->orderBy('is_pinned', 'desc')
                      ->latest()
                      ->get();

        $categories = Note::distinct()->pluck('category')->filter()->sort();

        $colors = [
            '#3B82F6' => 'Azul',
            '#10B981' => 'Verde',
            '#F59E0B' => 'Naranja',
            '#EF4444' => 'Rojo',
            '#8B5CF6' => 'Morado',
            '#EC4899' => 'Rosa',
            '#14B8A6' => 'Turquesa',
            '#F97316' => 'Naranja Oscuro',
        ];

        return view('notes.index', compact('notes', 'categories', 'colors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:7',
        ]);

        if (empty($validated['category'])) {
            $validated['category'] = 'General';
        }

        if (empty($validated['color'])) {
            $validated['color'] = '#3B82F6';
        }

        Note::create($validated);

        return redirect()->route('notes.index')
            ->with('success', 'Nota creada exitosamente.');
    }

    public function update(Request $request, Note $note): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'category' => 'sometimes|nullable|string|max:100',
            'color' => 'sometimes|nullable|string|max:7',
            'is_pinned' => 'sometimes|boolean',
        ]);

        $note->update($validated);

        return redirect()->route('notes.index')
            ->with('success', 'Nota actualizada exitosamente.');
    }

    public function destroy(Note $note): RedirectResponse
    {
        $note->delete();

        return redirect()->route('notes.index')
            ->with('success', 'Nota eliminada exitosamente.');
    }

    /**
     * Toggle pin status
     */
    public function togglePin(Note $note): RedirectResponse
    {
        $note->update(['is_pinned' => !$note->is_pinned]);

        return redirect()->route('notes.index')
            ->with('success', $note->is_pinned ? 'Nota fijada.' : 'Nota desfijada.');
    }
}
