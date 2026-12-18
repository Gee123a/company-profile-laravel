@forelse($reviews as $review)
<tr class="hover:bg-slate-50 transition">
    <td class="py-4 px-5 font-semibold text-slate-900">{{ $review->nama_client }}</td>
    <td class="py-4 px-4 text-slate-600">{{ $review->perusahaan }}</td>
    <td class="py-4 px-4 text-slate-600">{{ Str::limit($review->deskripsi, 100) }}</td>
    <td class="py-4 px-5">
        <div class="flex items-center justify-center gap-2">
            <a href="/admin/reviews/{{ $review->id }}/edit"
               title="Edit"
               class="w-9 h-9 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 inline-flex items-center justify-center transition">
                <i class="bi bi-pencil-fill text-xs"></i>
            </a>
            <form action="/admin/reviews/{{ $review->id }}" method="POST" class="inline"
                onsubmit="return confirm('Are you sure you want to delete this review?');">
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
    <td colspan="4" class="py-12 text-center text-slate-500">
        <i class="bi bi-inbox text-3xl text-slate-300 block mb-2"></i>
        @if($search ?? false)
            <p class="font-semibold text-slate-700">No reviews found for "{{ $search }}"</p>
            <a href="/admin/reviews" class="inline-block mt-3 px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">Clear Search</a>
        @else
            <p class="font-semibold text-slate-700">No reviews found</p>
            <a href="/admin/reviews/create" class="inline-block mt-3 px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold">Add New Review</a>
        @endif
    </td>
</tr>
@endforelse
