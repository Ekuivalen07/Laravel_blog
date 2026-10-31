<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Post;

new class extends Component {
    use WithPagination;

    public string $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        session()->flash('message', 'Artikel berhasil dihapus.');
    }

    public function with()
    {
        $query = Post::with(['user', 'categories'])
            ->withCount('comments')
            ->latest();

        if ($this->search) {
            $query->where('title', 'like', '%' . $this->search . '%');
        }

        return [
            'posts' => $query->paginate(10)
        ];
    }
};
?>

<div class="p-6 lg:p-8 space-y-6 max-w-7xl mx-auto">
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-6 border-b border-zinc-200/80 dark:border-zinc-800">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-900 dark:text-white tracking-tight">
                Kelola Artikel
            </h1>
            <p class="text-xs sm:text-sm text-zinc-500 mt-1">
                Semua daftar postingan yang telah dibuat, baik berstatus draft maupun publikasi.
            </p>
        </div>
        <a href="/posts/create" wire:navigate class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-semibold shadow-sm shadow-indigo-500/20 transition flex items-center gap-2">
            <span>+</span> Tulis Artikel Baru
        </a>
    </div>

    <!-- Alert Notifikasi -->
    @if (session()->has('message'))
        <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 text-xs font-medium flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span>✓</span>
                <span>{{ session('message') }}</span>
            </div>
        </div>
    @endif

    <!-- Bar Pencarian Cepat -->
    <div class="flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-3">
        <div class="relative max-w-md w-full">
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Cari judul artikel..."
                   class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition">
            <span class="absolute left-3 top-2.5 text-zinc-400 text-xs">🔍</span>
        </div>
        <span class="text-xs text-zinc-400 self-center">
            Total: <strong class="text-zinc-700 dark:text-zinc-200">{{ $posts->total() }}</strong> artikel
        </span>
    </div>

    <!-- Tabel Daftar Artikel -->
    <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-zinc-600 dark:text-zinc-300">
                <thead class="bg-zinc-50/75 dark:bg-zinc-800/40 text-zinc-400 uppercase text-[10px] font-bold tracking-wider border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-6 py-3.5">Artikel</th>
                        <th class="px-6 py-3.5">Kategori</th>
                        <th class="px-6 py-3.5">Penulis</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Tanggal</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse ($posts as $post)
                        <tr class="hover:bg-zinc-50/60 dark:hover:bg-zinc-800/40 transition">
                            <!-- Kolom Info Artikel -->
                            <td class="px-6 py-4 max-w-xs sm:max-w-md">
                                <div class="font-bold text-zinc-900 dark:text-white text-xs sm:text-sm truncate">
                                    {{ $post->title }}
                                </div>
                                <div class="flex items-center gap-3 mt-1 text-[11px] text-zinc-400">
                                    <span>👁️ {{ number_format($post->views_count) }} views</span>
                                    <span>•</span>
                                    <span class="flex items-center gap-1">
                                        💬 {{ $post->comments_count }} komentar
                                    </span>
                                </div>
                            </td>

                            <!-- Kolom Kategori -->
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @forelse ($post->categories as $category)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-semibold text-white shadow-xs" style="background-color: {{ $category->color }};">
                                            {{ $category->name }}
                                        </span>
                                    @empty
                                        <span class="text-zinc-400 text-[11px]">-</span>
                                    @endforelse
                                </div>
                            </td>

                            <!-- Kolom Penulis -->
                            <td class="px-6 py-4 font-medium text-zinc-700 dark:text-zinc-300 whitespace-nowrap">
                                {{ $post->user->name ?? 'Admin' }}
                            </td>

                            <!-- Kolom Status -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 text-[10px] rounded-full font-bold uppercase tracking-wider {{ $post->status === 'published' ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/50' : 'bg-amber-50 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400 border border-amber-200/50 dark:border-amber-800/50' }}">
                                    {{ $post->status }}
                                </span>
                            </td>

                            <!-- Kolom Tanggal -->
                            <td class="px-6 py-4 text-zinc-400 whitespace-nowrap text-[11px]">
                                {{ $post->created_at->format('d M Y') }}
                            </td>

                            <!-- Kolom Aksi -->
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                @if ($post->status === 'published')
                                    <a href="/blog/{{ $post->slug }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-zinc-600 dark:text-zinc-300 font-semibold text-[11px] transition">
                                        Lihat
                                    </a>
                                @endif
                                <button wire:click="delete({{ $post->id }})"
                                        wire:confirm="Yakin ingin menghapus artikel ini beserta seluruh komentarnya?"
                                        class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/40 dark:hover:bg-rose-950/70 text-rose-600 dark:text-rose-400 font-semibold text-[11px] transition">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-zinc-400">
                                <div class="text-2xl mb-1">📝</div>
                                <p class="text-xs">Tidak ada artikel yang ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($posts->hasPages())
            <div class="p-4 border-t border-zinc-100 dark:border-zinc-800">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
</div>
