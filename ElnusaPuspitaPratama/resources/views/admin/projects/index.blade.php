@extends('layout.main')
@section('title', 'Manage Projects - ')
@section('content')

<div class="bg-slate-900 text-white border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 mb-2">
                <a href="/admin" class="hover:text-emerald-400 transition"><i class="bi bi-speedometer2 mr-1"></i>Dashboard</a>
                <span>/</span>
                <span class="text-slate-200">Manage Projects</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight">
                <i class="bi bi-briefcase-fill text-amber-400 mr-2"></i>Manage Projects
            </h1>
            <p class="text-slate-400 mt-1 text-sm sm:text-base">View, edit, and manage all construction projects.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="/admin/projects/create" class="px-4 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-sm font-bold transition shadow-sm">
                <i class="bi bi-plus-circle mr-1"></i> Add New Project
            </a>
            <a href="/admin" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-medium transition">
                <i class="bi bi-arrow-left mr-1"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2">
            <i class="bi bi-check-circle-fill text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill text-rose-600"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Search Bar -->
    <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
        <div class="flex items-center gap-3">
            <i class="bi bi-search text-slate-400 text-lg pl-2"></i>
            <input type="text"
                id="searchInput"
                placeholder="Search projects by name, client, manager, or status..."
                value="{{ $search ?? '' }}"
                class="w-full py-2 px-2 text-sm text-slate-900 placeholder-slate-400 bg-transparent border-0 focus:outline-none focus:ring-0">
            @if($search)
                <a href="/admin/projects" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-medium">
                    Clear
                </a>
            @endif
        </div>
    </div>

    <!-- Projects Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="py-3.5 px-5">Project Name</th>
                        <th class="py-3.5 px-4">Client</th>
                        <th class="py-3.5 px-4">Manager</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Budget</th>
                        <th class="py-3.5 px-4">Deadline</th>
                        <th class="py-3.5 px-5 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="projectTableBody" class="divide-y divide-slate-100">
                    @include('admin.projects.table-rows', compact('projects', 'search'))
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($projects->hasPages())
        <div class="bg-white rounded-2xl px-5 py-4 border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
            <div id="paginationInfo" class="text-sm text-slate-600">
                Showing <span class="font-semibold text-slate-900">{{ $projects->firstItem() }}</span>
                to <span class="font-semibold text-slate-900">{{ $projects->lastItem() }}</span>
                of <span class="font-semibold text-slate-900">{{ $projects->total() }}</span> projects
            </div>
            <div id="paginationContainer">
                @include('admin.projects.pagination', compact('projects', 'search'))
            </div>
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return;

    searchInput.addEventListener('keyup', function() {
        const searchTerm = this.value;
        fetch(`/admin/projects/search?search=${encodeURIComponent(searchTerm)}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('projectTableBody').innerHTML = data.html;
                const pagContainer = document.getElementById('paginationContainer');
                if (pagContainer) pagContainer.innerHTML = data.pagination;

                const infoText = document.getElementById('paginationInfo');
                if (infoText && data.total !== undefined) {
                    infoText.innerHTML = `Showing <span class="font-semibold text-slate-900">${data.firstItem || 0}</span> to <span class="font-semibold text-slate-900">${data.lastItem || 0}</span> of <span class="font-semibold text-slate-900">${data.total}</span> projects`;
                }
                attachPaginationHandlers();
            })
            .catch(error => console.error('Error:', error));
    });

    function attachPaginationHandlers() {
        document.querySelectorAll('.pagination-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const url = new URL(this.href);
                const page = url.searchParams.get('page');
                const search = searchInput.value;

                fetch(`/admin/projects/search?search=${encodeURIComponent(search)}&page=${page}`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('projectTableBody').innerHTML = data.html;
                        const pagContainer = document.getElementById('paginationContainer');
                        if (pagContainer) pagContainer.innerHTML = data.pagination;
                        attachPaginationHandlers();
                    });
            });
        });
    }

    attachPaginationHandlers();
});
</script>

@endsection
