<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'barcode',
        'size',
        'color_code',
        'cost_price',
        'min_price',
        'selling_price',
        'stock',
        'unit',
        'image_path',
        'stock_min_threshold',
    ];

    /**
     * Atribut yang di-cast ke tipe tertentu.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cost_price' => 'decimal:2',
            'min_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'stock' => 'decimal:4',
            'stock_min_threshold' => 'integer',
        ];
    }

    /**
     * Relasi: Product memiliki banyak TransactionItem.
     */
    public function transactionItems(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    /**
     * Relasi: Product memiliki satu ProductLocation.
     */
    public function location(): HasOne
    {
        return $this->hasOne(ProductLocation::class);
    }

    /**
     * Cek apakah stok produk dalam kondisi kritis.
     * Kritis jika stok < 10 atau di bawah stock_min_threshold (mana yang lebih besar).
     */
    public function isStockCritical(): bool
    {
        $threshold = max($this->stock_min_threshold, 10);
        return $this->stock < $threshold;
    }
}
