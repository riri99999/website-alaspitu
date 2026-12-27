<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class BerandaKonten extends Model
{
    /** Bagian bawaan tiap halaman, urut dari atas. */
    public const BAGIAN = [
        'beranda' => [
            'hero' => 'Hero',
            'mengenal-lebih-dekat' => 'Mengenal Lebih Dekat',
            'visi-misi' => 'Visi dan Misi',
            'wahana-unggulan' => 'Wahana Unggulan',
            'kontak-peta' => 'Kontak & Peta',
        ],
        'tentang-kami' => [
            'mengenal-lebih-dekat' => 'Mengenal Lebih Dekat',
            'visi-misi' => 'Visi dan Misi',
            'cerita-mereka' => 'Cerita Mereka',
            'kontak-peta' => 'Kontak & Peta',
        ],
    ];

    /** Isi awal, dipakai selama admin belum menerbitkan isi baru. */
    private const ISI_AWAL = [
        'hero' => [
            'title' => 'Lebih Dekat dengan *Alam*, Lebih Banyak Cerita',
            'description' => 'Alas Pitu Baturraden hadir sebagai destinasi wisata alam bagi siapa saja yang ingin menikmati suasana hijau, udara sejuk.',
            'hero_image' => 'images/hero.jpg',
            'image_description' => 'Gerbang Alas Pitu',
        ],
        'mengenal-lebih-dekat' => [
            'title' => 'Mengenal Lebih Dekat *Alas Pitu*',
            'description' => 'Alas Pitu merupakan destinasi wisata di Baturraden yang menghadirkan pengalaman berkunjung dengan daya tarik alam dan sentuhan budaya yang khas. Melalui suasana yang menarik dan ornamen tradisional yang menghiasi kawasan wisata.',
            'image' => 'images/tentang (2).jpg',
            'image_description' => 'Kawasan Alas Pitu',
        ],
        'visi-misi' => [
            'vision' => 'Visi utama dari Alas Pitu Baturraden berlandaskan pada moto perusahaan, yaitu "Maju Bersama". Visi ini menjadi prinsip mendasar yang ditanamkan secara berkelanjutan kepada seluruh elemen karyawan',
            'missions' => [
                ['title' => 'Atraksi Wisata Unggulan', 'text' => 'Mengembangkan dan menyajikan wahana wisata terpadu yang menjadi daya tarik utama'],
                ['title' => 'Wisata Edukatif dan Budaya', 'text' => 'Menyediakan sarana rekreasi tematik yang mengedukasi masyarakat melalui pengenalan unsur kebudayaan & alam.'],
                ['title' => 'Inovasi Pertunjukan', 'text' => 'Menghadirkan pertunjukan langsung berkala sebagai nilai keunggulan kompetitif yang membedakan Alas Pitu.'],
            ],
        ],
        'wahana-unggulan' => [
            'title' => 'Wahana Unggulan',
            'description' => 'Temukan Keseruan di Alas Pitu',
        ],
        'cerita-mereka' => [
            'title' => 'Cerita Mereka',
            'description' => 'Tentang Alas Pitu',
            'testimonis' => [
                ['name' => 'Budi Santono', 'role' => 'Wisatawan', 'rating' => 5, 'photo' => 'images/testimoni-budi.jpg',
                    'message' => 'Alas Pitu jujur sangat baguss untuk wisata keluarga, karena di sana banyak hal hal yang bisa di explore.'],
                ['name' => 'Nadia Putri', 'role' => 'Wisatawan', 'rating' => 5, 'photo' => 'images/testimoni-nadia.jpg',
                    'message' => 'Tempatnya menarik banget! Banyak spot unik buat foto dan suasananya nyaman untuk jalan-jalan bareng keluarga. Bakal pengin ke sini lagi!'],
            ],
        ],
        'kontak-peta' => [
            'title' => 'Mari Terhubung dan Jelajahi *Alas Pitu* Bersama',
            'address' => 'Jalan Raya Baturaden Karangmangu Central Java',
            'instagram' => '@alaspitu_baturraden',
            'tiktok' => '@alaspitubaturraden',
            'whatsapp' => '082227727476',
            'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Alas+Pitu+Baturraden',
        ],
    ];

    protected $table = 'beranda_kontens';

    protected $fillable = [
    'section',
    'section_label',
    'section_type',
    'is_custom',
    'page_slug',
    'draft_content',
    'published_content',
    'sort_order',
    'is_visible',
    'is_deleted',
    'published_at',
    ];

    protected function casts(): array
    {
        return [
            'draft_content' => 'array',
            'published_content' => 'array',
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
            'is_custom' => 'boolean',
            'is_deleted' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /** File tampilan bagian ini di halaman pengunjung. */
    public function tampilan(): string
    {
        return 'pengunjung.bagian.' . ($this->is_custom ? 'tambahan' : $this->section);
    }

    /** Isi untuk form admin: draf terakhir, kalau belum ada pakai yang sedang tampil. */
    public function isiDraf(): array
    {
        return array_merge($this->isiTampil(), $this->draft_content ?? []);
    }

    /** Isi yang dilihat pengunjung. */
    public function isiTampil(): array
    {
        $awal = $this->is_custom ? [] : (self::ISI_AWAL[$this->section] ?? []);

        return array_merge($awal, $this->published_content ?? []);
    }

    /** Bagian yang tampil di satu halaman, sudah urut sesuai Kelola Website. */
    public static function untukHalaman(string $halaman): Collection
    {
        $tersimpan = self::where('page_slug', $halaman)->get()->keyBy('section');

        $bagian = collect(array_keys(self::BAGIAN[$halaman] ?? []))
            ->map(fn ($kunci, $posisi) => $tersimpan->pull($kunci) ?? new self([
                'page_slug' => $halaman, 'section' => $kunci, 'sort_order' => $posisi,
                'is_visible' => true, 'is_custom' => false, 'is_deleted' => false,
            ]));

        return $bagian
            // Bagian tambahan baru tampil setelah diterbitkan
            ->concat($tersimpan->filter(fn ($b) => $b->is_custom && $b->published_content))
            ->filter(fn ($b) => $b->is_visible && ! $b->is_deleted)
            ->sortBy('sort_order')
            ->values();
    }

    /** Alamat dan media sosial untuk footer dan Beranda. */
    public static function kontak(): array
    {
        $bagian = self::where('page_slug', 'beranda')->where('section', 'kontak-peta')->first()
            ?? new self(['section' => 'kontak-peta', 'is_custom' => false]);

        return $bagian->isiTampil();
    }
}
