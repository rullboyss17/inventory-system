<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Product extends Model
{
    protected $fillable = [
        'name',
        'stock',
        'price',
        'qr_code',
    ];

    protected $casts = [
        'stock' => 'integer',
        'price' => 'decimal:2',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->qr_code)) {
                $product->qr_code = 'PRD-' . strtoupper(Str::random(8));
            }
        });
    }

    /**
     * Get the stock ins for the product.
     */
    public function stockIns(): HasMany
    {
        return $this->hasMany(StockIn::class);
    }

    /**
     * Get the stock outs for the product.
     */
    public function stockOuts(): HasMany
    {
        return $this->hasMany(StockOut::class);
    }

    /**
     * Generate QR code image.
     */
    public function getQrCodeImage()
    {
        $url = route('products.show', $this->id);
        return QrCode::size(200)->generate($url);
    }

    /**
     * Get QR code data for scanning.
     */
    public function getQrCodeData()
    {
        return json_encode([
            'id' => $this->id,
            'qr_code' => $this->qr_code,
            'name' => $this->name,
        ]);
    }
}
