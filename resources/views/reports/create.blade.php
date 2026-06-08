<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-white">Buat Laporan Baru</h1>
        <p class="text-sm text-gray-400 mt-1">Laporkan kerusakan fasilitas sekolah dengan detail.</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-5 gap-6">
                {{-- Form --}}
                <div class="lg:col-span-3">
                    <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data" class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-6 backdrop-blur space-y-6">
                        @csrf

                        {{-- Title --}}
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-300 mb-1.5">Judul Laporan <span class="text-red-400">*</span></label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" required placeholder="Contoh: Atap bocor di R. 10" class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-sm text-white placeholder-gray-500 focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                            @error('title')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Location Picker with Search --}}
                        <div x-data="locationPicker()" class="relative">
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Pilih Lokasi / Ruangan <span class="text-red-400">*</span></label>
                            <input type="hidden" name="location_id" :value="selectedId" required>

                            {{-- Search Input --}}
                            <div class="relative">
                                <svg class="absolute left-3 top-3 w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <input type="text" x-model="search" @focus="isOpen = true" @click.away="isOpen = false" :placeholder="selectedName || 'Cari nama ruangan...'" class="w-full bg-gray-800 border border-gray-700 rounded-xl pl-10 pr-4 py-3 text-sm text-white placeholder-gray-500 focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                                <div x-show="selectedName" @click="clearSelection()" class="absolute right-3 top-3 cursor-pointer text-gray-500 hover:text-red-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </div>
                            </div>

                            {{-- Selected Display --}}
                            <div x-show="selectedName && !isOpen" class="mt-2 px-3 py-2 bg-emerald-500/10 border border-emerald-500/30 rounded-lg text-sm text-emerald-400 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span x-text="selectedName"></span>
                                <span class="text-emerald-600 text-xs" x-text="'(' + selectedFloor + ')'"></span>
                            </div>

                            {{-- Dropdown List --}}
                            <div x-show="isOpen" x-transition class="absolute z-30 mt-1 w-full bg-gray-800 border border-gray-700 rounded-xl shadow-2xl max-h-72 overflow-y-auto">
                                {{-- Lantai 1 --}}
                                <template x-if="filteredLantai1.length > 0">
                                    <div>
                                        <div class="px-3 py-2 text-xs font-semibold text-blue-400 uppercase tracking-wider sticky top-0 bg-gray-800/95 backdrop-blur border-b border-gray-700">🔵 Lantai 1</div>
                                        <template x-for="loc in filteredLantai1" :key="loc.id">
                                            <button type="button" @click="selectLocation(loc)" class="w-full text-left px-4 py-2.5 text-sm hover:bg-gray-700 transition flex items-center justify-between" :class="selectedId == loc.id ? 'bg-emerald-500/10 text-emerald-400' : 'text-gray-300'">
                                                <span x-text="loc.name"></span>
                                                <span class="text-xs text-gray-500" x-text="loc.building"></span>
                                            </button>
                                        </template>
                                    </div>
                                </template>
                                {{-- Lantai 2 --}}
                                <template x-if="filteredLantai2.length > 0">
                                    <div>
                                        <div class="px-3 py-2 text-xs font-semibold text-emerald-400 uppercase tracking-wider sticky top-0 bg-gray-800/95 backdrop-blur border-b border-gray-700">🟢 Lantai 2</div>
                                        <template x-for="loc in filteredLantai2" :key="loc.id">
                                            <button type="button" @click="selectLocation(loc)" class="w-full text-left px-4 py-2.5 text-sm hover:bg-gray-700 transition flex items-center justify-between" :class="selectedId == loc.id ? 'bg-emerald-500/10 text-emerald-400' : 'text-gray-300'">
                                                <span x-text="loc.name"></span>
                                                <span class="text-xs text-gray-500" x-text="loc.building"></span>
                                            </button>
                                        </template>
                                    </div>
                                </template>
                                <template x-if="filteredLantai1.length === 0 && filteredLantai2.length === 0">
                                    <div class="px-4 py-6 text-center text-sm text-gray-500">Ruangan tidak ditemukan</div>
                                </template>
                            </div>
                            @error('location_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Description --}}
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-300 mb-1.5">Deskripsi Kerusakan <span class="text-red-400">*</span></label>
                            <textarea name="description" id="description" rows="4" required placeholder="Jelaskan kerusakan secara detail..." class="w-full bg-gray-800 border border-gray-700 rounded-xl px-4 py-3 text-sm text-white placeholder-gray-500 focus:ring-2 focus:ring-emerald-500 focus:border-transparent resize-none">{{ old('description') }}</textarea>
                            @error('description')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Photo Upload --}}
                        <div x-data="photoUpload()">
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Foto Kerusakan <span class="text-red-400">*</span></label>
                            <div @click="$refs.fileInput.click()" @dragover.prevent="isDragging = true" @dragleave="isDragging = false" @drop.prevent="handleDrop($event)" class="border-2 border-dashed rounded-xl p-6 text-center cursor-pointer transition-all duration-200" :class="isDragging ? 'border-emerald-500 bg-emerald-500/5' : 'border-gray-700 hover:border-gray-600'">
                                <input type="file" name="before_photo" accept="image/*" x-ref="fileInput" @change="previewFile($event)" class="hidden" required>
                                <template x-if="!preview">
                                    <div>
                                        <svg class="w-10 h-10 text-gray-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <p class="text-sm text-gray-400">Klik atau drag & drop foto ke sini</p>
                                        <p class="text-xs text-gray-600 mt-1">JPG, PNG, WebP (maks. 5MB)</p>
                                    </div>
                                </template>
                                <template x-if="preview">
                                    <div>
                                        <img :src="preview" class="max-h-48 mx-auto rounded-lg">
                                        <p class="text-xs text-gray-500 mt-2">Klik untuk ganti foto</p>
                                    </div>
                                </template>
                            </div>
                            @error('before_photo')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit" class="w-full py-3 bg-gradient-to-r from-emerald-500 to-cyan-500 hover:from-emerald-400 hover:to-cyan-400 text-gray-900 font-bold rounded-xl transition shadow-lg shadow-emerald-500/20 text-sm">
                            Kirim Laporan
                        </button>
                    </form>
                </div>

                {{-- Map Reference --}}
                <div class="lg:col-span-2">
                    <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-5 backdrop-blur sticky top-24">
                        <h3 class="text-sm font-semibold text-white mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            Referensi Peta Sekolah
                        </h3>
                        <p class="text-xs text-gray-500 mb-3">Scroll untuk zoom · Geser untuk melihat area lain</p>

                        <div x-data="mapViewer()" class="relative">
                            {{-- Mini Controls --}}
                            <div class="absolute top-2 right-2 z-10 flex gap-1">
                                <button @click="zoomIn()" type="button" class="w-7 h-7 bg-gray-900/90 border border-gray-700 rounded-md flex items-center justify-center text-white hover:bg-gray-800 transition text-xs shadow-lg">+</button>
                                <button @click="zoomOut()" type="button" class="w-7 h-7 bg-gray-900/90 border border-gray-700 rounded-md flex items-center justify-center text-white hover:bg-gray-800 transition text-xs shadow-lg">−</button>
                                <button @click="resetView()" type="button" class="w-7 h-7 bg-gray-900/90 border border-gray-700 rounded-md flex items-center justify-center text-white hover:bg-gray-800 transition shadow-lg" title="Reset">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                </button>
                            </div>

                            {{-- Zoom Indicator --}}
                            <div x-show="scale !== 1" x-transition class="absolute bottom-2 left-2 z-10 px-2 py-0.5 bg-gray-900/90 border border-gray-700 rounded text-[10px] text-gray-400 backdrop-blur shadow">
                                <span x-text="Math.round(scale * 100) + '%'"></span>
                            </div>

                            {{-- Map Container --}}
                            <div class="rounded-xl overflow-hidden border border-gray-700 bg-white select-none"
                                 style="cursor: grab; height: 320px;"
                                 :style="isDragging && 'cursor: grabbing'"
                                 @mousedown.prevent="startDrag($event)"
                                 @mousemove="onDrag($event)"
                                 @mouseup="stopDrag()"
                                 @mouseleave="stopDrag()"
                                 @wheel.prevent="onWheel($event)"
                                 @touchstart.prevent="startTouch($event)"
                                 @touchmove.prevent="onTouch($event)"
                                 @touchend="stopDrag()">
                                <img src="{{ asset('images/school-map.png') }}"
                                     alt="Peta Sekolah"
                                     class="w-full h-auto pointer-events-none transition-transform duration-100"
                                     :style="`transform: translate(${posX}px, ${posY}px) scale(${scale}); transform-origin: 0 0;`"
                                     draggable="false">
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function locationPicker() {
        return {
            search: '',
            selectedId: '{{ old("location_id", "") }}',
            selectedName: '',
            selectedFloor: '',
            isOpen: false,
            locations: @json($locations),

            get filteredLantai1() {
                return this.locations.filter(l => l.floor === 'lantai_1' && l.name.toLowerCase().includes(this.search.toLowerCase()));
            },
            get filteredLantai2() {
                return this.locations.filter(l => l.floor === 'lantai_2' && l.name.toLowerCase().includes(this.search.toLowerCase()));
            },
            selectLocation(loc) {
                this.selectedId = loc.id;
                this.selectedName = loc.name;
                this.selectedFloor = loc.floor === 'lantai_1' ? 'Lantai 1' : 'Lantai 2';
                this.search = '';
                this.isOpen = false;
            },
            clearSelection() {
                this.selectedId = '';
                this.selectedName = '';
                this.selectedFloor = '';
                this.search = '';
            },
            init() {
                if (this.selectedId) {
                    let loc = this.locations.find(l => l.id == this.selectedId);
                    if (loc) { this.selectedName = loc.name; this.selectedFloor = loc.floor === 'lantai_1' ? 'Lantai 1' : 'Lantai 2'; }
                }
            }
        }
    }

    function photoUpload() {
        return {
            preview: null,
            isDragging: false,
            previewFile(e) {
                const file = e.target.files[0];
                if (file) this.preview = URL.createObjectURL(file);
            },
            handleDrop(e) {
                this.isDragging = false;
                const file = e.dataTransfer.files[0];
                if (file) {
                    this.$refs.fileInput.files = e.dataTransfer.files;
                    this.preview = URL.createObjectURL(file);
                }
            }
        }
    }
    function mapViewer() {
        return {
            scale: 1,
            posX: 0,
            posY: 0,
            isDragging: false,
            startX: 0,
            startY: 0,
            minScale: 0.5,
            maxScale: 5,
            lastTouchDist: 0,

            zoomIn() { this.scale = Math.min(this.maxScale, this.scale * 1.3); },
            zoomOut() {
                this.scale = Math.max(this.minScale, this.scale / 1.3);
                if (this.scale <= 1) { this.posX = 0; this.posY = 0; }
            },
            resetView() { this.scale = 1; this.posX = 0; this.posY = 0; },

            onWheel(e) {
                const delta = e.deltaY > 0 ? 0.9 : 1.1;
                const newScale = Math.min(this.maxScale, Math.max(this.minScale, this.scale * delta));
                const rect = e.currentTarget.getBoundingClientRect();
                const mouseX = e.clientX - rect.left;
                const mouseY = e.clientY - rect.top;
                const ratio = 1 - newScale / this.scale;
                this.posX += (mouseX - this.posX) * ratio;
                this.posY += (mouseY - this.posY) * ratio;
                this.scale = newScale;
            },

            startDrag(e) {
                this.isDragging = true;
                this.startX = e.clientX - this.posX;
                this.startY = e.clientY - this.posY;
            },
            onDrag(e) {
                if (!this.isDragging) return;
                this.posX = e.clientX - this.startX;
                this.posY = e.clientY - this.startY;
            },
            stopDrag() { this.isDragging = false; },

            startTouch(e) {
                if (e.touches.length === 1) {
                    this.isDragging = true;
                    this.startX = e.touches[0].clientX - this.posX;
                    this.startY = e.touches[0].clientY - this.posY;
                } else if (e.touches.length === 2) {
                    this.lastTouchDist = Math.hypot(e.touches[0].clientX - e.touches[1].clientX, e.touches[0].clientY - e.touches[1].clientY);
                }
            },
            onTouch(e) {
                if (e.touches.length === 1 && this.isDragging) {
                    this.posX = e.touches[0].clientX - this.startX;
                    this.posY = e.touches[0].clientY - this.startY;
                } else if (e.touches.length === 2) {
                    const dist = Math.hypot(e.touches[0].clientX - e.touches[1].clientX, e.touches[0].clientY - e.touches[1].clientY);
                    this.scale = Math.min(this.maxScale, Math.max(this.minScale, this.scale * (dist / this.lastTouchDist)));
                    this.lastTouchDist = dist;
                }
            }
        }
    }
    </script>
</x-app-layout>
