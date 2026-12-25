<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_uz',
        'user_id',
        'title_ru',
        'body_uz',
        'body_ru',
        'image',
        'url',
        'position',
        'is_active',
        'payment_status',
        'starts_at',
        'ends_at',
        'clicks',
        'views',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'starts_at' => 'date',
            'ends_at' => 'date',
            'clicks' => 'integer',
            'views' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query->where('is_active', true)
            ->whereIn('payment_status', ['paid', 'not_required'])
            ->where(function ($q) use ($today) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', $today);
            });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTitleAttribute(): string
    {
        $locale = app()->getLocale();
        return ($locale === 'ru' && !empty($this->title_ru)) ? $this->title_ru : ($this->title_uz ?? '');
    }

    public function getBodyAttribute(): string
    {
        $locale = app()->getLocale();
        return ($locale === 'ru' && !empty($this->body_ru)) ? $this->body_ru : ($this->body_uz ?? '');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        return asset('storage/' . $this->image);
    }

    public function getPositionLabelAttribute(): string
    {
        return match ($this->position) {
            'header' => 'Yuqori qism (Header)',
            'sidebar' => 'Yon panel (Sidebar)',
            'inline' => 'Yangiliklar orasi (Inline)',
            'footer' => 'Pastki qism (Footer)',
            default => $this->position,
        };
    }
}
