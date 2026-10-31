<?php

use Livewire\Component;
use App\Models\Subscriber;
use Illuminate\Support\Str;

new class extends Component {
    public string $email = '';
    public bool $subscribed = false;

    public function subscribe()
    {
        $this->validate([
            'email' => 'required|email|unique:subscribers,email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar sebagai pelanggan kami.',
        ]);

        Subscriber::create([
            'email' => $this->email,
            'token' => Str::random(32),
            'is_verified' => true,
        ]);

        $this->email = '';
        $this->subscribed = true;
    }
};
?>

<div class="bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-3xl p-8 sm:p-10 text-white shadow-xl my-12">
    <div class="max-w-xl mx-auto text-center">
        <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight mb-3">
            Dapatkan Notifikasi Artikel Terbaru
        </h3>
        <p class="text-indigo-100 text-sm leading-relaxed mb-6">
            Berlangganan buletin kami dan jadilah yang pertama membaca tutorial koding, tips teknologi, dan pembaruan terbaru.
        </p>

        @if ($subscribed)
            <div class="p-4 bg-emerald-500/20 border border-emerald-400 text-white rounded-2xl text-xs font-semibold">
                🎉 Terima kasih telah berlangganan! Kami akan mengabari Anda setiap kali ada artikel baru.
            </div>
        @else
            <form wire:submit="subscribe" class="flex flex-col sm:flex-row gap-2 max-w-md mx-auto">
                <input type="email"
                       wire:model="email"
                       placeholder="Masukkan alamat email Anda..."
                       class="flex-1 px-4 py-3 rounded-xl text-zinc-900 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                <button type="submit" class="px-6 py-3 bg-zinc-900 hover:bg-black text-white font-semibold text-xs rounded-xl shadow-md transition">
                    Langganan
                </button>
            </form>
            @error('email') <span class="text-xs text-rose-200 mt-2 block">{{ $message }}</span> @enderror
        @endif
    </div>
</div>
