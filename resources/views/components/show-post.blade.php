<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Post;

new #[Layout('layouts.public')] class extends Component {
    public Post $post;

    public function mount(Post $post)
    {
        if ($post->status !== 'published') {
            abort(404);
        }

        // Catat kunjungan
        $post->increment('views_count');

        \App\Models\PostView::create([
            'post_id' => $post->id,
            'user_id' => auth()->id(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'viewed_at' => now(),
        ]);

        $this->post = $post->load(['categories', 'tags', 'user']);
    }
};
?>

<div class="max-w-4xl mx-auto">
    <!-- Tombol Kembali -->
    <div class="mb-8">
        <a href="/" wire:navigate class="inline-flex items-center gap-2 text-xs font-semibold text-zinc-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition group">
            <span class="p-1.5 rounded-lg bg-zinc-100 dark:bg-zinc-800 group-hover:bg-indigo-50 dark:group-hover:bg-indigo-950/50 transition">
                &larr;
            </span>
            Kembali ke Beranda
        </a>
    </div>

    <!-- Header Artikel -->
    <header class="mb-8 space-y-4">
        <!-- Badge Kategori -->
        <div class="flex flex-wrap gap-1.5">
            @foreach ($post->categories as $category)
                <a href="/?category={{ $category->slug }}" wire:navigate class="px-2.5 py-1 rounded-md text-xs font-semibold text-white shadow-sm transition hover:opacity-90" style="background-color: {{ $category->color }};">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        <!-- Judul Utama -->
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-zinc-900 dark:text-white tracking-tight leading-tight">
            {{ $post->title }}
        </h1>

        <!-- Info Penulis, Tanggal, & Views -->
        <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-b border-zinc-200/80 dark:border-zinc-800/80 py-3 text-xs text-zinc-500">
            <div class="flex items-center gap-3">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name ?? 'Admin') }}&background=6366f1&color=fff&size=100"
                     alt="{{ $post->user->name ?? 'Admin' }}"
                     class="w-8 h-8 rounded-full border border-zinc-200 dark:border-zinc-700">
                <div>
                    <span class="font-bold text-zinc-900 dark:text-white block">{{ $post->user->name ?? 'Admin' }}</span>
                    <span class="text-[11px] text-zinc-400">Penulis Artikel</span>
                </div>
            </div>

            <div class="flex items-center gap-3 text-zinc-400">
                <time>{{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}</time>
                <span>&bull;</span>
                <span class="px-2.5 py-1 rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 font-medium">
                    👁️ {{ number_format($post->views_count) }} views
                </span>
            </div>
        </div>
    </header>

    <!-- Gambar Kover -->
    @if ($post->featured_image)
        <div class="mb-10 overflow-hidden rounded-3xl border border-zinc-200/80 dark:border-zinc-800 shadow-md">
            <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-auto max-h-[480px] object-cover">
        </div>
    @endif

    <!-- Konten Artikel (Tipografi Elegan) -->
    <article class="prose prose-zinc dark:prose-invert max-w-none text-zinc-800 dark:text-zinc-200 leading-relaxed text-base sm:text-lg mb-12">
        {!! $post->content !!}
    </article>

    <!-- Topik Terkait (Tags) -->
    @if ($post->tags->isNotEmpty())
        <div class="pt-6 border-t border-zinc-200/80 dark:border-zinc-800 flex items-center flex-wrap gap-2 mb-12">
            <span class="text-xs font-bold text-zinc-400 uppercase tracking-wider mr-2">Topik:</span>
            @foreach ($post->tags as $tag)
                <a href="/?tag={{ $tag->slug }}" wire:navigate class="px-3 py-1 bg-zinc-100 dark:bg-zinc-800 hover:bg-indigo-50 dark:hover:bg-indigo-950/40 hover:text-indigo-600 dark:hover:text-indigo-400 text-zinc-600 dark:text-zinc-300 rounded-lg text-xs font-medium transition border border-transparent hover:border-indigo-200">
                    #{{ $tag->name }}
                </a>
            @endforeach
        </div>
    @endif

    <!-- Komponen Komentar & Diskusi -->
    <livewire:comments :post="$post" />
</div>
