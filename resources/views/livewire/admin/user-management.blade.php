<div class="h-full overflow-y-auto bg-white dark:bg-neutral-900">
    <div class="p-4 md:p-8">
        <div class="max-w-7xl mx-auto space-y-6">
            
            {{-- Header --}}
            <div class="bg-white dark:bg-neutral-900 rounded-2xl shadow-sm p-6 border border-gray-100 dark:border-neutral-800">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white flex items-center gap-3">
                            <div class="w-12 h-12 bg-red-600 rounded-2xl flex items-center justify-center">
                                <i data-lucide="shield" class="w-6 h-6 text-white"></i>
                            </div>
                            Manajemen Users
                        </h1>
                        <p class="text-sm text-gray-600 dark:text-neutral-400 mt-2">Kelola semua pengguna sistem</p>
                    </div>
                    <button wire:click="openCreateModal" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl flex items-center gap-2 transition-all shadow-lg hover:shadow-xl font-semibold">
                        <i data-lucide="user-plus" class="w-5 h-5"></i>
                        Tambah User
                    </button>
                </div>
            </div>

            {{-- Flash Messages --}}
            @if (session()->has('message'))
                <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-200 px-6 py-4 rounded-xl flex items-center gap-3">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                    <span>{{ session('message') }}</span>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-200 px-6 py-4 rounded-xl flex items-center gap-3">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Filters --}}
            <div class="bg-white dark:bg-neutral-900 rounded-2xl shadow-sm p-6 border border-gray-100 dark:border-neutral-800">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-neutral-300 mb-2">
                            <i data-lucide="search" class="w-4 h-4 inline"></i> Cari
                        </label>
                        <input type="text" 
                               wire:model.live.debounce.300ms="search" 
                               placeholder="Nama atau email..."
                               class="w-full px-4 py-2.5 border border-gray-300 dark:border-neutral-700 rounded-xl bg-white dark:bg-neutral-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-neutral-300 mb-2">
                            <i data-lucide="shield" class="w-4 h-4 inline"></i> Role
                        </label>
                        <select wire:model.live="filterRole" 
                                class="w-full px-4 py-2.5 border border-gray-300 dark:border-neutral-700 rounded-xl bg-white dark:bg-neutral-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            <option value="">Semua Role</option>
                            <option value="admin">Admin</option>
                            <option value="users">Users</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-neutral-300 mb-2">
                            <i data-lucide="user" class="w-4 h-4 inline"></i> Type
                        </label>
                        <select wire:model.live="filterType" 
                                class="w-full px-4 py-2.5 border border-gray-300 dark:border-neutral-700 rounded-xl bg-white dark:bg-neutral-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            <option value="">Semua Type</option>
                            <option value="guru">Guru</option>
                            <option value="anonim">Anonim</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-neutral-300 mb-2">
                            <i data-lucide="check-circle" class="w-4 h-4 inline"></i> Status
                        </label>
                        <select wire:model.live="filterApproval" 
                                class="w-full px-4 py-2.5 border border-gray-300 dark:border-neutral-700 rounded-xl bg-white dark:bg-neutral-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            <option value="">Semua Status</option>
                            <option value="1">Disetujui</option>
                            <option value="0">Pending</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="bg-white dark:bg-neutral-900 rounded-2xl shadow-sm border border-gray-100 dark:border-neutral-800 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-800">
                        <thead class="bg-gray-50 dark:bg-neutral-950">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 dark:text-neutral-400 uppercase tracking-wider">
                                    User
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 dark:text-neutral-400 uppercase tracking-wider">
                                    Role
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 dark:text-neutral-400 uppercase tracking-wider">
                                    Type
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 dark:text-neutral-400 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 dark:text-neutral-400 uppercase tracking-wider">
                                    Terdaftar
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 dark:text-neutral-400 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-neutral-800">
                            @forelse ($users as $user)
                                <tr class="hover:bg-gray-50 dark:hover:bg-neutral-800 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center text-white font-bold shadow-lg">
                                                {{ $user->initials() }}
                                            </div>
                                            <div>
                                                <div class="text-sm font-semibold text-gray-900 dark:text-white">
                                                    {{ $user->name }}
                                                </div>
                                                <div class="text-xs text-gray-500 dark:text-neutral-400">
                                                    {{ $user->email }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs font-bold rounded-full 
                                            {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300' : 'bg-gray-100 text-gray-800 dark:bg-neutral-800 dark:text-neutral-300' }}">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs font-bold rounded-full 
                                            {{ $user->type === 'guru' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300' : 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' }}">
                                            {{ ucfirst($user->type) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($user->is_approved)
                                            <span class="px-3 py-1 inline-flex items-center gap-1 text-xs font-bold rounded-full bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                                <i data-lucide="check" class="w-3 h-3"></i>
                                                Disetujui
                                            </span>
                                        @else
                                            <span class="px-3 py-1 inline-flex items-center gap-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                                <i data-lucide="clock" class="w-3 h-3"></i>
                                                Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-neutral-400">
                                        {{ $user->created_at->diffForHumans() }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex justify-end gap-2">
                                            @if (!$user->is_approved)
                                                <button wire:click="approveUser({{ $user->id }})" 
                                                        class="p-2 text-green-600 hover:bg-green-50 dark:hover:bg-green-900/20 rounded-lg transition"
                                                        title="Setujui">
                                                    <i data-lucide="check" class="w-4 h-4"></i>
                                                </button>
                                            @else
                                                <button wire:click="rejectUser({{ $user->id }})" 
                                                        class="p-2 text-yellow-600 hover:bg-yellow-50 dark:hover:bg-yellow-900/20 rounded-lg transition"
                                                        title="Batalkan Persetujuan">
                                                    <i data-lucide="x" class="w-4 h-4"></i>
                                                </button>
                                            @endif
                                            
                                            <button wire:click="openEditModal({{ $user->id }})" 
                                                    class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition"
                                                    title="Edit">
                                                <i data-lucide="edit" class="w-4 h-4"></i>
                                            </button>
                                            
                                            @if ($user->id !== auth()->id())
                                                <button wire:click="delete({{ $user->id }})" 
                                                        wire:confirm="Apakah Anda yakin ingin menghapus user ini?"
                                                        class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition"
                                                        title="Hapus">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <div class="w-16 h-16 bg-gray-100 dark:bg-neutral-800 rounded-full flex items-center justify-center">
                                                <i data-lucide="users" class="w-8 h-8 text-gray-400"></i>
                                            </div>
                                            <p class="text-gray-500 dark:text-neutral-400 font-medium">Tidak ada data user</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($users->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-neutral-800">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- Modal --}}
    @if ($showModal)
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity z-50 flex items-center justify-center p-4" wire:click="closeModal">
            <div class="bg-white dark:bg-neutral-900 rounded-2xl shadow-2xl w-full max-w-lg transform transition-all border border-gray-200 dark:border-neutral-800"
                 wire:click.stop>
                <form wire:submit.prevent="save">
                    {{-- Modal Header --}}
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-neutral-800">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                                <i data-lucide="{{ $editMode ? 'edit' : 'user-plus' }}" class="w-5 h-5"></i>
                                {{ $editMode ? 'Edit User' : 'Tambah User Baru' }}
                            </h3>
                            <button type="button" wire:click="closeModal" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition">
                                <i data-lucide="x" class="w-6 h-6"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Modal Body --}}
                    <div class="px-6 py-4 space-y-4 max-h-[60vh] overflow-y-auto">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-neutral-300 mb-2">
                                Nama Lengkap
                            </label>
                            <input type="text" 
                                   wire:model="name" 
                                   class="w-full px-4 py-2.5 border border-gray-300 dark:border-neutral-700 rounded-xl bg-white dark:bg-neutral-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            @error('name') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-neutral-300 mb-2">
                                Email
                            </label>
                            <input type="email" 
                                   wire:model="email" 
                                   class="w-full px-4 py-2.5 border border-gray-300 dark:border-neutral-700 rounded-xl bg-white dark:bg-neutral-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            @error('email') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-neutral-300 mb-2">
                                Password {{ $editMode ? '(Kosongkan jika tidak ingin mengubah)' : '' }}
                            </label>
                            <input type="password" 
                                   wire:model="password" 
                                   class="w-full px-4 py-2.5 border border-gray-300 dark:border-neutral-700 rounded-xl bg-white dark:bg-neutral-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            @error('password') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-neutral-300 mb-2">
                                Konfirmasi Password
                            </label>
                            <input type="password" 
                                   wire:model="password_confirmation" 
                                   class="w-full px-4 py-2.5 border border-gray-300 dark:border-neutral-700 rounded-xl bg-white dark:bg-neutral-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 dark:text-neutral-300 mb-2">
                                    Role
                                </label>
                                <select wire:model="role" 
                                        class="w-full px-4 py-2.5 border border-gray-300 dark:border-neutral-700 rounded-xl bg-white dark:bg-neutral-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                                    <option value="users">Users</option>
                                    <option value="admin">Admin</option>
                                </select>
                                @error('role') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 dark:text-neutral-300 mb-2">
                                    Type
                                </label>
                                <select wire:model="type" 
                                        class="w-full px-4 py-2.5 border border-gray-300 dark:border-neutral-700 rounded-xl bg-white dark:bg-neutral-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                                    <option value="anonim">Anonim</option>
                                    <option value="guru">Guru</option>
                                </select>
                                @error('type') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="flex items-center gap-2 p-4 bg-gray-50 dark:bg-neutral-800 rounded-xl">
                            <input type="checkbox" 
                                   wire:model="is_approved" 
                                   id="is_approved"
                                   class="w-4 h-4 text-blue-600 bg-white dark:bg-neutral-700 border-gray-300 dark:border-neutral-600 rounded focus:ring-2 focus:ring-blue-500">
                            <label for="is_approved" class="text-sm font-medium text-gray-700 dark:text-neutral-300">
                                Setujui user ini
                            </label>
                        </div>
                    </div>

                    {{-- Modal Footer --}}
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-neutral-800 flex gap-3 justify-end">
                        <button type="button" 
                                wire:click="closeModal"
                                class="px-6 py-2.5 rounded-xl font-semibold bg-gray-100 dark:bg-neutral-800 text-gray-700 dark:text-neutral-300 hover:bg-gray-200 dark:hover:bg-neutral-700 transition">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-6 py-2.5 rounded-xl font-semibold bg-blue-600 text-white hover:bg-blue-700 transition shadow-lg">
                            {{ $editMode ? 'Update' : 'Simpan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('livewire:navigated', () => {
        lucide.createIcons();
    });
    
    Livewire.hook('morph.updated', () => {
        lucide.createIcons();
    });
    
    // Initial icons
    lucide.createIcons();
</script>
