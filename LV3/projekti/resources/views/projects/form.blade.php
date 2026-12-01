<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $project->exists ? 'Edit project' : 'New project' }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form method="POST"
              action="{{ $project->exists ? route('projects.update', $project) : route('projects.store') }}"
              class="bg-white shadow rounded p-6 space-y-4">
            @csrf
            @if ($project->exists) @method('PUT') @endif

            @if ($errors->any())
                <div class="text-red-600">
                    @foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach
                </div>
            @endif

            <div>
                <label>Project name</label>
                <input type="text" name="naziv_projekta" class="w-full border-gray-300 rounded"
                       value="{{ old('naziv_projekta', $project->naziv_projekta) }}" @disabled(!$isOwner)>
            </div>

            <div>
                <label>Description</label>
                <textarea name="opis_projekta" class="w-full border-gray-300 rounded"
                          @disabled(!$isOwner)>{{ old('opis_projekta', $project->opis_projekta) }}</textarea>
            </div>

            <div>
                <label>Price (€)</label>
                <input type="number" step="0.01" name="cijena_projekta" class="w-full border-gray-300 rounded"
                       value="{{ old('cijena_projekta', $project->cijena_projekta) }}" @disabled(!$isOwner)>
            </div>

            {{-- This is the only field members can edit --}}
            <div>
                <label>Done work</label>
                <textarea name="obavljeni_poslovi"
                          class="w-full border-gray-300 rounded">{{ old('obavljeni_poslovi', $project->obavljeni_poslovi) }}</textarea>
            </div>

            <div>
                <label>Start date</label>
                <input type="date" name="datum_pocetka" class="w-full border-gray-300 rounded"
                       value="{{ old('datum_pocetka', optional($project->datum_pocetka)->format('Y-m-d')) }}" @disabled(!$isOwner)>
            </div>

            <div>
                <label>End date</label>
                <input type="date" name="datum_zavrsetka" class="w-full border-gray-300 rounded"
                       value="{{ old('datum_zavrsetka', optional($project->datum_zavrsetka)->format('Y-m-d')) }}" @disabled(!$isOwner)>
            </div>

            @if ($isOwner)
                <div>
                    <label>Team members (Ctrl/Cmd + click for multiple)</label>
                    <select name="members[]" multiple class="w-full border-gray-300 rounded">
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}"
                                @selected(in_array($u->id, old('members', $project->members->pluck('id')->all())))>
                                {{ $u->name }} ({{ $u->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <button class="px-4 py-2 bg-gray-800 text-white rounded">Save</button>
        </form>
    </div>
</x-app-layout>