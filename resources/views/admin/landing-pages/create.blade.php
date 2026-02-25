<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.landing-pages.index') }}" class="text-gray-500 hover:text-gray-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Buat Landing Page Baru') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">

                @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                    <ul class="list-disc pl-5 text-sm">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <p class="text-gray-500 mb-6">Isi info dasar dulu, konten bisa diedit setelahnya di visual editor.</p>

                <form action="{{ route('admin.landing-pages.store') }}" method="POST">
                    @csrf

                    <div class="space-y-5">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Landing Page
                                *</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Contoh: Promo Lebaran 2025">
                        </div>

                        <div>
                            <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug URL *</label>
                            <div class="flex items-center">
                                <span class="text-sm text-gray-500 mr-1">/p/</span>
                                <input type="text" name="slug" id="slug" value="{{ old('slug') }}" required
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="promo-lebaran-2025">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)
                                    *</label>
                                <input type="number" name="price" id="price" value="{{ old('price', 0) }}" required
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    min="0" step="1000">
                            </div>
                            <div>
                                <label for="original_price" class="block text-sm font-medium text-gray-700 mb-1">Harga
                                    Coret (Rp)</label>
                                <input type="number" name="original_price" id="original_price"
                                    value="{{ old('original_price') }}"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    min="0" step="1000">
                            </div>
                        </div>

                        <div>
                            <label for="meta_pixel_id" class="block text-sm font-medium text-gray-700 mb-1">Meta Pixel
                                ID</label>
                            <input type="text" name="meta_pixel_id" id="meta_pixel_id"
                                value="{{ old('meta_pixel_id') }}"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Opsional">
                        </div>

                        <input type="hidden" name="is_active" value="1">
                    </div>

                    <div class="flex justify-end mt-8 pt-6 border-t border-gray-200">
                        <a href="{{ route('admin.landing-pages.index') }}"
                            class="mr-4 px-6 py-3 text-gray-600 hover:text-gray-800">Batal</a>
                        <button type="submit"
                            class="px-8 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition-colors">
                            Buat & Edit Konten →
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>