<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Spatie\Permission\Models\Role;

new class extends Component {
    use WithPagination;

    public string $search = '';
    public string $roleFilter = '';

    public function updatingSearch() { $this->resetPage(); }
    public function updatingRoleFilter() { $this->resetPage(); }

    public function changeRole($userId, $newRole)
    {
        $user = User::findOrFail($userId);

        // Mencegah akun admin utama mengubah perannya sendiri secara tidak sengaja
        if ($user->id === auth()->id() && $newRole !== 'admin') {
            session()->flash('error', 'Anda tidak dapat menurunkan peran akun Anda sendiri.');
            return;
        }

        $user->syncRoles([$newRole]);
        session()->flash('message', "Peran untuk {$user->name} berhasil diperbarui menjadi {$newRole}.");
    }

    public function with()
    {
        $query = User::with('roles')->latest();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->roleFilter) {
            $query->role($this->roleFilter);
        }

        return [
            'users' => $query->paginate(10),
            'allRoles' => Role::all(),
            'totalUsers' => User::count(),
        ];
    }
};
?>

<div class="p-6 lg:p-8 space-y-6 max-w-7xl mx-auto">
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-6 border-b border-zinc-200/80 dark:border-zinc-800">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-900 dark:text-white tracking-tight">
                Manajemen Pengguna
            </h1>
            <p class="text-xs sm:text-sm text-zinc-500 mt-1">
                Kelola hak akses, peran pengguna (Spatie Roles), dan pantau akun yang terdaftar.
            </p>
        </div>
        <span class="text-xs px-3.5 py-1.5 rounded-xl bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300 font-semibold">
            Total: {{ number_format($totalUsers) }} Pengguna
        </span>
    </div>

    <!-- Alert Notifikasi -->
    @if (session()->has('message'))
        <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-300 text-xs font-medium flex items-center gap-2">
            <span>✓</span>
            <span>{{ session('message') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-xs font-medium flex items-center gap-2">
            <span>✕</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Bar Filter & Pencarian -->
    <div class="flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-3">
        <div class="relative max-w-md w-full">
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Cari nama atau alamat email..."
                   class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-zinc-900 dark:text-white placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 focus:border-indigo-500 transition">
            <span class="absolute left-3 top-2.5 text-zinc-400 text-xs">🔍</span>
        </div>

        <div class="flex items-center gap-2">
            <select wire:model.live="roleFilter"
                    class="px-3 py-2 rounded-xl text-xs font-medium border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-zinc-700 dark:text-zinc-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/50">
                <option value="">Semua Peran</option>
                @foreach ($allRoles as $role)
                    <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Tabel Pengguna -->
    <div class="bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-zinc-600 dark:text-zinc-300">
                <thead class="bg-zinc-50/75 dark:bg-zinc-800/40 text-zinc-400 uppercase text-[10px] font-bold tracking-wider border-b border-zinc-100 dark:border-zinc-800">
                    <tr>
                        <th class="px-6 py-3.5">Nama & Profil</th>
                        <th class="px-6 py-3.5">Alamat Email</th>
                        <th class="px-6 py-3.5">Peran Saat Ini</th>
                        <th class="px-6 py-3.5">Terdaftar Sejak</th>
                        <th class="px-6 py-3.5 text-right">Ubah Hak Akses</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse ($users as $user)
                        <tr class="hover:bg-zinc-50/60 dark:hover:bg-zinc-800/40 transition">
                            <!-- Kolom Info Pengguna -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=6366f1&color=fff&size=80"
                                         alt="{{ $user->name }}"
                                         class="w-8 h-8 rounded-full border border-zinc-200 dark:border-zinc-700">
                                    <div>
                                        <div class="font-bold text-zinc-900 dark:text-white text-xs flex items-center gap-1.5">
                                            <span>{{ $user->name }}</span>
                                            @if ($user->id === auth()->id())
                                                <span class="text-[9px] px-1.5 py-0.2 rounded-md bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 font-semibold">(Anda)</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Kolom Email -->
                            <td class="px-6 py-4 text-zinc-500 whitespace-nowrap text-xs">
                                {{ $user->email }}
                            </td>

                            <!-- Kolom Peran -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex flex-wrap gap-1">
                                    @forelse ($user->roles as $r)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $r->name === 'admin' ? 'bg-purple-50 text-purple-600 dark:bg-purple-950/50 dark:text-purple-400 border border-purple-200/50 dark:border-purple-800/50' : ($r->name === 'author' ? 'bg-blue-50 text-blue-600 dark:bg-blue-950/50 dark:text-blue-400 border border-blue-200/50 dark:border-blue-800/50' : 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400 border border-zinc-200/50 dark:border-zinc-700') }}">
                                            {{ $r->name }}
                                        </span>
                                    @empty
                                        <span class="text-zinc-400 text-[11px]">-</span>
                                    @endforelse
                                </div>
                            </td>

                            <!-- Kolom Tanggal Bergabung -->
                            <td class="px-6 py-4 text-zinc-400 whitespace-nowrap text-[11px]">
                                {{ $user->created_at->format('d M Y') }}
                            </td>

                            <!-- Kolom Aksi Ubah Peran -->
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <select wire:change="changeRole({{ $user->id }}, $event.target.value)"
                                        class="px-2.5 py-1 rounded-lg text-xs font-semibold border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 cursor-pointer">
                                    @foreach ($allRoles as $role)
                                        <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                            Set {{ ucfirst($role->name) }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-zinc-400">
                                <div class="text-2xl mb-1">👥</div>
                                <p class="text-xs">Tidak ada pengguna yang sesuai kriteria.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($users->hasPages())
            <div class="p-4 border-t border-zinc-100 dark:border-zinc-800">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
