<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Comment;

new class extends Component {
    use WithPagination;

    public string $status = '';
    public string $search = '';

    public function updatingStatus() { $this->resetPage(); }
    public function updatingSearch() { $this->resetPage(); }

    public function updateStatus($commentId, $status)
    {
        $comment = Comment::findOrFail($commentId);
        $comment->update(['status' => $status]);
        session()->flash('message', 'Status komentar berhasil diubah menjadi ' . $status . '.');
    }

    public function delete($commentId)
    {
        Comment::findOrFail($commentId)->delete();
        session()->flash('message', 'Komentar berhasil dihapus.');
    }

    public function with()
    {
        $query = Comment::with(['user', 'post'])->latest();

        if ($this->status) {
            $query->where('status', $this->status);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('content', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', fn($userQuery) => $userQuery->where('name', 'like', '%' . $this->search . '%'))
                  ->orWhereHas('post', fn($postQuery) => $postQuery->where('title', 'like', '%' . $this->search . '%'));
            });
        }

        return [
            'comments' => $query->paginate(10),
            'totalCount' => Comment::count(),
            'approvedCount' => Comment::where('status', 'approved')->count(),
            'pendingCount' => Comment::where('status', 'pending')->count(),
            'spamCount' => Comment::where('status', 'spam')->count(),
        ];
    }
};
?>

<div class="p-6 lg:p-8 space-y-6 max-w-7xl mx-auto">
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-6 border-b border-zinc-200/80 dark:border-zinc-800">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-900 dark:text-white tracking-tight">
                Moderasi Komentar
            </h1>
            <p class="text-xs sm:text-sm text-zinc-500 mt-1">
                Pantau opini pembaca, setujui tanggapan yang relevan, atau bersihkan komentar spam.
            </p>
        </div>
        <span class="text-xs px-3 py-1.5 rounded-xl bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 font-semibold">
            Total: {{ number_format($totalCount) }} Komentar
        </span>
    </div>

    <!-- Alert Notifikasi -->
    @if (session()->has('message'))
        <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 text-xs font-medium flex items-center gap-2">
            <span>✓</span>
            <span>{{ session('message') }}</span>
        </div>
    @endif

    <!-- Tab Filter Status & Pencarian -->
    <div class="flex flex-col md:flex-row justify-between items-stretch md:items-center gap-4">
        <!-- Filter Tab Pills -->
        <div class="flex flex-wrap items-center gap-1.5 bg-zinc-100/80 dark:bg-zinc-800/60 p-1 rounded-xl border border-zinc-200/80 dark:border-zinc-800">
            <button type="button"
                    wire:click="$set('status', '')"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition flex items-center gap-1.5 {{ $status === '' ? 'bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white shadow-xs' : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white' }}">
                <span>Semua</span>
                <span class="text-[10px] px-1.5 py-0.2 rounded-md bg-zinc-100 dark:bg-zinc-800 text-zinc-500">{{ $totalCount }}</span>
            </button>

            <button type="button"
                    wire:click="$set('status', 'approved')"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition flex items-center gap-1.5 {{ $status === 'approved' ? 'bg-white dark:bg-zinc-900 text-emerald-600 dark:text-emerald-400 shadow-xs' : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white' }}">
                <span>Approved</span>
                <span class="text-[10px] px-1.5 py-0.2 rounded-md bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600">{{ $approvedCount }}</span>
            </button>

            <button type="button"
                    wire:click="$set('status', 'pending')"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition flex items-center gap-1.5 {{ $status === 'pending' ? 'bg-white dark:bg-zinc-900 text-amber-600 dark:text-amber-400 shadow-xs' : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white' }}">
                <span>Pending</span>
                <span class="text-[10px] px-1.5 py-0.2 rounded-md bg-amber-50 dark:bg-amber-950/50 text-amber-600">{{ $pendingCount }}</span>
            </button>

            <button type="button"
                    wire:click="$set('status', 'spam')"
                    class="px-3 py-1.5 rounded-lg text-xs font-semibold transition flex items-center gap-1.5 {{ $status === 'spam' ? 'bg-white dark:bg-zinc-900 text-rose-600 dark:text-rose-400 shadow-xs' : 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white' }}">
                <span>Spam</span>
                <span class="text-[10px] px-1.5 py-0.2 rounded-md bg-rose-50 dark:bg-rose-950/50 text-rose-600">{{ $spamCount }}</span>
            </button>
        </div>

        <!-- Kolom Cari Komentar -->
        <div class="relative max-w-xs w-full">
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Cari nama, kata, atau artikel..."
                   class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition">
            <span class="absolute left-3 top-2.5 text-zinc-400 text-xs">🔍</span>
        </div>
    </div>

    <!-- Tabel Daftar Komentar -->
    <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-zinc-600 dark:text-zinc-300">
                <thead class="bg-zinc-50/75 dark:bg-zinc-800/40 text-zinc-400 uppercase text-[10px] font-bold tracking-wider border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-6 py-3.5">Pengirim</th>
                        <th class="px-6 py-3.5">Komentar & Target Artikel</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Waktu</th>
                        <th class="px-6 py-3.5 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse ($comments as $comment)
                        <tr class="hover:bg-zinc-50/60 dark:hover:bg-zinc-800/40 transition">
                            <!-- Kolom Pengirim -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->name ?? 'User') }}&background=6366f1&color=fff&size=80"
                                         alt="{{ $comment->user->name }}"
                                         class="w-8 h-8 rounded-full border border-zinc-200 dark:border-zinc-700">
                                    <div>
                                        <div class="font-bold text-zinc-900 dark:text-white text-xs">
                                            {{ $comment->user->name ?? 'Anonim' }}
                                        </div>
                                        <span class="text-[10px] text-zinc-400 block">{{ $comment->user->email ?? 'no-email' }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Kolom Komentar & Artikel -->
                            <td class="px-6 py-4 max-w-sm sm:max-w-md">
                                <p class="text-xs text-zinc-800 dark:text-zinc-200 leading-relaxed font-normal">
                                    "{{ $comment->content }}"
                                </p>
                                <div class="mt-1 flex items-center gap-1.5 text-[11px] text-zinc-400">
                                    <span>pada artikel:</span>
                                    <a href="/blog/{{ $comment->post->slug ?? '#' }}" target="_blank" class="font-medium text-indigo-600 dark:text-indigo-400 hover:underline truncate max-w-xs">
                                        {{ $comment->post->title ?? 'Artikel Telah Dihapus' }}
                                    </a>
                                </div>
                            </td>

                            <!-- Kolom Status -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 text-[10px] rounded-full font-bold uppercase tracking-wider {{ $comment->status === 'approved' ? 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/50' : ($comment->status === 'spam' ? 'bg-rose-50 text-rose-600 dark:bg-rose-950/50 dark:text-rose-400 border border-rose-200/50 dark:border-rose-800/50' : 'bg-amber-50 text-amber-600 dark:bg-amber-950/50 dark:text-amber-400 border border-amber-200/50 dark:border-amber-800/50') }}">
                                    {{ $comment->status }}
                                </span>
                            </td>

                            <!-- Kolom Waktu -->
                            <td class="px-6 py-4 text-zinc-400 whitespace-nowrap text-[11px]">
                                {{ $comment->created_at->diffForHumans() }}
                            </td>

                            <!-- Kolom Aksi -->
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-1.5">
                                @if ($comment->status !== 'approved')
                                    <button wire:click="updateStatus({{ $comment->id }}, 'approved')"
                                            class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 font-semibold text-[11px] transition">
                                        Setujui
                                    </button>
                                @endif

                                @if ($comment->status !== 'spam')
                                    <button wire:click="updateStatus({{ $comment->id }}, 'spam')"
                                            class="px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 font-semibold text-[11px] transition">
                                        Spam
                                    </button>
                                @endif

                                <button wire:click="delete({{ $comment->id }})"
                                        wire:confirm="Yakin ingin menghapus komentar ini secara permanen?"
                                        class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 font-semibold text-[11px] transition">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-zinc-400">
                                <div class="text-2xl mb-1">💬</div>
                                <p class="text-xs">Tidak ada komentar yang ditemukan pada filter ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($comments->hasPages())
            <div class="p-4 border-t border-zinc-100 dark:border-zinc-800">
                {{ $comments->links() }}
            </div>
        @endif
    </div>
</div>
