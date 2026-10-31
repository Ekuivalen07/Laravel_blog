<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Str;

new class extends Component {
    use WithFileUploads;

    #[Validate('required|min:3', message: 'Judul artikel wajib diisi (minimal 3 karakter).')]
    public $title = '';

    public $slug = '';

    #[Validate('required', message: 'Konten artikel tidak boleh kosong.')]
    public $content = '';

    #[Validate('nullable|image|max:2048', message: 'Gambar maksimal berukuran 2MB.')]
    public $featured_image;

    #[Validate('required|array|min:1', message: 'Pilih minimal satu kategori.')]
    public $selectedCategories = [];

    public $selectedTags = [];

    public $status = 'draft';

    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }

    public function with()
    {
        return [
            'categories' => Category::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ];
    }

    public function save()
    {
        $this->validate();

        $imagePath = null;
        if ($this->featured_image) {
            $imagePath = $this->featured_image->store('posts', 'public');
        }

        $post = Post::create([
            'user_id' => auth()->id(),
            'title' => $this->title,
            'slug' => $this->slug ?: Str::slug($this->title),
            'content' => $this->content,
            'featured_image' => $imagePath,
            'status' => $this->status,
            'published_at' => $this->status === 'published' ? now() : null,
        ]);

        $post->categories()->attach($this->selectedCategories);
        if (!empty($this->selectedTags)) {
            $post->tags()->attach($this->selectedTags);
        }

        session()->flash('message', 'Artikel berhasil diterbitkan!');
        return $this->redirect('/posts', navigate: true);
    }
};
?>

<div class="p-6 lg:p-8 max-w-7xl mx-auto space-y-6">
    <!-- Header Halaman -->
    <div class="flex items-center justify-between pb-6 border-b border-zinc-200/80 dark:border-zinc-800">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="/posts" wire:navigate class="text-xs font-semibold text-zinc-400 hover:text-indigo-600 transition">
                    &larr; Kembali ke Kelola Artikel
                </a>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-900 dark:text-white tracking-tight">
                Tulis Artikel Baru
            </h1>
        </div>
    </div>

    <!-- Form Layout 2 Kolom -->
    <form wire:submit="save" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Kolom Kiri: Judul, Slug, & Editor Trix (8 Kolom) -->
        <div class="lg:col-span-8 space-y-6">

            <!-- Judul Artikel -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-6 rounded-2xl shadow-sm space-y-4">
                <div>
                    <label class="block text-xs font-bold text-zinc-500 uppercase tracking-wider mb-2">Judul Artikel</label>
                    <input type="text"
                           wire:model.live.debounce.300ms="title"
                           placeholder="Masukkan judul artikel yang menarik..."
                           class="w-full px-4 py-3 text-base sm:text-lg font-bold rounded-xl border border-zinc-200 dark:border-zinc-700 bg-zinc-50/50 dark:bg-zinc-800/50 text-zinc-900 dark:text-white placeholder:text-zinc-400 placeholder:font-normal focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition">
                    @error('title') <span class="text-xs text-rose-500 mt-1.5 block font-medium">{{ $message }}</span> @enderror
                </div>

                <!-- Slug Otomatis -->
                <div class="flex items-center gap-2 text-xs text-zinc-400 bg-zinc-50 dark:bg-zinc-800/40 px-3 py-2 rounded-lg border border-zinc-100 dark:border-zinc-800">
                    <span class="font-mono text-zinc-500">Permalink: /blog/</span>
                    <input type="text"
                           wire:model="slug"
                           readonly
                           class="bg-transparent border-none p-0 text-zinc-600 dark:text-zinc-300 font-mono text-xs focus:ring-0 w-full cursor-not-allowed">
                </div>
            </div>

            <!-- Trix Editor Konten -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-6 rounded-2xl shadow-sm space-y-3">
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs font-bold text-zinc-500 uppercase tracking-wider">Isi Konten</label>
                    <span class="text-[11px] text-zinc-400">Didukung format Markdown & HTML</span>
                </div>

                <div wire:ignore
                     x-data
                     x-init="$refs.trix.editor.loadHTML($wire.content)"
                     x-on:trix-change="$wire.set('content', $event.target.value)"
                     class="prose-editor">
                    <input id="x_content" type="hidden" name="content" value="{{ $content }}">
                    <trix-editor x-ref="trix"
                                 input="x_content"
                                 placeholder="Mulai menulis cerita, panduan, atau wawasan Anda di sini..."
                                 class="trix-content min-h-[360px] bg-zinc-50/40 dark:bg-zinc-800/40 border border-zinc-200 dark:border-zinc-700 rounded-xl text-zinc-900 dark:text-white p-4 focus:outline-none focus:ring-2 focus:ring-indigo-500/50"></trix-editor>
                </div>
                @error('content') <span class="text-xs text-rose-500 mt-1.5 block font-medium">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Kolom Kanan: Pengaturan Penerbitan (4 Kolom) -->
        <aside class="lg:col-span-4 space-y-6">

            <!-- Panel Publikasi / Publish Action -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-6 rounded-2xl shadow-sm space-y-5">
                <h3 class="text-xs font-bold text-zinc-500 uppercase tracking-wider pb-3 border-b border-zinc-100 dark:border-zinc-800">
                    Status Publikasi
                </h3>

                <!-- Pilihan Status -->
                <div class="grid grid-cols-2 gap-2">
                    <label class="flex flex-col items-center justify-center p-3 rounded-xl border text-xs font-semibold cursor-pointer transition {{ $status === 'draft' ? 'border-amber-500 bg-amber-50/60 text-amber-700 dark:bg-amber-950/40 dark:text-amber-400' : 'border-zinc-200 dark:border-zinc-700 text-zinc-600 dark:text-zinc-400 hover:bg-zinc-50 dark:hover:bg-zinc-800' }}">
                        <input type="radio" wire:model.live="status" value="draft" class="sr-only">
                        <span>📝 Draft</span>
                        <span class="text-[10px] font-normal text-zinc-400 mt-0.5">Simpan dulu</span>
                    </label>

                    <label class="flex flex-col items-center justify-center p-3 rounded-xl border text-xs font-semibold cursor-pointer transition {{ $status === 'published' ? 'border-emerald-500 bg-emerald-50/60 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400' : 'border-zinc-200 dark:border-zinc-700 text-zinc-600 dark:text-zinc-400 hover:bg-zinc-50 dark:hover:bg-zinc-800' }}">
                        <input type="radio" wire:model.live="status" value="published" class="sr-only">
                        <span>🚀 Published</span>
                        <span class="text-[10px] font-normal text-zinc-400 mt-0.5">Terbitkan</span>
                    </label>
                </div>

                <!-- Tombol Submit -->
                <button type="submit"
                        wire:loading.attr="disabled"
                        class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.99] text-white font-bold text-xs rounded-xl shadow-md shadow-indigo-500/20 transition flex items-center justify-center gap-2">
                    <span wire:loading.remove>
                        {{ $status === 'published' ? 'Terbitkan Artikel Sekarang' : 'Simpan Sebagai Draft' }}
                    </span>
                    <span wire:loading class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        Menyimpan...
                    </span>
                </button>
            </div>

            <!-- Unggah Gambar Kover -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-6 rounded-2xl shadow-sm space-y-4">
                <h3 class="text-xs font-bold text-zinc-500 uppercase tracking-wider pb-3 border-b border-zinc-100 dark:border-zinc-800">
                    Gambar Kover (Featured Image)
                </h3>

                @if ($featured_image)
                    <div class="relative overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700">
                        <img src="{{ $featured_image->temporaryUrl() }}" class="w-full h-36 object-cover">
                        <button type="button" wire:click="$set('featured_image', null)" class="absolute top-2 right-2 p-1.5 rounded-lg bg-zinc-900/80 hover:bg-zinc-900 text-white text-xs backdrop-blur-xs transition">
                            ✕
                        </button>
                    </div>
                @else
                    <label class="flex flex-col items-center justify-center border-2 border-dashed border-zinc-300 dark:border-zinc-700 rounded-xl p-6 text-center cursor-pointer hover:border-indigo-500 dark:hover:border-indigo-500 transition group bg-zinc-50/50 dark:bg-zinc-800/30">
                        <span class="text-2xl mb-1 group-hover:scale-110 transition-transform">🖼️</span>
                        <span class="text-xs font-semibold text-zinc-700 dark:text-zinc-200">Pilih gambar kover</span>
                        <span class="text-[10px] text-zinc-400 mt-0.5">PNG, JPG, WebP hingga 2MB</span>
                        <input type="file" wire:model="featured_image" accept="image/*" class="sr-only">
                    </label>
                @endif
                @error('featured_image') <span class="text-xs text-rose-500 block font-medium">{{ $message }}</span> @enderror
            </div>

            <!-- Kategori -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-6 rounded-2xl shadow-sm space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-zinc-100 dark:border-zinc-800">
                    <h3 class="text-xs font-bold text-zinc-500 uppercase tracking-wider">Kategori</h3>
                    <span class="text-[10px] text-zinc-400">Pilih minimal 1</span>
                </div>

                <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                    @foreach ($categories as $cat)
                        <label class="flex items-center justify-between p-2 rounded-xl hover:bg-zinc-50 dark:hover:bg-zinc-800/60 cursor-pointer text-xs font-medium text-zinc-700 dark:text-zinc-300 transition">
                            <span class="flex items-center gap-2">
                                <input type="checkbox" wire:model="selectedCategories" value="{{ $cat->id }}" class="rounded text-indigo-600 focus:ring-indigo-500">
                                <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $cat->color }};"></span>
                                <span>{{ $cat->name }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('selectedCategories') <span class="text-xs text-rose-500 block font-medium">{{ $message }}</span> @enderror
            </div>

            <!-- Tags -->
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-6 rounded-2xl shadow-sm space-y-4">
                <h3 class="text-xs font-bold text-zinc-500 uppercase tracking-wider pb-3 border-b border-zinc-100 dark:border-zinc-800">
                    Topik & Tag
                </h3>

                <div class="flex flex-wrap gap-1.5">
                    @foreach ($tags as $tag)
                        <label class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium cursor-pointer transition {{ in_array($tag->id, $selectedTags) ? 'bg-indigo-600 text-white' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-700' }}">
                            <input type="checkbox" wire:model.live="selectedTags" value="{{ $tag->id }}" class="sr-only">
                            <span>#{{ $tag->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </aside>
    </form>
</div>
