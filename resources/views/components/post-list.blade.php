<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;

new #[Layout('layouts.public')] #[Title('DevBlog - Wawasan & Tutorial Pemrograman')] class extends Component {
    use WithPagination;

    #[Url]
    public $search = '';

    #[Url]
    public $category = '';

    #[Url]
    public $tag = '';

    public function updatingSearch() { $this->resetPage(); }
    public function updatingCategory() { $this->resetPage(); }
    public function updatingTag() { $this->resetPage(); }

    public function filterCategory($slug)
    {
        $this->category = ($this->category === $slug) ? '' : $slug;
        $this->resetPage();
    }

    public function filterTag($slug)
    {
        $this->tag = ($this->tag === $slug) ? '' : $slug;
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->reset(['search', 'category', 'tag']);
        $this->resetPage();
    }

    public function with()
    {
        $query = Post::where('status', 'published')
            ->with(['user', 'categories', 'tags'])
            ->latest('published_at');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('content', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->category) {
            $query->whereHas('categories', function ($q) {
                $q->where('slug', $this->category);
            });
        }

        if ($this->tag) {
            $query->whereHas('tags', function ($q) {
                $q->where('slug', $this->tag);
            });
        }

        return [
            'posts' => $query->paginate(6),
            'categories' => Category::withCount(['posts' => fn($q) => $q->where('status', 'published')])->get(),
            'tags' => Tag::withCount(['posts' => fn($q) => $q->where('status', 'published')])->get(),
        ];
    }
};
?>

<div>
    <!-- Hero Banner Elegan -->
    <section class="mb-12 text-center max-w-3xl mx-auto">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 border border-indigo-200/50 dark:border-indigo-800/50 mb-4 shadow-sm">
            ✨ Ruang Berbagi Pengetahuan & Tutorial
        </span>
        <h1 class="text-3xl sm:text-5xl font-extrabold text-zinc-900 dark:text-white tracking-tight leading-tight">
            Eksplorasi wawasan seputar <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-violet-500">dunia teknologi.</span>
        </h1>
        <p class="mt-3 text-sm sm:text-base text-zinc-500 dark:text-zinc-400 leading-relaxed">
            Kumpulan panduan praktis, artikel koding, dan tips pengembangan perangkat lunak modern.
        </p>
    </section>

    <!-- Layout Dua Kolom -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Sidebar Filter (Kiri - 4 Kolom) -->
        <aside class="lg:col-span-4 space-y-5 sticky top-24">

            <!-- Input Cari -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-5 rounded-2xl shadow-sm">
                <label class="block text-[11px] font-bold text-zinc-400 uppercase tracking-wider mb-2">Cari Artikel</label>
                <div class="relative">
                    <input type="text"
                           wire:model.live.debounce.300ms="search"
                           placeholder="Ketik topik artikel..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-zinc-200 dark:border-zinc-700 bg-zinc-50/50 dark:bg-zinc-800/50 text-zinc-900 dark:text-white placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition">
                    <span class="absolute left-3 top-2.5 text-zinc-400 text-xs">🔍</span>
                </div>
            </div>

            <!-- Kategori -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-5 rounded-2xl shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-[11px] font-bold text-zinc-400 uppercase tracking-wider">Kategori</h3>
                    @if ($category)
                        <button wire:click="$set('category', '')" class="text-[11px] font-semibold text-rose-500 hover:underline">Hapus Filter</button>
                    @endif
                </div>
                <div class="space-y-1">
                    @forelse ($categories as $cat)
                        <button type="button"
                                wire:click="filterCategory('{{ $cat->slug }}')"
                                class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium transition {{ $category === $cat->slug ? 'bg-indigo-600 text-white shadow-md shadow-indigo-500/20' : 'text-zinc-600 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800' }}">
                            <span class="flex items-center gap-2.5 truncate">
                                <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $cat->color }};"></span>
                                <span class="truncate">{{ $cat->name }}</span>
                            </span>
                            <span class="text-[10px] px-2 py-0.5 rounded-md {{ $category === $cat->slug ? 'bg-indigo-700 text-white' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-500' }}">
                                {{ $cat->posts_count }}
                            </span>
                        </button>
                    @empty
                        <span class="text-xs text-zinc-400">Belum ada kategori.</span>
                    @endforelse
                </div>
            </div>

            <!-- Tags -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-5 rounded-2xl shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-[11px] font-bold text-zinc-400 uppercase tracking-wider">Topik Populer</h3>
                    @if ($tag)
                        <button wire:click="$set('tag', '')" class="text-[11px] font-semibold text-rose-500 hover:underline">Hapus Filter</button>
                    @endif
                </div>
                <div class="flex flex-wrap gap-1.5">
                    @forelse ($tags as $t)
                        <button type="button"
                                wire:click="filterTag('{{ $t->slug }}')"
                                class="px-2.5 py-1 rounded-lg text-xs font-medium transition {{ $tag === $t->slug ? 'bg-indigo-600 text-white shadow-sm' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-700' }}">
                            #{{ $t->name }}
                        </button>
                    @empty
                        <span class="text-xs text-zinc-400">Belum ada tag.</span>
                    @endforelse
                </div>
            </div>

            <!-- Tombol Reset Semua -->
            @if ($search || $category || $tag)
                <button wire:click="clearFilters" class="w-full py-2.5 px-3 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 rounded-xl transition border border-rose-200 dark:border-rose-900 flex items-center justify-center gap-1.5">
                    <span>✕</span> Bersihkan Semua Filter
                </button>
            @endif
        </aside>

        <!-- Daftar Postingan (Kanan - 8 Kolom) -->
        <main class="lg:col-span-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @forelse ($posts as $post)
                    <article class="group bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 hover:border-zinc-300 dark:hover:border-zinc-700 transition-all duration-200 flex flex-col">
                        <!-- Gambar Kover -->
                        <a href="/blog/{{ $post->slug }}" wire:navigate class="block overflow-hidden aspect-[16/9] bg-zinc-100 dark:bg-zinc-800">
                            @if ($post->featured_image)
                                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-zinc-400 bg-gradient-to-tr from-zinc-100 to-indigo-50/50 dark:from-zinc-800 dark:to-zinc-800/50">
                                    <span class="text-xs font-semibold tracking-wider text-indigo-500">DevBlog Story</span>
                                </div>
                            @endif
                        </a>

                        <!-- Badan Kartu -->
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <!-- Badge Kategori -->
                                <div class="flex flex-wrap gap-1 mb-2.5">
                                    @foreach ($post->categories as $c)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold text-white" style="background-color: {{ $c->color }};">
                                            {{ $c->name }}
                                        </span>
                                    @endforeach
                                </div>

                                <!-- Judul Artikel -->
                                <h2 class="text-base font-bold text-zinc-900 dark:text-white line-clamp-2 group-hover:text-indigo-600 transition-colors leading-snug">
                                    <a href="/blog/{{ $post->slug }}" wire:navigate>
                                        {{ $post->title }}
                                    </a>
                                </h2>

                                <!-- Ringkasan -->
                                <p class="text-zinc-500 dark:text-zinc-400 text-xs mt-2 line-clamp-2 leading-relaxed">
                                    {{ Str::limit(strip_tags($post->content), 95) }}
                                </p>
                            </div>

                            <!-- Meta Info & Tombol -->
                            <div class="pt-4 mt-4 border-t border-zinc-100 dark:border-zinc-800/80 flex items-center justify-between text-[11px] text-zinc-400">
                                <div class="flex items-center gap-1.5 truncate">
                                    <span class="font-medium text-zinc-700 dark:text-zinc-300 truncate">{{ $post->user->name ?? 'Admin' }}</span>
                                    <span>•</span>
                                    <span>{{ $post->views_count }} views</span>
                                </div>
                                <a href="/blog/{{ $post->slug }}" wire:navigate class="font-semibold text-indigo-600 dark:text-indigo-400 group-hover:translate-x-0.5 transition-transform flex items-center gap-0.5 shrink-0">
                                    Baca &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full py-16 px-4 text-center bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 rounded-2xl">
                        <div class="text-3xl mb-2">🔍</div>
                        <h3 class="text-sm font-bold text-zinc-900 dark:text-white">Tidak ada artikel yang cocok</h3>
                        <p class="text-xs text-zinc-400 mt-1 max-w-sm mx-auto">Coba ganti kata kunci atau reset filter kategori/tag di sebelah kiri.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="pt-2">
                {{ $posts->links() }}
            </div>

            <!-- Form Langganan Newsletter -->
            <div class="pt-6">
                <livewire:subscribe-form />
            </div>
        </main>
    </div>
</div>
