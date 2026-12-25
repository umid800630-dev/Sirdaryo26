<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SportEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'sport_type',
        'league_uz',
        'league_ru',
        'team_home',
        'team_away',
        'score_home',
        'score_away',
        'event_date',
        'location',
        'status',
        'description_uz',
        'description_ru',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'score_home' => 'integer',
            'score_away' => 'integer',
        ];
    }

    public function getLeagueAttribute(): string
    {
        $locale = app()->getLocale();
        return ($locale === 'ru' && !empty($this->league_ru)) ? $this->league_ru : ($this->league_uz ?? '');
    }

    public function getDescriptionAttribute(): string
    {
        $locale = app()->getLocale();
        return ($locale === 'ru' && !empty($this->description_ru)) ? $this->description_ru : ($this->description_uz ?? '');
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

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'live' => 'Jonli (Live)',
            'finished' => 'Yakunlangan',
            default => 'Rejalashtirilgan',
        };
    }
}
