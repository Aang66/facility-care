<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-white">Notifikasi</h1>
            @if($notifications->where('is_read', false)->count())
            <form method="POST" action="{{ route('notifications.markAllRead') }}">@csrf
                <button type="submit" class="text-sm text-emerald-400 hover:text-emerald-300 transition">Tandai semua sudah dibaca</button>
            </form>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-2">
            @forelse($notifications as $notif)
            <div class="relative group block bg-gray-900/80 border rounded-xl p-4 transition hover:bg-gray-800/80 {{ $notif->is_read ? 'border-gray-800/50' : 'border-emerald-500/30 bg-emerald-500/5' }}">
                <a href="{{ route('notifications.markRead', $notif) }}" class="absolute inset-0 z-0 rounded-xl"></a>
                <div class="flex items-start gap-3 relative z-10">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 {{ $notif->type === 'new_report' ? 'bg-blue-500/20' : ($notif->type === 'status_update' ? 'bg-emerald-500/20' : 'bg-violet-500/20') }}">
                        @if($notif->type === 'new_report')
                        <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        @elseif($notif->type === 'status_update')
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        @else
                        <svg class="w-4 h-4 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        @endif
                    </div>
                    <div class="flex-1">
                        <p class="text-sm {{ $notif->is_read ? 'text-gray-400' : 'text-white' }}">{{ $notif->message }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                    </div>
                    @if(!$notif->is_read)
                    <div class="w-2 h-2 rounded-full bg-emerald-400 mt-2 shrink-0"></div>
                    @endif
                    
                    <form method="POST" action="{{ route('notifications.destroy', $notif) }}" class="ml-2" onsubmit="return confirm('Hapus notifikasi ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-gray-500 hover:text-red-400 p-1.5 rounded-lg transition opacity-0 group-hover:opacity-100 hover:bg-gray-800" title="Hapus Notifikasi">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="text-center py-16 bg-gray-900/50 border border-gray-800/50 rounded-2xl">
                <svg class="w-12 h-12 text-gray-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                <p class="text-gray-400">Belum ada notifikasi.</p>
            </div>
            @endforelse
            <div class="mt-4">{{ $notifications->links() }}</div>
        </div>
    </div>
</x-app-layout>
