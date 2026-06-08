<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Hero --}}
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-white">Laporan Kerusakan Fasilitas</h1>
                <p class="text-gray-400 mt-1">Pantau dan laporkan kerusakan fasilitas sekolah secara transparan.</p>
            </div>

            {{-- Filters --}}
            <form method="GET" action="{{ route('home') }}" class="flex flex-wrap gap-3 mb-6">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari laporan..." class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-gray-500 focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                </div>
                <select name="status" class="bg-gray-900 border border-gray-700 rounded-xl px-4 py-2.5 text-sm text-white focus:ring-2 focus:ring-emerald-500" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="process" {{ request('status') === 'process' ? 'selected' : '' }}>Diproses</option>
                    <option value="repair" {{ request('status') === 'repair' ? 'selected' : '' }}>Diperbaiki</option>
                    <option value="done" {{ request('status') === 'done' ? 'selected' : '' }}>Selesai</option>
                </select>
                <button type="submit" class="px-5 py-2.5 bg-gray-800 hover:bg-gray-700 text-white text-sm rounded-xl transition">Cari</button>
            </form>

            {{-- Reports Grid --}}
            @if($reports->count())
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($reports as $report)
                <a href="{{ auth()->check() ? route('reports.show', $report) : route('login') }}" class="group bg-gray-900/80 border border-gray-800/50 rounded-2xl overflow-hidden hover:border-emerald-500/30 transition-all duration-300 hover:shadow-lg hover:shadow-emerald-500/5">
                    @if($report->before_photo)
                    <div class="aspect-video overflow-hidden bg-gray-800">
                        <img src="{{ asset('storage/' . $report->before_photo) }}" alt="{{ $report->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    @endif
                    <div class="p-5">
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold
                                {{ $report->status === 'done' ? 'bg-emerald-500/20 text-emerald-400' : ($report->status === 'process' ? 'bg-blue-500/20 text-blue-400' : ($report->status === 'repair' ? 'bg-orange-500/20 text-orange-400' : 'bg-yellow-500/20 text-yellow-400')) }}">
                                {{ $report->statusLabel() }}
                            </span>
                            <span class="text-xs text-gray-500">{{ $report->created_at->diffForHumans() }}</span>
                        </div>
                        <h3 class="font-semibold text-white group-hover:text-emerald-400 transition">{{ $report->title }}</h3>
                        <p class="text-sm text-gray-400 mt-1 line-clamp-2">{{ $report->description }}</p>
                        <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-800/50">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-gradient-to-br from-violet-500 to-fuchsia-500 flex items-center justify-center text-white text-[10px] font-bold">{{ strtoupper(substr($report->user->name, 0, 1)) }}</div>
                                <span class="text-xs text-gray-400">{{ $report->user->name }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-xs text-gray-500">
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ $report->location->name }}
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                    {{ $report->allComments->count() }}
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            <div class="mt-8">{{ $reports->appends(request()->query())->links() }}</div>
            @else
            <div class="text-center py-16 bg-gray-900/50 border border-gray-800/50 rounded-2xl">
                <svg class="w-16 h-16 text-gray-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <p class="text-gray-400 text-lg font-medium">Belum ada laporan</p>
                <p class="text-gray-500 text-sm mt-1">Jadilah yang pertama melaporkan kerusakan fasilitas.</p>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
