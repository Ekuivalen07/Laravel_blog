<?php

use Livewire\Component;
use App\Models\Post;
use App\Models\Comment;

new class extends Component {
    public Post $post;
    public string $newComment = '';
    public ?int $replyingTo = null;
    public string $replyContent = '';

    public function postComment()
    {
        if (!auth()->check()) {
            return $this->redirect('/login', navigate: true);
        }

        $this->validate([
            'newComment' => 'required|min:3|max:1000',
        ], [
            'newComment.required' => 'Komentar tidak boleh kosong.',
            'newComment.min' => 'Komentar minimal 3 karakter.',
        ]);

        $comment = Comment::create([
            'post_id' => $this->post->id,
            'user_id' => auth()->id(),
            'content' => $this->newComment,
            'status' => 'approved',
        ]);

        if ($this->post->user && $this->post->user_id !== auth()->id()) {
            $this->post->user->notify(new \App\Notifications\NewCommentNotification($comment));
        }

        $this->newComment = '';
    }

    public function startReply($commentId)
    {
        if (!auth()->check()) {
            return $this->redirect('/login', navigate: true);
        }

        $this->replyingTo = $commentId;
        $this->replyContent = '';
    }

    public function cancelReply()
    {
        $this->replyingTo = null;
        $this->replyContent = '';
    }

    public function postReply($parentId)
    {
        if (!auth()->check()) {
            return $this->redirect('/login', navigate: true);
        }

        $this->validate([
            'replyContent' => 'required|min:2|max:1000',
        ], [
            'replyContent.required' => 'Balasan tidak boleh kosong.',
        ]);

        $reply = Comment::create([
            'post_id' => $this->post->id,
            'user_id' => auth()->id(),
            'parent_id' => $parentId,
            'content' => $this->replyContent,
            'status' => 'approved',
        ]);

        if ($this->post->user && $this->post->user_id !== auth()->id()) {
            $this->post->user->notify(new \App\Notifications\NewCommentNotification($reply));
        }

        $this->replyingTo = null;
        $this->replyContent = '';
    }

    public function with()
    {
        return [
            'comments' => Comment::where('post_id', $this->post->id)
                ->topLevel()
                ->approved()
                ->with(['user', 'replies.user'])
                ->latest()
                ->get()
        ];
    }
};
?>

<section class="mt-14 pt-10 border-t border-zinc-200/80 dark:border-zinc-800">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h3 class="text-xl font-extrabold text-zinc-900 dark:text-white tracking-tight">
                Diskusi Pembaca
            </h3>
            <p class="text-xs text-zinc-400 mt-0.5">Tinggalkan pemikiran atau pertanyaan kamu seputar artikel ini</p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600 dark:text-indigo-400">
            {{ $comments->count() }} Komentar
        </span>
    </div>

    <!-- Input Komentar Utama -->
    @auth
        <form wire:submit="postComment" class="mb-10 bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-4 sm:p-5 rounded-2xl shadow-sm">
            <div class="mb-3">
                <textarea wire:model="newComment"
                          rows="3"
                          placeholder="Bagikan pandangan atau pertanyaan kamu..."
                          class="w-full px-4 py-3 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-zinc-50/50 dark:bg-zinc-800/50 text-zinc-900 dark:text-white text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition placeholder:text-zinc-400"></textarea>
                @error('newComment') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
            </div>
            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-sm shadow-indigo-500/20 transition">
                    Kirim Komentar
                </button>
            </div>
        </form>
    @else
        <div class="mb-10 p-6 rounded-2xl bg-gradient-to-r from-zinc-100 to-indigo-50/30 dark:from-zinc-900 dark:to-zinc-800/40 border border-zinc-200/80 dark:border-zinc-800 text-center">
            <p class="text-xs sm:text-sm text-zinc-600 dark:text-zinc-400">
                Ingin bergabung dalam diskusi? Silakan <a href="/login" wire:navigate class="font-bold text-indigo-600 dark:text-indigo-400 hover:underline">masuk ke akun kamu</a>.
            </p>
        </div>
    @endauth

    <!-- List Komentar -->
    <div class="space-y-4">
        @forelse ($comments as $comment)
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-5 rounded-2xl shadow-sm">
                <!-- Header Komentar -->
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->name ?? 'User') }}&background=6366f1&color=fff&size=100"
                             alt="{{ $comment->user->name }}"
                             class="w-8 h-8 rounded-full border border-zinc-200 dark:border-zinc-700">
                        <div>
                            <span class="text-xs font-bold text-zinc-900 dark:text-white block">{{ $comment->user->name ?? 'Anonim' }}</span>
                            <span class="text-[10px] text-zinc-400">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                    </div>

                    @auth
                        <button type="button"
                                wire:click="startReply({{ $comment->id }})"
                                class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                            Balas
                        </button>
                    @endauth
                </div>

                <!-- Isi Komentar -->
                <p class="text-xs sm:text-sm text-zinc-700 dark:text-zinc-300 leading-relaxed pl-11">
                    {{ $comment->content }}
                </p>

                <!-- Form Balas Komentar -->
                @if ($replyingTo === $comment->id)
                    <div class="mt-4 pl-11">
                        <form wire:submit="postReply({{ $comment->id }})" class="p-3 bg-zinc-50 dark:bg-zinc-800/60 border border-zinc-200 dark:border-zinc-700 rounded-xl space-y-2">
                            <textarea wire:model="replyContent"
                                      rows="2"
                                      placeholder="Ketik balasan untuk {{ $comment->user->name }}..."
                                      class="w-full px-3 py-2 rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-white text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/50"></textarea>
                            @error('replyContent') <span class="text-xs text-rose-500 block">{{ $message }}</span> @enderror

                            <div class="flex gap-2 justify-end">
                                <button type="button" wire:click="cancelReply" class="px-3 py-1.5 text-zinc-500 hover:text-zinc-800 text-xs font-medium">
                                    Batal
                                </button>
                                <button type="submit" class="px-4 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                                    Kirim Balasan
                                </button>
                            </div>
                        </form>
                    </div>
                @endif

                <!-- Balasan Menjorok (Threaded Replies) -->
                @if ($comment->replies->isNotEmpty())
                    <div class="mt-4 pt-4 border-t border-zinc-100 dark:border-zinc-800/80 pl-6 sm:pl-10 space-y-3">
                        @foreach ($comment->replies as $reply)
                            <div class="flex items-start gap-3 bg-zinc-50/70 dark:bg-zinc-800/40 p-3.5 rounded-xl border border-zinc-100 dark:border-zinc-800">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($reply->user->name ?? 'User') }}&background=10b981&color=fff&size=100"
                                     alt="{{ $reply->user->name }}"
                                     class="w-6 h-6 rounded-full mt-0.5 border border-zinc-200 dark:border-zinc-700">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between mb-1 text-xs">
                                        <span class="font-bold text-zinc-900 dark:text-white">{{ $reply->user->name ?? 'Anonim' }}</span>
                                        <span class="text-[10px] text-zinc-400">{{ $reply->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-xs text-zinc-700 dark:text-zinc-300 leading-relaxed">
                                        {{ $reply->content }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <div class="py-12 text-center text-zinc-400 bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 rounded-2xl">
                <span class="text-2xl block mb-1">💬</span>
                <p class="text-xs">Belum ada tanggapan. Jadilah yang pertama berkomentar!</p>
            </div>
        @endforelse
    </div>
</section>
