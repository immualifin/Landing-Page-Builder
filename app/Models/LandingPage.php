<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LandingPage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'meta_pixel_id',
        'sections',
        'price',
        'original_price',
        'cta_text',
        'cta_whatsapp',
        'footer_text',
        'is_active',
    ];

    protected $casts = [
        'sections' => 'array',
        'price' => 'integer',
        'original_price' => 'integer',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getUrlAttribute(): string
    {
        return url("/p/{$this->slug}");
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedOriginalPriceAttribute(): ?string
    {
        if (!$this->original_price)
            return null;
        return 'Rp ' . number_format($this->original_price, 0, ',', '.');
    }

    /**
     * Get sections filtered by type.
     */
    public function getSectionsByType(string $type): array
    {
        return collect($this->sections ?? [])->where('type', $type)->values()->all();
    }

    /**
     * Get the first section of a given type.
     */
    public function getFirstSection(string $type): ?array
    {
        return collect($this->sections ?? [])->firstWhere('type', $type);
    }

    /**
     * Get default sections for new landing pages.
     */
    public static function defaultSections(): array
    {
        return [
            [
                'id' => uniqid('blk_'),
                'type' => 'hero',
                'content' => [
                    'headline' => 'Headline Utama Anda',
                    'subheadline' => 'Sub-headline yang menjelaskan produk Anda',
                    'image' => null,
                    'cta_text' => 'Pesan Sekarang',
                    'bg_color' => '#667eea',
                ],
            ],
            [
                'id' => uniqid('blk_'),
                'type' => 'text_image',
                'content' => [
                    'title' => 'Tentang Produk',
                    'text' => 'Deskripsi produk atau jasa Anda di sini.',
                    'image' => null,
                    'image_position' => 'right',
                ],
            ],
            [
                'id' => uniqid('blk_'),
                'type' => 'benefits',
                'content' => [
                    'title' => 'Kenapa Pilih Kami?',
                    'items' => ['Keunggulan 1', 'Keunggulan 2', 'Keunggulan 3'],
                ],
            ],
            [
                'id' => uniqid('blk_'),
                'type' => 'pricing',
                'content' => [
                    'label' => 'Harga Spesial',
                ],
            ],
            [
                'id' => uniqid('blk_'),
                'type' => 'form',
                'content' => [
                    'title' => 'Pesan Sekarang',
                    'subtitle' => 'Isi form di bawah untuk memesan',
                ],
            ],
        ];
    }
}