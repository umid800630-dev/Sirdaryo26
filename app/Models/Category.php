<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_uz',
        'name_ru',
        'slug',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function getNameAttribute(): string
    {
        $locale = app()->getLocale();
        return ($locale === 'ru' && !empty($this->name_ru)) ? $this->name_ru : $this->name_uz;
    }
}
