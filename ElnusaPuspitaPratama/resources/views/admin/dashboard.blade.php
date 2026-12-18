@extends('layout.main')
@section('title', Auth::user()->isAdmin() ? 'Admin Dashboard - ' : 'Manager Dashboard - ')
@section('content')

<div class="bg-slate-900 text-white border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/15 text-emerald-400 text-xs font-semibold mb-3 border border-emerald-500/30">
                <i class="bi bi-shield-check"></i>
                <span>Supabase Auth Verified · {{ Auth::user()->email }}</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight">
                <i class="bi bi-speedometer2 text-amber-400 mr-2"></i>{{ ucfirst(Auth::user()->role ?? 'Admin') }} Dashboard
            </h1>
            <p class="text-slate-400 mt-1 text-sm sm:text-base">
                @if(Auth::user()->isAdmin())
                    Manage your projects, client reviews, and live quotation inquiries.
                @else
                    Manage all aspects of Elnusa Puspita Pratama: projects, reviews, team members, and live inquiries.
                @endif
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="/" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-medium transition">
                <i class="bi bi-globe mr-1"></i> View Website
            </a>
            <form method="POST" action="{{ route('logout') }}" onsubmit="window.supabaseClient?.auth.signOut()">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-lg bg-rose-500/15 hover:bg-rose-500/25 text-rose-300 border border-rose-500/30 text-sm font-medium transition">
                    <i class="bi bi-box-arrow-right mr-1"></i> Logout
                </button>
            </form>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-{{ Auth::user()->isManager() ? '4' : '3' }} gap-5">
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Projects</p>
                <p class="text-3xl font-bold text-slate-900 mt-1">{{ $totalProjects }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                <i class="bi bi-briefcase-fill"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Ongoing Projects</p>
                <p class="text-3xl font-bold text-amber-600 mt-1">{{ $ongoingProjects }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Clients</p>
                <p class="text-3xl font-bold text-slate-900 mt-1">{{ $totalClients }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="bi bi-building"></i>
            </div>
        </div>

        @if(Auth::user()->isManager())
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Employees</p>
                <p class="text-3xl font-bold text-slate-900 mt-1">{{ $totalEmployees }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl">
                <i class="bi bi-people-fill"></i>
            </div>
        </div>
        @endif
    </div>

    <!-- Quick Actions -->
    <div>
        <h2 class="text-lg font-bold text-slate-900 mb-4">Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-{{ Auth::user()->isManager() ? '3' : '2' }} gap-5">
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
                <div class="flex items-start gap-4 mb-5">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl shrink-0">
                        <i class="bi bi-briefcase-fill"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Manage Projects</h3>
                        <p class="text-sm text-slate-500 mt-1">Create, edit, and manage all construction projects.</p>
                    </div>
                </div>
                <a href="/admin/projects" class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition">
                    <i class="bi bi-list-ul"></i> View All Projects
                </a>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
                <div class="flex items-start gap-4 mb-5">
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl shrink-0">
                        <i class="bi bi-chat-quote-fill"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Manage Reviews</h3>
                        <p class="text-sm text-slate-500 mt-1">Create, edit, and manage client reviews.</p>
                    </div>
                </div>
                <a href="/admin/reviews" class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition">
                    <i class="bi bi-list-ul"></i> View All Reviews
                </a>
            </div>

            @if(Auth::user()->isManager())
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between">
                <div class="flex items-start gap-4 mb-5">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl shrink-0">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Manage Employees</h3>
                        <p class="text-sm text-slate-500 mt-1">Create, edit, and manage team members.</p>
                    </div>
                </div>
                <a href="/admin/employees" class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition">
                    <i class="bi bi-list-ul"></i> View All Employees
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Live Quotation Inquiries (Supabase Realtime DB) -->
    <div class="bg-slate-900 text-white rounded-2xl p-6 border border-slate-800 shadow-lg">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div>
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <i class="bi bi-broadcast text-emerald-400"></i>
                    <span>Live Quotation Inquiries</span>
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">
                    Powered by Supabase Realtime DB (<code class="text-emerald-400">public.inquiries</code>)
                </p>
            </div>
            <span id="rtStatusBadge" class="px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-500/15 text-amber-300 border border-amber-500/30">
                Realtime: Connecting...
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-800 text-xs uppercase tracking-wider text-slate-400">
                        <th class="py-3 pr-4">Client</th>
                        <th class="py-3 pr-4">Subject / Service</th>
                        <th class="py-3 pr-4">Scale / Timeline</th>
                        <th class="py-3">Received</th>
                    </tr>
                </thead>
                <tbody id="realtimeInquiriesBody" class="divide-y divide-slate-800">
                    @forelse($recentInquiries ?? [] as $inq)
                        <tr>
                            <td class="py-3.5 pr-4">
                                <div class="font-semibold text-white">{{ $inq['name'] ?? '-' }}</div>
                                <div class="text-xs text-slate-400">{{ $inq['email'] ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 pr-4">
                                <div class="text-slate-100">{{ $inq['subject'] ?? '-' }}</div>
                                @if(!empty($inq['service_type']))
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded bg-amber-500/15 text-amber-300 text-xs font-medium">
                                        {{ $inq['service_type'] }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 pr-4 text-xs text-slate-300">
                                {{ $inq['project_scale'] ?? '-' }} · {{ $inq['timeline'] ?? '-' }}
                            </td>
                            <td class="py-3.5 text-xs text-slate-400">
                                {{ isset($inq['created_at']) ? \Carbon\Carbon::parse($inq['created_at'])->diffForHumans() : 'Just now' }}
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyInquiriesRow">
                            <td colspan="4" class="py-8 text-center text-slate-400">
                                No quotation inquiries yet. Submit one on /contact to see it appear live!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const badge = document.getElementById('rtStatusBadge');
        const tbody = document.getElementById('realtimeInquiriesBody');
        if (!window.supabaseClient || !badge || !tbody) return;

        const escapeHtml = (str) => String(str ?? '').replace(/[&<>"']/g, (c) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));

        window.supabaseClient
            .channel('epp-inquiries-realtime')
            .on(
                'postgres_changes',
                { event: 'INSERT', schema: 'public', table: 'inquiries' },
                (payload) => {
                    const row = payload.new;
                    document.getElementById('emptyInquiriesRow')?.remove();

                    const tr = document.createElement('tr');
                    tr.className = 'bg-emerald-500/10';
                    tr.innerHTML = `
                        <td class="py-3.5 pr-4">
                            <div class="font-semibold text-white">${escapeHtml(row.name)}</div>
                            <div class="text-xs text-slate-400">${escapeHtml(row.email)}</div>
                        </td>
                        <td class="py-3.5 pr-4">
                            <div class="text-slate-100">${escapeHtml(row.subject)}</div>
                            ${row.service_type ? `<span class="inline-block mt-1 px-2 py-0.5 rounded bg-amber-500/15 text-amber-300 text-xs font-medium">${escapeHtml(row.service_type)}</span>` : ''}
                        </td>
                        <td class="py-3.5 pr-4 text-xs text-slate-300">
                            ${escapeHtml(row.project_scale || '-')} · ${escapeHtml(row.timeline || '-')}
                        </td>
                        <td class="py-3.5 text-xs text-emerald-400 font-semibold">Live just now</td>
                    `;
                    tbody.prepend(tr);
                }
            )
            .subscribe((status) => {
                if (status === 'SUBSCRIBED') {
                    badge.textContent = 'Realtime: Live';
                    badge.className = 'px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30';
                } else if (status === 'CHANNEL_ERROR' || status === 'TIMED_OUT') {
                    badge.textContent = 'Realtime: Disconnected';
                    badge.className = 'px-3 py-1.5 rounded-full text-xs font-semibold bg-rose-500/15 text-rose-300 border border-rose-500/30';
                }
            });
    });
</script>

@endsection
