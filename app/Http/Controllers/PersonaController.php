<?php

namespace App\Http\Controllers;

use App\Models\AiPersona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    public function index(Request $request)
    {
        return view('personas.index', ['personas' => $request->user()->aiPersonas()->latest()->get()]);
    }

    public function create()
    {
        return view('personas.form', ['persona' => new AiPersona]);
    }

    public function store(Request $request)
    {
        $request->user()->aiPersonas()->create($this->validated($request));

        return redirect()->route('personas.index');
    }

    public function edit(Request $request, AiPersona $persona)
    {
        abort_unless($persona->user_id === $request->user()->id, 403);

        return view('personas.form', compact('persona'));
    }

    public function update(Request $request, AiPersona $persona)
    {
        abort_unless($persona->user_id === $request->user()->id, 403);
        $persona->update($this->validated($request));

        return redirect()->route('personas.index');
    }

    public function destroy(Request $request, AiPersona $persona)
    {
        abort_unless($persona->user_id === $request->user()->id, 403);
        $persona->delete();

        return redirect()->route('personas.index');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'system_prompt' => 'required|string|max:5000',
            'default_model' => 'nullable|string|max:100',
            'temperature' => 'required|numeric|between:0,2',
            'top_p' => 'required|numeric|between:0,1',
            'num_ctx' => 'required|integer|min:512|max:32768',
            'max_tokens' => 'nullable|integer|min:1',
            'is_default' => 'sometimes|boolean',
        ]);
    }
}