<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'ingredients',
        'instructions',
        'meal_type',
        'cuisine_type',
        'difficulty',
        'prep_time_minutes',
        'cook_time_minutes',
        'servings',
        'tags',
        'is_public',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'prep_time_minutes' => 'integer',
        'cook_time_minutes' => 'integer',
        'servings' => 'integer',
    ];

    public function getTotalTimeMinutesAttribute(): ?int
    {
        if ($this->prep_time_minutes === null && $this->cook_time_minutes === null) {
            return null;
        }
        return (int)($this->prep_time_minutes ?? 0) + (int)($this->cook_time_minutes ?? 0);
    }

    public function scopeSearch($query, $term)
    {
        $term = trim($term);
        if ($term === '') return $query;
        return $query->where(function($q) use ($term) {
            $q->where('title', 'like', "%$term%")
              ->orWhere('description', 'like', "%$term%")
              ->orWhere('ingredients', 'like', "%$term%")
              ->orWhere('tags', 'like', "%$term%" );
        });
    }

    public function scopeByMealType($query, $mealType)
    {
        if (!$mealType) return $query;
        return $query->where('meal_type', $mealType);
    }

    public function scopeByIngredient($query, $ingredient)
    {
        $ingredient = trim($ingredient);
        if ($ingredient === '') return $query;
        return $query->where('ingredients', 'like', "%$ingredient%");
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }
}
