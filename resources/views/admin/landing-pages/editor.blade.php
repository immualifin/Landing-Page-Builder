<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Editor: {{ $landingPage->name }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- SortableJS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>

    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
        }

        .editor-layout {
            display: grid;
            grid-template-columns: 420px 1fr;
            height: calc(100vh - 64px);
        }

        .editor-sidebar {
            overflow-y: auto;
            border-right: 1px solid #e5e7eb;
            background: #f9fafb;
        }

        .preview-frame {
            width: 100%;
            height: 100%;
            border: 0;
            background: #fff;
        }

        .block-item {
            cursor: grab;
            transition: all 0.15s ease;
        }

        .block-item:hover {
            background: #e0e7ff !important;
        }

        .block-item.active {
            background: #c7d2fe !important;
            border-left: 3px solid #4f46e5;
        }

        .block-item.sortable-ghost {
            opacity: 0.4;
            background: #dbeafe !important;
        }

        .block-type-btn {
            transition: all 0.15s ease;
        }

        .block-type-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .editor-panel {
            animation: slideIn 0.2s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-8px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .toast {
            animation: toastIn 0.3s ease, toastOut 0.3s ease 2.7s forwards;
        }

        @keyframes toastIn {
            from {
                transform: translateY(20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes toastOut {
            to {
                transform: translateY(20px);
                opacity: 0;
            }
        }

        .tab-active {
            border-bottom: 2px solid #4f46e5;
            color: #4f46e5;
            font-weight: 600;
        }
    </style>
</head>

<body class="h-full bg-gray-100" x-data="pageEditor()" x-init="init()">

    {{-- Top Bar --}}
    <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-4 z-50 relative">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.landing-pages.index') }}"
                class="text-gray-500 hover:text-gray-700 flex items-center gap-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span class="text-sm">Kembali</span>
            </a>
            <div class="h-6 w-px bg-gray-300"></div>
            <h1 class="font-semibold text-gray-800" x-text="pageSettings.name"></h1>
            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded" x-text="'/p/' + pageSettings.slug"></span>
        </div>
        <div class="flex items-center gap-3">
            <a :href="'{{ url('/p') }}/' + pageSettings.slug" target="_blank"
                class="text-sm text-indigo-600 hover:text-indigo-800 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
                Preview
            </a>
            <a href="{{ route('admin.landing-pages.export-html', $landingPage) }}"
                class="text-sm text-gray-600 hover:text-gray-800 flex items-center gap-1" title="Export HTML">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Export
            </a>
            <button @click="savePage()" :disabled="saving"
                class="px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 disabled:opacity-50 transition-colors flex items-center gap-2">
                <svg x-show="saving" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span x-text="saving ? 'Menyimpan...' : 'Simpan'"></span>
            </button>
        </div>
    </header>

    {{-- Editor Layout --}}
    <div class="editor-layout">

        {{-- Left Sidebar --}}
        <div class="editor-sidebar flex flex-col">

            {{-- Tabs --}}
            <div class="flex border-b border-gray-200 bg-white sticky top-0 z-10">
                <button @click="activeTab = 'blocks'" class="flex-1 py-3 text-sm text-center"
                    :class="activeTab === 'blocks' ? 'tab-active' : 'text-gray-500 hover:text-gray-700'">
                    Blok
                </button>
                <button @click="activeTab = 'settings'" class="flex-1 py-3 text-sm text-center"
                    :class="activeTab === 'settings' ? 'tab-active' : 'text-gray-500 hover:text-gray-700'">
                    Pengaturan
                </button>
            </div>

            {{-- Blocks Tab --}}
            <div x-show="activeTab === 'blocks'" class="flex-1 flex flex-col">

                {{-- Block List --}}
                <div class="p-3 space-y-1 flex-1" id="block-list">
                    <template x-for="(block, index) in sections" :key="block.id">
                        <div class="block-item flex items-center gap-2 px-3 py-2.5 bg-white rounded-lg border border-gray-200 text-sm"
                            :class="{ 'active': editingBlock === block.id }" @click="editBlock(block.id)">
                            <span class="text-gray-400 cursor-grab drag-handle">⠿</span>
                            <span class="w-6 h-6 rounded flex items-center justify-center text-xs"
                                :class="blockTypeColor(block.type)" x-text="blockTypeIcon(block.type)"></span>
                            <span class="flex-1 truncate font-medium text-gray-700" x-text="blockLabel(block)"></span>
                            <button @click.stop="removeBlock(index)"
                                class="text-gray-400 hover:text-red-500 text-xs p-1">✕</button>
                        </div>
                    </template>
                </div>

                {{-- Add Block --}}
                <div class="p-3 border-t border-gray-200 bg-white">
                    <p class="text-xs text-gray-500 mb-2 font-medium">TAMBAH BLOK</p>
                    <div class="grid grid-cols-3 gap-2">
                        <template x-for="bt in blockTypes" :key="bt.type">
                            <button @click="addBlock(bt.type)"
                                class="block-type-btn flex flex-col items-center gap-1 p-2.5 bg-gray-50 rounded-lg border border-gray-200 hover:border-indigo-300">
                                <span class="text-lg" x-text="bt.icon"></span>
                                <span class="text-[10px] text-gray-600" x-text="bt.label"></span>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Block Editor Panel --}}
                <div x-show="editingBlock"
                    class="border-t border-gray-200 bg-white p-4 editor-panel max-h-[50vh] overflow-y-auto">
                    <template x-if="editingBlock && currentBlock">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h4 class="font-semibold text-gray-800 text-sm"
                                    x-text="'Edit: ' + blockTypeName(currentBlock.type)"></h4>
                                <button @click="editingBlock = null"
                                    class="text-gray-400 hover:text-gray-600">✕</button>
                            </div>

                            {{-- Hero Editor --}}
                            <div x-show="currentBlock.type === 'hero'" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Headline</label>
                                    <input type="text" x-model="currentBlock.content.headline"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Sub-headline</label>
                                    <input type="text" x-model="currentBlock.content.subheadline"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Teks CTA</label>
                                    <input type="text" x-model="currentBlock.content.cta_text"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Warna Background</label>
                                    <div class="flex items-center gap-2">
                                        <input type="color" x-model="currentBlock.content.bg_color"
                                            class="w-10 h-8 rounded cursor-pointer">
                                        <input type="text" x-model="currentBlock.content.bg_color"
                                            class="flex-1 text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Gambar Hero</label>
                                    <template x-if="currentBlock.content.image">
                                        <img :src="storageUrl(currentBlock.content.image)"
                                            class="w-full h-24 object-cover rounded-lg mb-2">
                                    </template>
                                    <input type="file" accept="image/*" @change="uploadBlockImage($event, 'image')"
                                        class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700">
                                </div>
                            </div>

                            {{-- Text + Image Editor --}}
                            <div x-show="currentBlock.type === 'text_image'" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Judul</label>
                                    <input type="text" x-model="currentBlock.content.title"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Teks</label>
                                    <textarea x-model="currentBlock.content.text" rows="4"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Posisi Gambar</label>
                                    <select x-model="currentBlock.content.image_position"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="left">Kiri</option>
                                        <option value="right">Kanan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Gambar</label>
                                    <template x-if="currentBlock.content.image">
                                        <img :src="storageUrl(currentBlock.content.image)"
                                            class="w-full h-24 object-cover rounded-lg mb-2">
                                    </template>
                                    <input type="file" accept="image/*" @change="uploadBlockImage($event, 'image')"
                                        class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700">
                                </div>
                            </div>

                            {{-- Benefits Editor --}}
                            <div x-show="currentBlock.type === 'benefits'" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Judul Section</label>
                                    <input type="text" x-model="currentBlock.content.title"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Keunggulan</label>
                                    <template x-for="(item, i) in currentBlock.content.items" :key="i">
                                        <div class="flex gap-1 mb-1">
                                            <input type="text" x-model="currentBlock.content.items[i]"
                                                class="flex-1 text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                                placeholder="Keunggulan...">
                                            <button @click="currentBlock.content.items.splice(i, 1)"
                                                class="text-red-400 hover:text-red-600 px-2">✕</button>
                                        </div>
                                    </template>
                                    <button @click="currentBlock.content.items.push('')"
                                        class="text-xs text-indigo-600 hover:text-indigo-800 font-medium mt-1">
                                        + Tambah
                                    </button>
                                </div>
                            </div>

                            {{-- Testimonials Editor --}}
                            <div x-show="currentBlock.type === 'testimonials'" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Judul Section</label>
                                    <input type="text" x-model="currentBlock.content.title"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Testimonial</label>
                                    <template x-for="(testi, i) in currentBlock.content.items" :key="i">
                                        <div class="bg-gray-50 p-2 rounded-lg mb-2 space-y-1">
                                            <div class="flex justify-between">
                                                <span class="text-xs text-gray-400">#<span x-text="i+1"></span></span>
                                                <button @click="currentBlock.content.items.splice(i, 1)"
                                                    class="text-red-400 hover:text-red-600 text-xs">Hapus</button>
                                            </div>
                                            <input type="text" x-model="currentBlock.content.items[i].name"
                                                class="w-full text-sm rounded border-gray-300" placeholder="Nama">
                                            <textarea x-model="currentBlock.content.items[i].message" rows="2"
                                                class="w-full text-sm rounded border-gray-300"
                                                placeholder="Pesan"></textarea>
                                        </div>
                                    </template>
                                    <button @click="currentBlock.content.items.push({name:'', message:''})"
                                        class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">
                                        + Tambah Testimonial
                                    </button>
                                </div>
                            </div>

                            {{-- Pricing Editor --}}
                            <div x-show="currentBlock.type === 'pricing'" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Label</label>
                                    <input type="text" x-model="currentBlock.content.label"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="Harga Spesial">
                                </div>
                                <p class="text-xs text-gray-500">Harga diambil dari Pengaturan halaman.</p>
                            </div>

                            {{-- Form Editor --}}
                            <div x-show="currentBlock.type === 'form'" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Judul Form</label>
                                    <input type="text" x-model="currentBlock.content.title"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Subtitle</label>
                                    <input type="text" x-model="currentBlock.content.subtitle"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>

                            {{-- Text Block Editor --}}
                            <div x-show="currentBlock.type === 'text'" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Teks</label>
                                    <textarea x-model="currentBlock.content.text" rows="4"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="Tulis teks di sini..."></textarea>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Ukuran</label>
                                        <select x-model="currentBlock.content.font_size"
                                            class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="sm">Kecil</option>
                                            <option value="base">Normal</option>
                                            <option value="lg">Sedang</option>
                                            <option value="xl">Besar</option>
                                            <option value="2xl">Sangat Besar</option>
                                            <option value="3xl">Jumbo</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Ketebalan</label>
                                        <select x-model="currentBlock.content.font_weight"
                                            class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="normal">Normal</option>
                                            <option value="medium">Medium</option>
                                            <option value="semibold">Semi Bold</option>
                                            <option value="bold">Bold</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Alignment</label>
                                    <div class="flex gap-1">
                                        <button type="button" @click="currentBlock.content.alignment = 'left'"
                                            :class="currentBlock.content.alignment === 'left' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600'"
                                            class="flex-1 py-1.5 rounded-lg text-xs font-medium">Kiri</button>
                                        <button type="button" @click="currentBlock.content.alignment = 'center'"
                                            :class="currentBlock.content.alignment === 'center' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600'"
                                            class="flex-1 py-1.5 rounded-lg text-xs font-medium">Tengah</button>
                                        <button type="button" @click="currentBlock.content.alignment = 'right'"
                                            :class="currentBlock.content.alignment === 'right' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600'"
                                            class="flex-1 py-1.5 rounded-lg text-xs font-medium">Kanan</button>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Warna Teks</label>
                                        <div class="flex items-center gap-1">
                                            <input type="color" x-model="currentBlock.content.text_color"
                                                class="w-8 h-7 rounded cursor-pointer">
                                            <input type="text" x-model="currentBlock.content.text_color"
                                                class="flex-1 text-xs rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Warna BG</label>
                                        <div class="flex items-center gap-1">
                                            <input type="color" x-model="currentBlock.content.bg_color"
                                                class="w-8 h-7 rounded cursor-pointer">
                                            <input type="text" x-model="currentBlock.content.bg_color"
                                                class="flex-1 text-xs rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Image Block Editor --}}
                            <div x-show="currentBlock.type === 'image'" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Gambar</label>
                                    <template x-if="currentBlock.content.image">
                                        <img :src="storageUrl(currentBlock.content.image)"
                                            class="w-full h-32 object-cover rounded-lg mb-2">
                                    </template>
                                    <input type="file" accept="image/*" @change="uploadBlockImage($event, 'image')"
                                        class="w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700">
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Ukuran</label>
                                        <select x-model="currentBlock.content.size"
                                            class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="small">Kecil (300px)</option>
                                            <option value="medium">Sedang (500px)</option>
                                            <option value="large">Besar (700px)</option>
                                            <option value="full">Full Width</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Rounded</label>
                                        <select x-model="currentBlock.content.rounded"
                                            class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="none">Tanpa</option>
                                            <option value="sm">Kecil</option>
                                            <option value="md">Sedang</option>
                                            <option value="lg">Besar</option>
                                            <option value="xl">Sangat Besar</option>
                                            <option value="full">Bulat / Pill</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Tata Letak</label>
                                    <div class="flex gap-1">
                                        <button type="button" @click="currentBlock.content.alignment = 'left'"
                                            :class="currentBlock.content.alignment === 'left' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600'"
                                            class="flex-1 py-1.5 rounded-lg text-xs font-medium">Kiri</button>
                                        <button type="button" @click="currentBlock.content.alignment = 'center'"
                                            :class="currentBlock.content.alignment === 'center' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600'"
                                            class="flex-1 py-1.5 rounded-lg text-xs font-medium">Tengah</button>
                                        <button type="button" @click="currentBlock.content.alignment = 'right'"
                                            :class="currentBlock.content.alignment === 'right' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600'"
                                            class="flex-1 py-1.5 rounded-lg text-xs font-medium">Kanan</button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Alt Text</label>
                                    <input type="text" x-model="currentBlock.content.alt"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="Deskripsi gambar">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Caption
                                        (opsional)</label>
                                    <input type="text" x-model="currentBlock.content.caption"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="Keterangan gambar">
                                </div>
                            </div>

                            {{-- Custom HTML Editor --}}
                            <div x-show="currentBlock.type === 'custom_html'" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">HTML Content</label>
                                    <textarea x-model="currentBlock.content.html_content" rows="8"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 font-mono"
                                        placeholder="<div>Custom HTML...</div>"></textarea>
                                </div>
                            </div>

                            {{-- Button Editor --}}
                            <div x-show="currentBlock.type === 'button'" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Teks Button</label>
                                    <input type="text" x-model="currentBlock.content.text"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="Klik Di Sini">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Link / URL</label>
                                    <input type="text" x-model="currentBlock.content.url"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="#order-form atau https://...">
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Warna Button</label>
                                        <div class="flex items-center gap-1">
                                            <input type="color" x-model="currentBlock.content.btn_color"
                                                class="w-8 h-7 rounded cursor-pointer">
                                            <input type="text" x-model="currentBlock.content.btn_color"
                                                class="flex-1 text-xs rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Warna Teks</label>
                                        <div class="flex items-center gap-1">
                                            <input type="color" x-model="currentBlock.content.text_color"
                                                class="w-8 h-7 rounded cursor-pointer">
                                            <input type="text" x-model="currentBlock.content.text_color"
                                                class="flex-1 text-xs rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Posisi</label>
                                        <div class="flex gap-1">
                                            <button type="button" @click="currentBlock.content.alignment = 'left'"
                                                :class="currentBlock.content.alignment === 'left' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600'"
                                                class="flex-1 py-1 rounded text-xs font-medium">Kiri</button>
                                            <button type="button" @click="currentBlock.content.alignment = 'center'"
                                                :class="currentBlock.content.alignment === 'center' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600'"
                                                class="flex-1 py-1 rounded text-xs font-medium">Tengah</button>
                                            <button type="button" @click="currentBlock.content.alignment = 'right'"
                                                :class="currentBlock.content.alignment === 'right' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-600'"
                                                class="flex-1 py-1 rounded text-xs font-medium">Kanan</button>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 mb-1">Rounded</label>
                                        <select x-model="currentBlock.content.rounded"
                                            class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="none">Tanpa</option>
                                            <option value="md">Sedang</option>
                                            <option value="lg">Besar</option>
                                            <option value="xl">Sangat Besar</option>
                                            <option value="full">Pill</option>
                                        </select>
                                    </div>
                                </div>
                                {{-- Preview --}}
                                <div class="p-3 bg-gray-50 rounded-lg">
                                    <p class="text-xs text-gray-400 mb-2">Preview:</p>
                                    <div
                                        :class="{'text-left': currentBlock.content.alignment==='left', 'text-center': currentBlock.content.alignment==='center', 'text-right': currentBlock.content.alignment==='right'}">
                                        <span class="inline-block px-6 py-2 font-bold text-sm"
                                            :style="'background-color:'+currentBlock.content.btn_color+';color:'+currentBlock.content.text_color"
                                            :class="{'rounded-none': currentBlock.content.rounded==='none', 'rounded-md': currentBlock.content.rounded==='md', 'rounded-lg': currentBlock.content.rounded==='lg', 'rounded-xl': currentBlock.content.rounded==='xl', 'rounded-full': currentBlock.content.rounded==='full'}"
                                            x-text="currentBlock.content.text"></span>
                                    </div>
                                </div>
                                {{-- Meta Pixel --}}
                                <div class="pt-2 border-t border-gray-200">
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Meta Pixel Event (saat
                                        klik)</label>
                                    <select x-model="currentBlock.content.pixel_event"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Tanpa Pixel</option>
                                        <option value="Lead">Lead</option>
                                        <option value="AddToCart">AddToCart</option>
                                        <option value="InitiateCheckout">InitiateCheckout</option>
                                        <option value="Purchase">Purchase</option>
                                        <option value="ViewContent">ViewContent</option>
                                        <option value="Contact">Contact</option>
                                        <option value="CompleteRegistration">CompleteRegistration</option>
                                        <option value="custom">Custom Event...</option>
                                    </select>
                                </div>
                                <div x-show="currentBlock.content.pixel_event === 'custom'">
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Nama Custom
                                        Event</label>
                                    <input type="text" x-model="currentBlock.content.pixel_custom_event"
                                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="NamaEventAnda">
                                </div>
                            </div>


                            {{-- Universal Background Color (for blocks that don't have their own) --}}
                            <div x-show="currentBlock.type !== 'hero' && currentBlock.type !== 'text'"
                                class="pt-3 mt-3 border-t border-gray-200">
                                <label class="block text-xs font-medium text-gray-600 mb-1">Warna Background</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" x-model="currentBlock.content.bg_color"
                                        x-init="if(!currentBlock.content.bg_color) currentBlock.content.bg_color = '#ffffff'"
                                        class="w-10 h-8 rounded cursor-pointer">
                                    <input type="text" x-model="currentBlock.content.bg_color"
                                        class="flex-1 text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Settings Tab --}}
            <div x-show="activeTab === 'settings'" class="flex-1 p-4 space-y-4 overflow-y-auto">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Nama Landing Page</label>
                    <input type="text" x-model="pageSettings.name"
                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Slug URL</label>
                    <div class="flex items-center">
                        <span class="text-xs text-gray-500 mr-1">/p/</span>
                        <input type="text" x-model="pageSettings.slug"
                            class="flex-1 text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Harga (Rp)</label>
                        <input type="number" x-model.number="pageSettings.price" min="0" step="1000"
                            class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Harga Coret</label>
                        <input type="number" x-model.number="pageSettings.original_price" min="0" step="1000"
                            class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Teks CTA Default</label>
                    <input type="text" x-model="pageSettings.cta_text"
                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Link WhatsApp</label>
                    <input type="text" x-model="pageSettings.cta_whatsapp"
                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="https://wa.me/62xxx">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Meta Pixel ID</label>
                    <input type="text" x-model="pageSettings.meta_pixel_id"
                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Footer Text</label>
                    <input type="text" x-model="pageSettings.footer_text"
                        class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="flex items-center">
                    <input type="checkbox" x-model="pageSettings.is_active"
                        class="rounded border-gray-300 text-indigo-600">
                    <label class="ml-2 text-sm text-gray-700">Aktif</label>
                </div>
            </div>
        </div>

        {{-- Right: Preview --}}
        <div class="bg-gray-200 relative">
            <iframe id="preview-frame" class="preview-frame"
                src="{{ route('landing.show', $landingPage->slug) }}"></iframe>
            <button @click="refreshPreview()"
                class="absolute top-3 right-3 bg-white shadow-lg rounded-full p-2 text-gray-500 hover:text-gray-700 hover:shadow-xl transition-all"
                title="Refresh Preview">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                    </path>
                </svg>
            </button>
        </div>
    </div>

    {{-- Toast --}}
    <div x-show="toast" x-transition class="fixed bottom-6 right-6 z-50">
        <div class="toast px-4 py-3 rounded-lg shadow-lg text-sm font-medium"
            :class="toastType === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'"
            x-text="toastMessage"></div>
    </div>

    @php
    $editorData = [
    'sections' => $landingPage->sections ?? [],
    'settings' => [
    'name' => $landingPage->name,
    'slug' => $landingPage->slug,
    'meta_pixel_id' => $landingPage->meta_pixel_id ?? '',
    'price' => (int)($landingPage->price ?? 0),
    'original_price' => (int)($landingPage->original_price ?? 0),
    'cta_text' => $landingPage->cta_text ?? 'Pesan Sekarang',
    'cta_whatsapp' => $landingPage->cta_whatsapp ?? '',
    'footer_text' => $landingPage->footer_text ?? '',
    'is_active' => (bool)$landingPage->is_active,
    ],
    'routes' => [
    'upload' => route('admin.upload-image'),
    'saveSections' => route('admin.landing-pages.save-sections', $landingPage),
    'saveSettings' => route('admin.landing-pages.save-settings', $landingPage),
    ],
    ];
    @endphp

    <script>
        const EDITOR_DATA = @json($editorData);
    </script>
    <script src="/js/page-editor.js"></script>
</body>

</html>