<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    // List notes for a notable (sales or products)
    public function index($type, $id)
    {
        $modelClass = $this->getModelClass($type);
        $model = $modelClass::findOrFail($id);
        $notes = $model->notes()->latest()->get();

        return view('notes.index', compact('notes', 'model', 'type'));
    }

    // Store a new note for notable
    public function store(StoreNoteRequest $request, $type, $id)
    {
        $modelClass = $this->getModelClass($type);
        $model = $modelClass::findOrFail($id);

        $model->notes()->create([
            'note' => $request->note,
        ]);

        return redirect()->back()->with('success', 'Note added successfully.');
    }

    private function getModelClass(string $type)
    {
        return match ($type) {
            'sales' => \App\Models\Sale::class,
            'products' => \App\Models\Product::class,
            default => abort(404),
        };
    }
}
