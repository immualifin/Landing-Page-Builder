function pageEditor() {
    return {
        sections: EDITOR_DATA.sections,
        pageSettings: EDITOR_DATA.settings,
        activeTab: 'blocks',
        editingBlock: null,
        saving: false,
        toast: false,
        toastMessage: '',
        toastType: 'success',
        blockTypes: [
            { type: 'hero', icon: '\uD83C\uDFAF', label: 'Hero' },
            { type: 'text', icon: '\uD83D\uDD24', label: 'Teks' },
            { type: 'image', icon: '\uD83D\uDDBC\uFE0F', label: 'Gambar' },
            { type: 'text_image', icon: '\uD83D\uDCDD', label: 'Teks+Gambar' },
            { type: 'benefits', icon: '\u2705', label: 'Keunggulan' },
            { type: 'testimonials', icon: '\uD83D\uDCAC', label: 'Testimonial' },
            { type: 'pricing', icon: '\uD83D\uDCB0', label: 'Harga' },
            { type: 'form', icon: '\uD83D\uDCCB', label: 'Form' },
            { type: 'custom_html', icon: '\uD83D\uDD27', label: 'HTML' },
            { type: 'button', icon: '\uD83D\uDD18', label: 'Button' }
        ],
        get currentBlock() {
            if (!this.editingBlock) return null;
            return this.sections.find(function (s) { return s.id === this.editingBlock; }.bind(this));
        },
        init() {
            var self = this;
            this.$nextTick(function () { self.initSortable(); });
        },
        initSortable() {
            var el = document.getElementById('block-list');
            if (!el) return;
            var self = this;
            Sortable.create(el, {
                handle: '.drag-handle',
                ghostClass: 'sortable-ghost',
                animation: 150,
                onEnd: function (evt) {
                    var item = self.sections.splice(evt.oldIndex, 1)[0];
                    self.sections.splice(evt.newIndex, 0, item);
                }
            });
        },
        addBlock: function (type) {
            var defaults = {
                hero: { headline: 'Headline Baru', subheadline: '', image: null, cta_text: 'Pesan Sekarang', bg_color: '#667eea' },
                text: { text: 'Tulis teks Anda di sini...', font_size: 'base', font_weight: 'normal', alignment: 'left', text_color: '#374151', bg_color: '#ffffff' },
                image: { image: null, size: 'medium', alignment: 'center', rounded: 'lg', alt: '', caption: '' },
                text_image: { title: 'Judul', text: 'Teks konten di sini...', image: null, image_position: 'right' },
                benefits: { title: 'Kenapa Pilih Kami?', items: ['Keunggulan 1', 'Keunggulan 2'] },
                testimonials: { title: 'Apa Kata Mereka?', items: [{ name: 'Customer', message: 'Produk bagus sekali!' }] },
                pricing: { label: 'Harga Spesial' },
                form: { title: 'Pesan Sekarang', subtitle: 'Isi form di bawah' },
                custom_html: { html_content: '<div class="text-center py-8"><p>Custom content here</p></div>' },
                button: { text: 'Klik Di Sini', url: '#order-form', btn_color: '#667eea', text_color: '#ffffff', alignment: 'center', rounded: 'full', pixel_event: 'Lead', pixel_custom_event: '' }
            };
            var newBlock = {
                id: 'blk_' + Date.now() + Math.random().toString(36).substr(2, 5),
                type: type,
                content: Object.assign({}, defaults[type])
            };
            if (type === 'benefits' || type === 'testimonials') {
                newBlock.content.items = JSON.parse(JSON.stringify(defaults[type].items));
            }
            this.sections.push(newBlock);
            this.editBlock(newBlock.id);
        },
        removeBlock: function (index) {
            if (this.sections[index] && this.editingBlock === this.sections[index].id) {
                this.editingBlock = null;
            }
            this.sections.splice(index, 1);
        },
        editBlock: function (id) { this.editingBlock = id; },
        blockTypeIcon: function (type) {
            var m = { hero: '\uD83C\uDFAF', text: '\uD83D\uDD24', image: '\uD83D\uDDBC\uFE0F', text_image: '\uD83D\uDCDD', benefits: '\u2705', testimonials: '\uD83D\uDCAC', pricing: '\uD83D\uDCB0', form: '\uD83D\uDCCB', custom_html: '\uD83D\uDD27', button: '\uD83D\uDD18' };
            return m[type] || '\uD83D\uDCE6';
        },
        blockTypeColor: function (type) {
            var m = { hero: 'bg-purple-100', text: 'bg-sky-100', image: 'bg-teal-100', text_image: 'bg-blue-100', benefits: 'bg-green-100', testimonials: 'bg-yellow-100', pricing: 'bg-orange-100', form: 'bg-pink-100', custom_html: 'bg-gray-200', button: 'bg-indigo-100' };
            return m[type] || 'bg-gray-100';
        },
        blockTypeName: function (type) {
            var m = { hero: 'Hero', text: 'Teks', image: 'Gambar', text_image: 'Teks + Gambar', benefits: 'Keunggulan', testimonials: 'Testimonial', pricing: 'Harga', form: 'Form Order', custom_html: 'Custom HTML', button: 'Button' };
            return m[type] || type;
        },
        blockLabel: function (block) {
            var c = block.content;
            if (block.type === 'hero') return c.headline || 'Hero';
            if (block.type === 'text') return (c.text || 'Teks').substring(0, 30) + ((c.text || '').length > 30 ? '...' : '');
            if (block.type === 'image') return c.alt || c.caption || 'Gambar';
            if (block.type === 'text_image') return c.title || 'Teks + Gambar';
            if (block.type === 'benefits') return c.title || 'Keunggulan';
            if (block.type === 'testimonials') return c.title || 'Testimonial';
            if (block.type === 'pricing') return c.label || 'Harga';
            if (block.type === 'form') return c.title || 'Form Order';
            if (block.type === 'custom_html') return 'Custom HTML';
            if (block.type === 'button') return c.text || 'Button';
            return block.type;
        },
        storageUrl: function (path) {
            if (!path) return '';
            if (path.startsWith('http')) return path;
            return '/storage/' + path;
        },
        uploadBlockImage: async function (event, field) {
            var file = event.target.files[0];
            if (!file) return;
            var formData = new FormData();
            formData.append('image', file);
            try {
                var res = await fetch(EDITOR_DATA.routes.upload, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                    body: formData
                });
                var data = await res.json();
                if (data.success) {
                    this.currentBlock.content[field] = data.path;
                    this.showToast('Gambar berhasil diupload!', 'success');
                }
            } catch (e) {
                this.showToast('Gagal upload gambar', 'error');
            }
        },
        savePage: async function () {
            this.saving = true;
            try {
                var hdrs = { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content };
                var results = await Promise.all([
                    fetch(EDITOR_DATA.routes.saveSections, { method: 'POST', headers: hdrs, body: JSON.stringify({ sections: this.sections }) }),
                    fetch(EDITOR_DATA.routes.saveSettings, { method: 'POST', headers: hdrs, body: JSON.stringify(this.pageSettings) })
                ]);
                var sectionsData = await results[0].json();
                var settingsData = await results[1].json();
                if (sectionsData.success && settingsData.success) {
                    this.showToast('Berhasil disimpan!', 'success');
                    this.refreshPreview();
                } else {
                    this.showToast('Gagal menyimpan: ' + (settingsData.message || ''), 'error');
                }
            } catch (e) {
                this.showToast('Terjadi error saat menyimpan', 'error');
            }
            this.saving = false;
        },
        refreshPreview: function () {
            var frame = document.getElementById('preview-frame');
            frame.src = frame.src;
        },
        showToast: function (message, type) {
            type = type || 'success';
            this.toastMessage = message;
            this.toastType = type;
            this.toast = true;
            var self = this;
            setTimeout(function () { self.toast = false; }, 3000);
        }
    };
}
