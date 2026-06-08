<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-white">Kelola User</h1>
        <p class="text-sm text-gray-400 mt-1">Ubah role pengguna aplikasi.</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Search --}}
            <form method="GET" class="mb-6">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari user..." class="w-full max-w-md bg-gray-900 border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-gray-500 focus:ring-2 focus:ring-emerald-500">
            </form>

            <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl overflow-hidden backdrop-blur">
                <table class="w-full text-sm">
                    <thead><tr class="text-left text-gray-500 border-b border-gray-800 bg-gray-900/50">
                        <th class="px-6 py-3 font-medium">User</th><th class="px-6 py-3 font-medium">Email</th><th class="px-6 py-3 font-medium">Role</th><th class="px-6 py-3 font-medium">Aksi</th>
                    </tr></thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="border-b border-gray-800/50 hover:bg-gray-800/30">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-500 to-fuchsia-500 flex items-center justify-center text-white text-xs font-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                    <span class="font-medium text-white">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-400">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $user->isAdmin() ? 'bg-red-500/20 text-red-400' : ($user->isPetugas() ? 'bg-amber-500/20 text-amber-400' : 'bg-emerald-500/20 text-emerald-400') }}">{{ ucfirst($user->role) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <form method="POST" action="{{ route('admin.updateRole', $user) }}" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <select name="role" class="bg-gray-800 border border-gray-700 rounded-lg px-2 py-1 text-xs text-white focus:ring-1 focus:ring-emerald-500">
                                        <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                                        <option value="petugas" {{ $user->role === 'petugas' ? 'selected' : '' }}>Petugas</option>
                                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                    <button type="submit" class="px-3 py-1 bg-gray-700 hover:bg-gray-600 text-white text-xs rounded-lg transition">Update</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>
