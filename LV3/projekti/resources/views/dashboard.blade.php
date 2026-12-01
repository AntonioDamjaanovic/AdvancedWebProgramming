<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My profile</h2>
    </x-slot>

    <div class="py-12 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">

        <a href="{{ route('projects.create') }}"
           class="inline-block px-4 py-2 bg-gray-800 text-white rounded">+ New project</a>

        {{-- Projects I lead --}}
        <div>
            <h3 class="text-lg font-bold mb-2">Projects I lead</h3>
            @forelse ($owned as $p)
                <div class="bg-white shadow rounded p-4 mb-3">
                    <div class="font-semibold">{{ $p->naziv_projekta }}</div>
                    <p>{{ $p->opis_projekta }}</p>
                    <p>Price: {{ $p->cijena_projekta }} €</p>
                    <p>Done work: {{ $p->obavljeni_poslovi }}</p>
                    <p>{{ $p->datum_pocetka->format('d.m.Y.') }} – {{ $p->datum_zavrsetka->format('d.m.Y.') }}</p>
                    <p>Members: {{ $p->members->pluck('name')->join(', ') ?: '—' }}</p>

                    <div class="mt-2 flex gap-3">
                        <a href="{{ route('projects.edit', $p) }}" class="text-blue-600">Edit</a>
                        <form method="POST" action="{{ route('projects.destroy', $p) }}"
                              onsubmit="return confirm('Delete project?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <p>You have no projects.</p>
            @endforelse
        </div>

        {{-- Projects where I'm a member --}}
        <div>
            <h3 class="text-lg font-bold mb-2">Projects I'm a member of</h3>
            @forelse ($member as $p)
                <div class="bg-white shadow rounded p-4 mb-3">
                    <div class="font-semibold">{{ $p->naziv_projekta }}</div>
                    <p>{{ $p->opis_projekta }}</p>
                    <p>Leader: {{ $p->owner->name }}</p>
                    <p>Done work: {{ $p->obavljeni_poslovi }}</p>
                    <a href="{{ route('projects.edit', $p) }}" class="text-blue-600">Update done work</a>
                </div>
            @empty
                <p>You are not a member of any project.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>