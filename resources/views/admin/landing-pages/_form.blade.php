@php
$lp = $landingPage ?? null;
@endphp

{{-- Validation Errors --}}
@if ($errors->any())
<div class="mb-6 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
    <ul class="list-disc pl-5 text-sm">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- Basic Info --}}
<div class="space-y-6">
    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">Informasi Dasar</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Internal *</label>
            <input type="text" name="name" id="name" value="{{ old('name', $lp?->name) }}" required
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                placeholder="Contoh: Promo Lebaran 2025">
        </div>
        <div>
            <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug URL *</label>
            <div class="flex items-center">
                <span class="text-sm text-gray-500 mr-1">/p/</span>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $lp?->slug) }}" required
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="promo-lebaran-2025">
            </div>
        </div>
    </div>

    <div>
        <label for="headline" class="block text-sm font-medium text-gray-700 mb-1">Headline *</label>
        <input type="text" name="headline" id="headline" value="{{ old('headline', $lp?->headline) }}" required
            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="Headline utama landing page">
    </div>

    <div>
        <label for="subheadline" class="block text-sm font-medium text-gray-700 mb-1">Sub-Headline</label>
        <input type="text" name="subheadline" id="subheadline" value="{{ old('subheadline', $lp?->subheadline) }}"
            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="Sub-judul atau tagline">
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Produk</label>
        <textarea name="description" id="description" rows="4"
            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="Deskripsi produk atau jasa yang ditawarkan">{{ old('description', $lp?->description) }}</textarea>
    </div>
</div>

{{-- Images --}}
<div class="space-y-6 mt-8">
    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">Gambar</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="hero_image" class="block text-sm font-medium text-gray-700 mb-1">Hero Image</label>
            @if($lp?->hero_image)
            <div class="mb-2">
                <img src="{{ Storage::url($lp->hero_image) }}" alt="Hero" class="w-32 h-20 object-cover rounded-lg">
            </div>
            @endif
            <input type="file" name="hero_image" id="hero_image" accept="image/*"
                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        </div>
        <div>
            <label for="product_image" class="block text-sm font-medium text-gray-700 mb-1">Product Image</label>
            @if($lp?->product_image)
            <div class="mb-2">
                <img src="{{ Storage::url($lp->product_image) }}" alt="Product"
                    class="w-32 h-20 object-cover rounded-lg">
            </div>
            @endif
            <input type="file" name="product_image" id="product_image" accept="image/*"
                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
        </div>
    </div>
</div>

{{-- Pricing --}}
<div class="space-y-6 mt-8">
    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">Harga & CTA</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp) *</label>
            <input type="number" name="price" id="price" value="{{ old('price', $lp?->price ?? 0) }}" required
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                min="0" step="1000">
        </div>
        <div>
            <label for="original_price" class="block text-sm font-medium text-gray-700 mb-1">Harga Coret (Rp)</label>
            <input type="number" name="original_price" id="original_price"
                value="{{ old('original_price', $lp?->original_price) }}"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                min="0" step="1000" placeholder="Harga sebelum diskon">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="cta_text" class="block text-sm font-medium text-gray-700 mb-1">Teks Tombol CTA</label>
            <input type="text" name="cta_text" id="cta_text"
                value="{{ old('cta_text', $lp?->cta_text ?? 'Pesan Sekarang') }}"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label for="cta_whatsapp" class="block text-sm font-medium text-gray-700 mb-1">Link WhatsApp
                (opsional)</label>
            <input type="text" name="cta_whatsapp" id="cta_whatsapp"
                value="{{ old('cta_whatsapp', $lp?->cta_whatsapp) }}"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                placeholder="https://wa.me/6281234567890">
        </div>
    </div>
</div>

{{-- Benefits --}}
<div class="space-y-4 mt-8" x-data="benefitsManager()">
    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">Keunggulan Produk</h3>

    <template x-for="(benefit, index) in benefits" :key="index">
        <div class="flex gap-2">
            <input type="text" :name="'benefits[' + index + ']'" x-model="benefits[index]"
                class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                placeholder="Contoh: Gratis ongkir seluruh Indonesia">
            <button type="button" @click="removeBenefit(index)"
                class="px-3 py-2 text-red-600 hover:bg-red-50 rounded-lg">✕</button>
        </div>
    </template>

    <button type="button" @click="addBenefit()" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
        + Tambah Keunggulan
    </button>
</div>

{{-- Testimonials --}}
<div class="space-y-4 mt-8" x-data="testimonialsManager()">
    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">Testimonial</h3>

    <template x-for="(testimonial, index) in testimonials" :key="index">
        <div class="bg-gray-50 p-4 rounded-lg space-y-3">
            <div class="flex justify-between">
                <span class="text-sm font-medium text-gray-500">Testimonial #<span x-text="index + 1"></span></span>
                <button type="button" @click="removeTestimonial(index)"
                    class="text-red-600 hover:text-red-800 text-sm">Hapus</button>
            </div>
            <input type="text" :name="'testimonials[' + index + '][name]'" x-model="testimonials[index].name"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                placeholder="Nama customer">
            <textarea :name="'testimonials[' + index + '][message]'" x-model="testimonials[index].message" rows="2"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                placeholder="Pesan testimonial"></textarea>
        </div>
    </template>

    <button type="button" @click="addTestimonial()" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
        + Tambah Testimonial
    </button>
</div>

{{-- Meta Pixel --}}
<div class="space-y-6 mt-8">
    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">Meta Ads Pixel</h3>

    <div>
        <label for="meta_pixel_id" class="block text-sm font-medium text-gray-700 mb-1">Pixel ID</label>
        <input type="text" name="meta_pixel_id" id="meta_pixel_id"
            value="{{ old('meta_pixel_id', $lp?->meta_pixel_id) }}"
            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="Contoh: 1234567890123456">
        <p class="text-xs text-gray-500 mt-1">Masukkan Pixel ID dari Meta Ads Manager. Akan otomatis di-inject di
            halaman landing page.</p>
    </div>
</div>

{{-- Settings --}}
<div class="space-y-6 mt-8">
    <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">Pengaturan</h3>

    <div>
        <label for="footer_text" class="block text-sm font-medium text-gray-700 mb-1">Footer Text</label>
        <input type="text" name="footer_text" id="footer_text" value="{{ old('footer_text', $lp?->footer_text) }}"
            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            placeholder="© 2025 Nama Bisnis Anda">
    </div>

    <div class="flex items-center">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $lp?->is_active ?? true) ?
        'checked' : '' }}
        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
        <label for="is_active" class="ml-2 text-sm text-gray-700">Landing page aktif (bisa diakses publik)</label>
    </div>
</div>

@php
$initBenefits = old('benefits', ($lp ? $lp->benefits : null) ?? ['']);
$initTestimonials = old('testimonials', ($lp ? $lp->testimonials : null) ?? []);
@endphp

<script>
    function benefitsManager() {
        return {
            benefits: @json($initBenefits),
            addBenefit() { this.benefits.push(''); },
            removeBenefit(index) { this.benefits.splice(index, 1); }
        }
    }

    function testimonialsManager() {
        return {
            testimonials: @json($initTestimonials),
            addTestimonial() { this.testimonials.push({ name: '', message: '' }); },
            removeTestimonial(index) { this.testimonials.splice(index, 1); }
        }
    }
</script>