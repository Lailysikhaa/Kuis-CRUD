<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    /**
     * Pilihan kategori (harus sama dengan enum di migration).
     */
    public const KATEGORI = ['popcorn', 'bakery', 'drink'];

    /**
     * Laravel akan menebak nama tabel "foods", padahal tabelnya "food",
     * jadi nama tabel harus ditulis secara eksplisit.
     */
    protected $table = 'food';

    protected $fillable = [
        'gambar',
        'nama',
        'kategori',
        'harga',
        'stok',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok'  => 'integer',
        ];
    }

    /**
     * URL gambar: storage/app/public/foodimage/<nama-file>
     */
    protected function gambarUrl(): Attribute
    {
        return Attribute::get(fn () => asset('storage/foodimage/' . $this->gambar));
    }

    /**
     * Harga dalam format Rupiah, contoh: Rp 15.000 atau Rp 12.500,50
     */
    protected function hargaRupiah(): Attribute
    {
        return Attribute::get(function () {
            $harga    = (float) $this->harga;
            $desimal  = floor($harga) == $harga ? 0 : 2;

            return 'Rp ' . number_format($harga, $desimal, ',', '.');
        });
    }

    /**
     * Kelas warna badge Bootstrap untuk kategori.
     */
    protected function kategoriBadge(): Attribute
    {
        return Attribute::get(fn () => match ($this->kategori) {
            'popcorn' => 'bg-warning text-dark',
            'bakery'  => 'bg-danger',
            'drink'   => 'bg-primary',
            default   => 'bg-secondary',
        });
    }

    /**
     * Kelas warna badge Bootstrap untuk stok (habis / menipis / aman).
     */
    protected function stokBadge(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            $this->stok <= 0 => 'bg-danger',
            $this->stok <= 5 => 'bg-warning text-dark',
            default          => 'bg-success',
        });
    }
}
