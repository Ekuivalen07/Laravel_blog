<?php

use Livewire\Component;
use App\Models\Post;
use App\Models\PostView;
use App\Models\Comment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

new class extends Component {
    public function with()
    {
        $totalPosts = Post::count();
        $totalViews = Post::sum('views_count');
        $totalComments = Comment::count();
        $totalUsers = User::count();

        $mostViewedPosts = Post::where('status', 'published')
            ->orderByDesc('views_count')
            ->take(5)
            ->get();

        $recentComments = Comment::with(['user', 'post'])
            ->latest()
            ->take(5)
            ->get();

        $days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $days->push(Carbon::today()->subDays($i)->format('Y-m-d'));
        }

        $viewsPerDay = PostView::where('viewed_at', '>=', Carbon::today()->subDays(6)->startOfDay())
            ->select(DB::raw('DATE(viewed_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->pluck('count', 'date');

        $chartLabels = $days->map(fn($date) => Carbon::parse($date)->format('d M'))->toArray();
        $chartValues = $days->map(fn($date) => $viewsPerDay->get($date, 0))->toArray();

        return [
            'totalPosts' => $totalPosts,
            'totalViews' => $totalViews,
            'totalComments' => $totalComments,
            'totalUsers' => $totalUsers,
            'mostViewedPosts' => $mostViewedPosts,
            'recentComments' => $recentComments,
            'chartLabels' => $chartLabels,
            'chartValues' => $chartValues,
        ];
    }
};
?>

<div class="p-6 lg:p-8 space-y-8 max-w-7xl mx-auto">
    <!-- Header Dashboard -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-6 border-b border-zinc-200/80 dark:border-zinc-800">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-900 dark:text-white tracking-tight">
                Ringkasan Analitik
            </h1>
            <p class="text-xs sm:text-sm text-zinc-500 mt-1">
                Halo, <span class="font-semibold text-zinc-700 dark:text-zinc-300">{{ auth()->user()->name }}</span>. Berikut performa platform dan aktivitas pembaca terbaru.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="/" target="_blank" class="px-4 py-2 bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-zinc-700 dark:text-zinc-300 rounded-xl text-xs font-semibold transition flex items-center gap-1.5">
                <span>Lihat Web</span> &rarr;
            </a>
            <a href="/posts/create" wire:navigate class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-semibold shadow-sm shadow-indigo-500/20 transition flex items-center gap-1.5">
                <span>+</span> Tulis Artikel
            </a>
        </div>
    </div>

    <!-- Livewire Island: 4 Kartu Metrik -->
    @island
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Total Posts -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-5 rounded-2xl shadow-sm hover:border-zinc-300 dark:hover:border-zinc-700 transition">
            <div class="flex items-center justify-between text-zinc-400 mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider">Total Artikel</span>
                <span class="p-2 rounded-xl bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600 dark:text-indigo-400 text-sm">📝</span>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-black text-zinc-900 dark:text-white tracking-tight">{{ number_format($totalPosts) }}</span>
                <span class="text-[11px] text-zinc-400">Postingan</span>
            </div>
        </div>

        <!-- Total Views -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-5 rounded-2xl shadow-sm hover:border-zinc-300 dark:hover:border-zinc-700 transition">
            <div class="flex items-center justify-between text-zinc-400 mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider">Total Tayangan</span>
                <span class="p-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 text-sm">👁️</span>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-black text-zinc-900 dark:text-white tracking-tight">{{ number_format($totalViews) }}</span>
                <span class="text-[11px] text-zinc-400">Kunjungan</span>
            </div>
        </div>

        <!-- Total Comments -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-5 rounded-2xl shadow-sm hover:border-zinc-300 dark:hover:border-zinc-700 transition">
            <div class="flex items-center justify-between text-zinc-400 mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider">Total Komentar</span>
                <span class="p-2 rounded-xl bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 text-sm">💬</span>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-black text-zinc-900 dark:text-white tracking-tight">{{ number_format($totalComments) }}</span>
                <span class="text-[11px] text-zinc-400">Interaksi</span>
            </div>
        </div>

        <!-- Total Users -->
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-5 rounded-2xl shadow-sm hover:border-zinc-300 dark:hover:border-zinc-700 transition">
            <div class="flex items-center justify-between text-zinc-400 mb-3">
                <span class="text-[11px] font-bold uppercase tracking-wider">Total Pengguna</span>
                <span class="p-2 rounded-xl bg-violet-50 dark:bg-violet-950/50 text-violet-600 dark:text-violet-400 text-sm">👥</span>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-3xl font-black text-zinc-900 dark:text-white tracking-tight">{{ number_format($totalUsers) }}</span>
                <span class="text-[11px] text-zinc-400">Akun Terdaftar</span>
            </div>
        </div>
    </div>
    @endisland

    <!-- Grid Tengah: Grafik & Komentar -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Grafik Tren Kunjungan (8 Kolom) -->
        <div class="lg:col-span-8 bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-6 rounded-2xl shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-sm font-bold text-zinc-900 dark:text-white">Tren Kunjungan 7 Hari Terakhir</h2>
                    <p class="text-[11px] text-zinc-400">Volume pembaca harian yang tercatat di sistem</p>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-lg bg-indigo-50 dark:bg-indigo-950/50 text-indigo-600 dark:text-indigo-400 font-semibold">
                    Real-time Views
                </span>
            </div>
            <div class="relative h-72 w-full">
                <canvas id="viewsChart"></canvas>
            </div>
        </div>

        <!-- Komentar Terbaru (4 Kolom) -->
        <div class="lg:col-span-4 bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 p-6 rounded-2xl shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-sm font-bold text-zinc-900 dark:text-white">Diskusi Terbaru</h2>
                    <a href="/comments" wire:navigate class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                        Kelola &rarr;
                    </a>
                </div>
                <div class="space-y-4">
                    @forelse ($recentComments as $comment)
                        <div class="flex items-start gap-3 pb-3 border-b border-zinc-100 dark:border-zinc-800/80 last:border-none last:pb-0">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->name ?? 'User') }}&background=6366f1&color=fff&size=80"
                                 alt="{{ $comment->user->name }}"
                                 class="w-8 h-8 rounded-full border border-zinc-200 dark:border-zinc-700 shrink-0 mt-0.5">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between text-xs mb-0.5">
                                    <span class="font-bold text-zinc-900 dark:text-white truncate">{{ $comment->user->name ?? 'Anonim' }}</span>
                                    <span class="text-[10px] text-zinc-400 shrink-0">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-xs text-zinc-600 dark:text-zinc-300 truncate">{{ $comment->content }}</p>
                                <span class="text-[10px] text-indigo-500 truncate block mt-0.5">di "{{ $comment->post->title ?? 'Post' }}"</span>
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center text-zinc-400 text-xs">
                            Belum ada komentar terbaru.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Artikel Populer -->
    <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-6 pb-4 border-b border-zinc-100 dark:border-zinc-800">
            <h2 class="text-sm font-bold text-zinc-900 dark:text-white">5 Artikel Paling Banyak Dibaca</h2>
            <p class="text-[11px] text-zinc-400">Postingan dengan angka tayangan tertinggi sepanjang waktu</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-zinc-600 dark:text-zinc-300">
                <thead class="bg-zinc-50/75 dark:bg-zinc-800/40 text-zinc-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="px-6 py-3.5">Peringkat & Judul</th>
                        <th class="px-6 py-3.5">Tanggal Terbit</th>
                        <th class="px-6 py-3.5 text-right">Total Tayangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse ($mostViewedPosts as $index => $p)
                        <tr class="hover:bg-zinc-50/60 dark:hover:bg-zinc-800/40 transition">
                            <td class="px-6 py-4 flex items-center gap-3">
                                <span class="w-6 h-6 rounded-lg flex items-center justify-center font-bold text-[11px] {{ $index === 0 ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300' : 'bg-zinc-100 dark:bg-zinc-800 text-zinc-500' }}">
                                    {{ $index + 1 }}
                                </span>
                                <a href="/blog/{{ $p->slug }}" target="_blank" class="font-semibold text-zinc-900 dark:text-white hover:text-indigo-600 transition truncate max-w-md">
                                    {{ $p->title }}
                                </a>
                            </td>
                            <td class="px-6 py-4 text-zinc-400">
                                {{ $p->published_at ? $p->published_at->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right font-black text-indigo-600 dark:text-indigo-400 text-sm">
                                {{ number_format($p->views_count) }} <span class="text-[10px] font-normal text-zinc-400">views</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-zinc-400">
                                Belum ada artikel yang diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Script Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('livewire:navigated', initViewsChart);
        document.addEventListener('DOMContentLoaded', initViewsChart);

        function initViewsChart() {
            const ctx = document.getElementById('viewsChart');
            if (!ctx) return;

            if (window.myViewsChart) {
                window.myViewsChart.destroy();
            }

            const labels = @json($chartLabels);
            const data = @json($chartValues);

            window.myViewsChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Kunjungan',
                        data: data,
                        borderColor: '#6366f1',
                        backgroundColor: (context) => {
                            const chart = context.chart;
                            const { ctx, chartArea } = chart;
                            if (!chartArea) return null;
                            const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                            gradient.addColorStop(0, 'rgba(99, 102, 241, 0.25)');
                            gradient.addColorStop(1, 'rgba(99, 102, 241, 0.0)');
                            return gradient;
                        },
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#6366f1',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#18181b',
                            padding: 10,
                            cornerRadius: 8,
                            titleFont: { size: 11 },
                            bodyFont: { size: 12, weight: 'bold' }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 }
                        }
                    }
                }
            });
        }
    </script>
</div>
