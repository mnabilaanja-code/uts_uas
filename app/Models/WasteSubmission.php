<?php

namespace App\Models;

use Database\Factories\WasteSubmissionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WasteSubmission extends Model
{
    /** @use HasFactory<WasteSubmissionFactory> */
    use HasFactory;

    public const TYPE_BOTOL = 'botol';

    public const TYPE_KALENG = 'kaleng';

    public const TYPES = [
        self::TYPE_BOTOL,
        self::TYPE_KALENG,
    ];

    public const GRADE_A = 'A';

    public const GRADE_B = 'B';

    public const GRADE_C = 'C';

    public const GRADE_D = 'D';

    public const GRADES = [
        self::GRADE_A,
        self::GRADE_B,
        self::GRADE_C,
        self::GRADE_D,
    ];

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_APPROVED,
        self::STATUS_REJECTED,
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'points_earned' => 0,
        'status' => self::STATUS_PENDING,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'waste_type',
        'grade',
        'quantity',
        'actual_quantity',
        'weight_grams',
        'actual_weight_grams',
        'weight_kg',
        'points_earned',
        'status',
        'notes',
        'admin_notes',
        'verified_by',
        'verified_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'actual_quantity' => 'integer',
            'weight_grams' => 'integer',
            'actual_weight_grams' => 'integer',
            'weight_kg' => 'decimal:2',
            'points_earned' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * Get the peserta who submitted the waste.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the admin who verified the submission.
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Get the effective bottle quantity (admin-adjusted actual if available).
     */
    public function effectiveQuantity(): ?int
    {
        return $this->actual_quantity ?? $this->quantity;
    }

    /**
     * Get the effective can weight in grams (admin-adjusted actual if available).
     */
    public function effectiveWeightGrams(): ?int
    {
        return $this->actual_weight_grams ?? $this->weight_grams;
    }

    /**
     * Format the submitted waste measurement according to its type.
     */
    public function formattedMeasurement(): string
    {
        if ($this->waste_type === self::TYPE_BOTOL) {
            return ($this->quantity ?? 0).' pcs';
        }

        return ($this->weight_grams ?? 0).' gram';
    }

    /**
     * Format the effective (actual or submitted) measurement according to its type.
     */
    public function formattedActualMeasurement(): string
    {
        if ($this->waste_type === self::TYPE_BOTOL) {
            return ($this->effectiveQuantity() ?? 0).' pcs';
        }

        return ($this->effectiveWeightGrams() ?? 0).' gram';
    }

    /**
     * Filter submissions by a valid status value when provided.
     *
     * @param  Builder<WasteSubmission>  $query
     * @return Builder<WasteSubmission>
     */
    public function scopeForStatus(Builder $query, ?string $status): Builder
    {
        if (in_array($status, self::STATUSES, true)) {
            $query->where('status', $status);
        }

        return $query;
    }

    /**
     * Filter submissions by a valid waste type value when provided.
     *
     * @param  Builder<WasteSubmission>  $query
     * @return Builder<WasteSubmission>
     */
    public function scopeForWasteType(Builder $query, ?string $wasteType): Builder
    {
        if (in_array($wasteType, self::TYPES, true)) {
            $query->where('waste_type', $wasteType);
        }

        return $query;
    }
}
