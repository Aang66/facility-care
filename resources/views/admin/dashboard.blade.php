<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-white">Admin Dashboard</h1>
        <p class="text-sm text-gray-400 mt-1">Ringkasan dan statistik aplikasi.</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Stats --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
                <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-4 text-center"><p class="text-3xl font-bold text-white">{{ $stats['total_reports'] }}</p><p class="text-xs text-gray-500 mt-1">Total Laporan</p></div>
                <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-4 text-center"><p class="text-3xl font-bold text-yellow-400">{{ $stats['pending'] }}</p><p class="text-xs text-gray-500 mt-1">Menunggu</p></div>
                <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-4 text-center"><p class="text-3xl font-bold text-blue-400">{{ $stats['process'] }}</p><p class="text-xs text-gray-500 mt-1">Diproses</p></div>
                <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-4 text-center"><p class="text-3xl font-bold text-orange-400">{{ $stats['repair'] }}</p><p class="text-xs text-gray-500 mt-1">Diperbaiki</p></div>
                <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-4 text-center"><p class="text-3xl font-bold text-emerald-400">{{ $stats['done'] }}</p><p class="text-xs text-gray-500 mt-1">Selesai</p></div>
                <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-4 text-center"><p class="text-3xl font-bold text-violet-400">{{ $stats['total_users'] }}</p><p class="text-xs text-gray-500 mt-1">Total User</p></div>
            </div>

            {{-- Quick Links --}}
            <div class="flex gap-3 mb-8">
                <a href="{{ route('admin.users') }}" class="px-5 py-2.5 bg-gray-800 hover:bg-gray-700 text-white text-sm rounded-xl transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Kelola User
                </a>
                <a href="{{ route('home') }}" class="px-5 py-2.5 bg-gray-800 hover:bg-gray-700 text-white text-sm rounded-xl transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Lihat Laporan
                </a>
            </div>

            {{-- Recent Reports --}}
            <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-6 backdrop-blur">
                <h2 class="text-lg font-semibold text-white mb-4">Laporan Terbaru</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead><tr class="text-left text-gray-500 border-b border-gray-800">
                            <th class="pb-3 font-medium">Laporan</th><th class="pb-3 font-medium">Lokasi</th><th class="pb-3 font-medium">Pelapor</th><th class="pb-3 font-medium">Status</th><th class="pb-3 font-medium">Tanggal</th>
                        </tr></thead>
                        <tbody>
                            @foreach($recentReports as $r)
                            <tr class="border-b border-gray-800/50 hover:bg-gray-800/30">
                                <td class="py-3"><a href="{{ route('reports.show', $r) }}" class="text-white hover:text-emerald-400 transition font-medium">{{ $r->title }}</a></td>
                                <td class="py-3 text-gray-400">{{ $r->location->name }}</td>
                                <td class="py-3 text-gray-400">{{ $r->user->name }}</td>
                                <td class="py-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $r->status === 'done' ? 'bg-emerald-500/20 text-emerald-400' : ($r->status === 'process' ? 'bg-blue-500/20 text-blue-400' : ($r->status === 'repair' ? 'bg-orange-500/20 text-orange-400' : 'bg-yellow-500/20 text-yellow-400')) }}">{{ $r->statusLabel() }}</span></td>
                                <td class="py-3 text-gray-500">{{ $r->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
