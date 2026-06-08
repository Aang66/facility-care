<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-white">Peta Sekolah</h1>
        <p class="text-sm text-gray-400 mt-1">Denah lokasi ruangan dan fasilitas sekolah.</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gray-900/80 border border-gray-800/50 rounded-2xl p-6 backdrop-blur">


                {{-- Zoomable & Pannable Map --}}
                <div x-data="zoomPanMap()" class="relative">
                    {{-- Controls --}}
                    <div class="absolute top-3 right-3 z-10 flex flex-col gap-1.5">
                        <button @click="zoomIn()" type="button" class="w-9 h-9 bg-gray-900/90 border border-gray-700 rounded-lg flex items-center justify-center text-white hover:bg-gray-800 transition shadow-lg backdrop-blur" title="Zoom In">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        </button>
                        <button @click="zoomOut()" type="button" class="w-9 h-9 bg-gray-900/90 border border-gray-700 rounded-lg flex items-center justify-center text-white hover:bg-gray-800 transition shadow-lg backdrop-blur" title="Zoom Out">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                        </button>
                        <button @click="resetView()" type="button" class="w-9 h-9 bg-gray-900/90 border border-gray-700 rounded-lg flex items-center justify-center text-white hover:bg-gray-800 transition shadow-lg backdrop-blur" title="Reset">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                        </button>
                    </div>

                    {{-- Zoom Level Indicator --}}
                    <div class="absolute bottom-3 left-3 z-10 px-2.5 py-1 bg-gray-900/90 border border-gray-700 rounded-lg text-xs text-gray-400 backdrop-blur shadow-lg">
                        <span x-text="Math.round(scale * 100) + '%'"></span>
                    </div>

                    {{-- Map Container --}}
                    <div class="rounded-xl overflow-hidden border border-gray-700 bg-white select-none"
                         style="cursor: grab; height: 500px;"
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
                             alt="Peta Sekolah SMK TJP"
                             class="w-full h-auto pointer-events-none origin-top-left transition-transform duration-100"
                             :style="`transform: translate(${posX}px, ${posY}px) scale(${scale}); transform-origin: 0 0;`"
                             draggable="false">
                    </div>
                </div>

                <p class="text-xs text-gray-500 mt-3 text-center">Scroll untuk zoom · Klik dan geser untuk melihat area lain · Gunakan tombol +/- untuk kontrol zoom</p>
            </div>
        </div>
    </div>

    <script>
    function zoomPanMap() {
        return {
            scale: 1,
            posX: 0,
            posY: 0,
            isDragging: false,
            startX: 0,
            startY: 0,
            lastPosX: 0,
            lastPosY: 0,
            minScale: 0.5,
            maxScale: 5,

            // Touch state
            lastTouchDist: 0,

            zoomIn() {
                this.scale = Math.min(this.maxScale, this.scale * 1.3);
            },
            zoomOut() {
                this.scale = Math.max(this.minScale, this.scale / 1.3);
                this.constrainPan();
            },
            resetView() {
                this.scale = 1;
                this.posX = 0;
                this.posY = 0;
            },

            onWheel(e) {
                const delta = e.deltaY > 0 ? 0.9 : 1.1;
                const newScale = Math.min(this.maxScale, Math.max(this.minScale, this.scale * delta));

                // Zoom toward cursor position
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
            stopDrag() {
                this.isDragging = false;
            },

            // Touch support
            startTouch(e) {
                if (e.touches.length === 1) {
                    this.isDragging = true;
                    this.startX = e.touches[0].clientX - this.posX;
                    this.startY = e.touches[0].clientY - this.posY;
                } else if (e.touches.length === 2) {
                    this.lastTouchDist = this.getTouchDist(e);
                }
            },
            onTouch(e) {
                if (e.touches.length === 1 && this.isDragging) {
                    this.posX = e.touches[0].clientX - this.startX;
                    this.posY = e.touches[0].clientY - this.startY;
                } else if (e.touches.length === 2) {
                    const dist = this.getTouchDist(e);
                    const delta = dist / this.lastTouchDist;
                    this.scale = Math.min(this.maxScale, Math.max(this.minScale, this.scale * delta));
                    this.lastTouchDist = dist;
                }
            },
            getTouchDist(e) {
                const dx = e.touches[0].clientX - e.touches[1].clientX;
                const dy = e.touches[0].clientY - e.touches[1].clientY;
                return Math.sqrt(dx * dx + dy * dy);
            },

            constrainPan() {
                if (this.scale <= 1) {
                    this.posX = 0;
                    this.posY = 0;
                }
            }
        }
    }
    </script>
</x-app-layout>
