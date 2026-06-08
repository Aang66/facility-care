<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Dashboard</h1>
                <p class="text-sm text-gray-400 mt-1">Selamat datang, {{ Auth::user()->name }}!</p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ Auth::user()->isAdmin() ? 'bg-red-500/20 text-red-400' : (Auth::user()->isPetugas() ? 'bg-amber-500/20 text-amber-400' : 'bg-emerald-500/20 text-emerald-400') }}">
                {{ ucfirst(Auth::user()->role) }}
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Stats Cards --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-5 backdrop-blur">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/20 flex items-center justify-center"><svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>
                        <div><p class="text-2xl font-bold text-white">{{ $stats['total_reports'] }}</p><p class="text-xs text-gray-500">Total Laporan</p></div>
                    </div>
                </div>
                <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-5 backdrop-blur">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-yellow-500/20 flex items-center justify-center"><svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                        <div><p class="text-2xl font-bold text-white">{{ $stats['pending'] }}</p><p class="text-xs text-gray-500">Menunggu</p></div>
                    </div>
                </div>
                <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-5 backdrop-blur">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-cyan-500/20 flex items-center justify-center"><svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg></div>
                        <div><p class="text-2xl font-bold text-white">{{ $stats['process'] }}</p><p class="text-xs text-gray-500">Diproses</p></div>
                    </div>
                </div>
                <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-5 backdrop-blur">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/20 flex items-center justify-center"><svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                        <div><p class="text-2xl font-bold text-white">{{ $stats['done'] }}</p><p class="text-xs text-gray-500">Selesai</p></div>
                    </div>
                </div>
            </div>

            <div class="grid lg:grid-cols-2 gap-6">
                {{-- My Reports --}}
                <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-6 backdrop-blur">
                    <h2 class="text-lg font-semibold text-white mb-4">Laporan Saya</h2>
                    @forelse($myReports as $report)
                    <a href="{{ route('reports.show', $report) }}" class="flex items-center justify-between py-3 border-b border-gray-800/50 last:border-0 hover:bg-gray-800/30 -mx-2 px-2 rounded-lg transition">
                        <div>
                            <p class="text-sm font-medium text-white">{{ $report->title }}</p>
                            <p class="text-xs text-gray-500">{{ $report->location->name }} · {{ $report->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            {{ $report->status === 'done' ? 'bg-emerald-500/20 text-emerald-400' : ($report->status === 'process' ? 'bg-blue-500/20 text-blue-400' : ($report->status === 'repair' ? 'bg-orange-500/20 text-orange-400' : 'bg-yellow-500/20 text-yellow-400')) }}">
                            {{ $report->statusLabel() }}
                        </span>
                    </a>
                    @empty
                    <p class="text-sm text-gray-500 text-center py-4">Belum ada laporan.</p>
                    @endforelse
                    <a href="{{ route('reports.create') }}" class="mt-4 inline-flex items-center gap-1 text-sm text-emerald-400 hover:text-emerald-300 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Buat Laporan Baru
                    </a>
                </div>

                {{-- Latest Activity --}}
                <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-6 backdrop-blur">
                    <h2 class="text-lg font-semibold text-white mb-4">Aktivitas Terbaru</h2>
                    @forelse($latestReports as $report)
                    <a href="{{ route('reports.show', $report) }}" class="flex items-start gap-3 py-3 border-b border-gray-800/50 last:border-0 hover:bg-gray-800/30 -mx-2 px-2 rounded-lg transition">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-500 to-fuchsia-500 flex items-center justify-center text-white text-xs font-bold shrink-0 mt-0.5">{{ strtoupper(substr($report->user->name, 0, 1)) }}</div>
                        <div>
                            <p class="text-sm text-white"><span class="font-medium">{{ $report->user->name }}</span> melaporkan kerusakan</p>
                            <p class="text-xs text-gray-500">{{ $report->title }} · {{ $report->created_at->diffForHumans() }}</p>
                        </div>
                    </a>
                    @empty
                    <p class="text-sm text-gray-500 text-center py-4">Belum ada aktivitas.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
