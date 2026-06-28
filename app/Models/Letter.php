<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Letter extends Model
{
    use HasFactory;

    protected $fillable = [
        'letter_category_id',
        'user_id',
        'letter_number',
        'title',
        'letter_date',
        'content',
        'status',
        'approved_by',
        'approved_at',
        'rejection_note',
        'stamped_file_path',
        'stamped_at',
    ];

    protected $casts = [
        'letter_date' => 'date',
        'approved_at' => 'datetime',
        'stamped_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(LetterCategory::class, 'letter_category_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function letterRequest(): HasOne
    {
        return $this->hasOne(LetterRequest::class);
    }

    public function displayTitle(): string
    {
        return $this->title ?: $this->category->name;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'draft' => 'Draft',
            'pending_approval' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            default => ucfirst($this->status),
        };
    }

    public function renderedContent(): string
    {
        if ($this->status === 'approved' && $this->relationLoaded('approver') === false) {
            $this->load('approver');
        }

        if ($this->status === 'approved' && $this->approver?->signature_path) {
            return \App\Services\SignatureService::embedInContent(
                $this->content,
                $this->approver->signature_path,
                removeExisting: true
            );
        }

        return $this->content;
    }

    public function hasStampedFile(): bool
    {
        return ! empty($this->stamped_file_path);
    }
}
