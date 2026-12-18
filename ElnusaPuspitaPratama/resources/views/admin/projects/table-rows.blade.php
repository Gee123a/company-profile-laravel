@forelse($projects as $project)
<tr class="hover:bg-slate-50 transition">
    <td class="py-4 px-5 font-semibold text-slate-900">{{ $project->project_name }}</td>
    <td class="py-4 px-4 text-slate-600">{{ $project->client->nama ?? '-' }}</td>
    <td class="py-4 px-4 text-slate-600">{{ $project->projectManager->nama ?? '-' }}</td>
    <td class="py-4 px-4">
        @php
            $isDone = in_array(strtolower($project->status ?? ''), ['completed', 'finished', 'done']);
        @endphp
        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $isDone ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
            {{ ucfirst($project->status ?? 'on progress') }}
        </span>
    </td>
    <td class="py-4 px-4 text-slate-700 font-medium">Rp {{ number_format((float) ($project->budget ?? 0), 0, ',', '.') }}</td>
    <td class="py-4 px-4 text-slate-500">{{ $project->deadline ? $project->deadline->format('d M Y') : '-' }}</td>
    <td class="py-4 px-5">
        <div class="flex items-center justify-center gap-2">
            <a href="/admin/projects/{{ $project->id }}/edit"
               title="Edit"
               class="w-9 h-9 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 inline-flex items-center justify-center transition">
                <i class="bi bi-pencil-fill text-xs"></i>
            </a>
            <form action="/admin/projects/{{ $project->id }}" method="POST" class="inline"
                onsubmit="return confirm('Are you sure you want to delete this project?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                        title="Delete"
                        class="w-9 h-9 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 inline-flex items-center justify-center transition">
                    <i class="bi bi-trash-fill text-xs"></i>
                </button>
            </form>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="7" class="py-12 text-center text-slate-500">
        <i class="bi bi-inbox text-3xl text-slate-300 block mb-2"></i>
        @if($search ?? false)
            <p class="font-semibold text-slate-700">No projects found for "{{ $search }}"</p>
            <a href="/admin/projects" class="inline-block mt-3 px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Clear Search</a>
        @else
            <p class="font-semibold text-slate-700">No projects found</p>
            <a href="/admin/projects/create" class="inline-block mt-3 px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold">Add New Project</a>
        @endif
    </td>
</tr>
@endforelse
