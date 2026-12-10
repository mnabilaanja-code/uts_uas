<?php

namespace App\Models;

use Database\Factories\PointRedemptionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PointRedemption extends Model
{
    /** @use HasFactory<PointRedemptionFactory> */
    use HasFactory;

    public const MIN_POINTS = 10;

    public const POINT_MULTIPLE = 10;

    public const RUPIAH_PER_10_POINTS = 1000;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_APPROVED,
        self::STATUS_COMPLETED,
        self::STATUS_REJECTED,
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'rupiah_amount' => 0,
        'status' => self::STATUS_PENDING,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'reward_name',
        'points_used',
        'rupiah_amount',
        'status',
        'notes',
        'admin_notes',
        'processed_by',
        'processed_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'points_used' => 'integer',
            'rupiah_amount' => 'integer',
            'processed_at' => 'datetime',
        ];
    }

    /**
     * Convert redeemed points to Rupiah (10 points = Rp 1.000).
     */
    public static function convertPointsToRupiah(int $points): int
    {
        if ($points <= 0) {
            return 0;
        }

        return (int) (($points / self::POINT_MULTIPLE) * self::RUPIAH_PER_10_POINTS);
    }

    /**
     * Format the Rupiah amount cleanly.
     */
    public function formattedRupiah(): string
    {
        return 'Rp '.number_format($this->rupiah_amount, 0, ',', '.');
    }

    /**
     * Get the peserta who redeemed the points.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the admin who processed the redemption.
     */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
