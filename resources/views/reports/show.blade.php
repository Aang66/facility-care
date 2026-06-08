<x-app-layout>
    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Top Actions --}}
            <div class="flex justify-between items-center mb-6">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-sm text-gray-400 hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Kembali
                </a>

                @if(auth()->check() && (auth()->id() === $report->user_id || auth()->user()->isAdmin()))
                <form method="POST" action="{{ route('reports.destroy', $report) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan ini? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1 text-sm text-red-500 hover:text-red-400 transition bg-red-500/10 hover:bg-red-500/20 px-3 py-1.5 rounded-lg border border-red-500/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Hapus Laporan
                    </button>
                </form>
                @endif
            </div>

            {{-- Report Detail Card --}}
            <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl overflow-hidden backdrop-blur">
                @if($report->before_photo)
                <div class="aspect-video sm:aspect-[21/9] overflow-hidden bg-gray-800">
                    <img src="{{ asset('storage/' . $report->before_photo) }}" alt="{{ $report->title }}" class="w-full h-full object-cover">
                </div>
                @endif

                <div class="p-6">
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $report->status === 'done' ? 'bg-emerald-500/20 text-emerald-400' : ($report->status === 'process' ? 'bg-blue-500/20 text-blue-400' : ($report->status === 'repair' ? 'bg-orange-500/20 text-orange-400' : 'bg-yellow-500/20 text-yellow-400')) }}">
                            {{ $report->statusLabel() }}
                        </span>
                        <span class="text-xs text-gray-500 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $report->location->name }} · {{ $report->location->floor === 'lantai_1' ? 'Lantai 1' : 'Lantai 2' }}
                        </span>
                    </div>
                    <h1 class="text-2xl font-bold text-white">{{ $report->title }}</h1>
                    <div class="flex items-center gap-2 mt-3 text-sm text-gray-400">
                        <div class="w-6 h-6 rounded-full bg-gradient-to-br from-violet-500 to-fuchsia-500 flex items-center justify-center text-white text-[10px] font-bold">{{ strtoupper(substr($report->user->name, 0, 1)) }}</div>
                        {{ $report->user->name }} · {{ $report->created_at->format('d M Y, H:i') }}
                    </div>
                    <div class="mt-4 text-gray-300 leading-relaxed text-sm whitespace-pre-line">{{ $report->description }}</div>

                    {{-- After Photo & Repair Note --}}
                    @if($report->after_photo || $report->repair_note)
                    <div class="mt-6 p-4 bg-emerald-500/5 border border-emerald-500/20 rounded-xl">
                        <h3 class="text-sm font-semibold text-emerald-400 mb-2">Catatan Perbaikan</h3>
                        @if($report->repair_note)
                        <p class="text-sm text-gray-300">{{ $report->repair_note }}</p>
                        @endif
                        @if($report->after_photo)
                        <img src="{{ asset('storage/' . $report->after_photo) }}" alt="Foto sesudah" class="mt-3 rounded-lg max-h-64 object-cover">
                        @endif
                    </div>
                    @endif
                </div>

                {{-- Status Update (Petugas/Admin Only) --}}
                @auth
                @if(Auth::user()->isAdmin() || Auth::user()->isPetugas())
                <div class="border-t border-gray-800/50 p-6">
                    <h3 class="text-sm font-semibold text-white mb-3">Update Status</h3>
                    <form method="POST" action="{{ route('reports.updateStatus', $report) }}" enctype="multipart/form-data" class="space-y-3">
                        @csrf @method('PATCH')
                        <div class="flex flex-wrap gap-3">
                            <select name="status" class="bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-white focus:ring-2 focus:ring-emerald-500">
                                <option value="pending" {{ $report->status === 'pending' ? 'selected' : '' }}>Menunggu</option>
                                <option value="process" {{ $report->status === 'process' ? 'selected' : '' }}>Diproses</option>
                                <option value="repair" {{ $report->status === 'repair' ? 'selected' : '' }}>Diperbaiki</option>
                                <option value="done" {{ $report->status === 'done' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            <input type="text" name="repair_note" placeholder="Catatan perbaikan..." value="{{ $report->repair_note }}" class="flex-1 min-w-[200px] bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-white placeholder-gray-500 focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <label class="text-xs text-gray-400 flex items-center gap-2 cursor-pointer bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 hover:bg-gray-750">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Upload Foto Sesudah
                                <input type="file" name="after_photo" accept="image/*" class="hidden">
                            </label>
                            <button type="submit" class="px-5 py-2 bg-emerald-500 hover:bg-emerald-400 text-gray-900 text-sm font-semibold rounded-lg transition">Update</button>
                        </div>
                    </form>
                </div>
                @endif
                @endauth
            </div>

            {{-- Comments Section --}}
            <div class="mt-8">
                <h2 class="text-lg font-semibold text-white mb-4">Komentar ({{ $report->comments->count() + $report->comments->sum(fn($c) => $c->replies->count()) }})</h2>

                {{-- Comment Form --}}
                @auth
                <form method="POST" action="{{ route('comments.store', $report) }}" enctype="multipart/form-data" class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-4 mb-6 backdrop-blur">
                    @csrf
                    <textarea name="comment" rows="3" required placeholder="Tulis komentar..." class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-sm text-white placeholder-gray-500 focus:ring-2 focus:ring-emerald-500 resize-none">{{ old('comment') }}</textarea>
                    <div class="flex items-center justify-between mt-3">
                        <label class="text-xs text-gray-500 flex items-center gap-1 cursor-pointer hover:text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            Lampirkan foto (opsional)
                            <input type="file" name="photo" accept="image/*" class="hidden">
                        </label>
                        <button type="submit" class="px-5 py-2 bg-emerald-500 hover:bg-emerald-400 text-gray-900 text-sm font-semibold rounded-lg transition">Kirim</button>
                    </div>
                </form>
                @endauth

                {{-- Comments List --}}
                <div class="space-y-4">
                    @foreach($report->comments as $comment)
                    <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-4 backdrop-blur">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-500 to-fuchsia-500 flex items-center justify-center text-white text-xs font-bold shrink-0">{{ strtoupper(substr($comment->user->name, 0, 1)) }}</div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium text-white">{{ $comment->user->name }}</span>
                                    @if($comment->user->role !== 'user')
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold {{ $comment->user->isAdmin() ? 'bg-red-500/20 text-red-400' : 'bg-amber-500/20 text-amber-400' }}">{{ ucfirst($comment->user->role) }}</span>
                                    @endif
                                    <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-sm text-gray-300 mt-1">{{ $comment->comment }}</p>
                                @if($comment->photo)
                                <img src="{{ asset('storage/' . $comment->photo) }}" class="mt-2 rounded-lg max-h-40 object-cover">
                                @endif
                                <div class="flex items-center gap-3 mt-2">
                                    <button onclick="document.getElementById('reply-{{ $comment->id }}').classList.toggle('hidden')" class="text-xs text-gray-500 hover:text-emerald-400 transition">Balas</button>
                                    @if(auth()->check() && (auth()->id() === $comment->user_id || auth()->user()->isAdmin()))
                                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Hapus komentar ini?')">@csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-gray-500 hover:text-red-400 transition">Hapus</button>
                                    </form>
                                    @endif
                                </div>

                                {{-- Reply Form --}}
                                @auth
                                <div id="reply-{{ $comment->id }}" class="hidden mt-3">
                                    <form method="POST" action="{{ route('comments.store', $report) }}" enctype="multipart/form-data" class="flex gap-2">
                                        @csrf
                                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                        <input type="text" name="comment" required placeholder="Tulis balasan..." class="flex-1 bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-sm text-white placeholder-gray-500 focus:ring-2 focus:ring-emerald-500">
                                        <button type="submit" class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white text-sm rounded-lg transition">Balas</button>
                                    </form>
                                </div>
                                @endauth

                                {{-- Replies --}}
                                @if($comment->replies->count())
                                <div class="mt-3 ml-4 border-l-2 border-gray-800 pl-4 space-y-3">
                                    @foreach($comment->replies as $reply)
                                    <div class="flex items-start gap-2">
                                        <div class="w-6 h-6 rounded-full bg-gradient-to-br from-cyan-500 to-blue-500 flex items-center justify-center text-white text-[10px] font-bold shrink-0">{{ strtoupper(substr($reply->user->name, 0, 1)) }}</div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <span class="text-sm font-medium text-white">{{ $reply->user->name }}</span>
                                                @if($reply->user->role !== 'user')
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold {{ $reply->user->isAdmin() ? 'bg-red-500/20 text-red-400' : 'bg-amber-500/20 text-amber-400' }}">{{ ucfirst($reply->user->role) }}</span>
                                                @endif
                                                <span class="text-xs text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                                            </div>
                                            <p class="text-sm text-gray-300 mt-0.5">{{ $reply->comment }}</p>
                                            @if($reply->photo)
                                            <img src="{{ asset('storage/' . $reply->photo) }}" class="mt-1 rounded-lg max-h-32 object-cover">
                                            @endif
                                            @if(auth()->check() && (auth()->id() === $reply->user_id || auth()->user()->isAdmin()))
                                            <form method="POST" action="{{ route('comments.destroy', $reply) }}" onsubmit="return confirm('Hapus?')" class="mt-1">@csrf @method('DELETE')
                                                <button type="submit" class="text-xs text-gray-500 hover:text-red-400">Hapus</button>
                                            </form>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
