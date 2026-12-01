<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    private function rules(): array
    {
        return [
            'naziv_projekta'    => 'required|string|max:255',
            'opis_projekta'     => 'required|string',
            'cijena_projekta'   => 'required|numeric|min:0',
            'obavljeni_poslovi' => 'nullable|string',
            'datum_pocetka'     => 'required|date',
            'datum_zavrsetka'   => 'required|date|after_or_equal:datum_pocetka',
            'members'           => 'nullable|array',
            'members.*'         => 'exists:users,id',
        ];
    }

    public function create()
    {
        return view('projects.form', [
            'project' => new Project(),
            'users'   => User::where('id', '!=', auth()->id())->get(),
            'isOwner' => true,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $project = $request->user()->projects()->create(collect($data)->except('members')->all());
        $project->members()->sync($data['members'] ?? []);

        return redirect()->route('dashboard');
    }

    public function edit(Project $project)
    {
        $isOwner = auth()->id() === $project->user_id;
        $isMember = $project->members->contains(auth()->id());
        abort_unless($isOwner || $isMember, 403);

        return view('projects.form', [
            'project' => $project,
            'users'   => User::where('id', '!=', $project->user_id)->get(),
            'isOwner' => $isOwner,
        ]);
    }

    public function update(Request $request, Project $project)
    {
        if ($request->user()->id === $project->user_id) {
            // leader: can change everything
            $data = $request->validate($this->rules());
            $project->update(collect($data)->except('members')->all());
            $project->members()->sync($data['members'] ?? []);
        } elseif ($project->members->contains($request->user()->id)) {
            // member: only "obavljeni poslovi"
            $data = $request->validate(['obavljeni_poslovi' => 'nullable|string']);
            $project->update($data);
        } else {
            abort(403);
        }

        return redirect()->route('dashboard');
    }

    public function destroy(Project $project)
    {
        abort_unless(auth()->id() === $project->user_id, 403);
        $project->delete();

        return redirect()->route('dashboard');
    }
}