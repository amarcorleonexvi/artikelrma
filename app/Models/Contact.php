<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['label', 'type', 'value', 'url', 'is_active', 'sort_order'])]
class Contact extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Resolve the clickable URL for this contact item.
     */
    public function resolvedUrl(): ?string
    {
        if (filled($this->url)) {
            return $this->url;
        }

        if ($this->type === 'email' && str_contains($this->value, '@')) {
            return 'mailto:' . $this->value;
        }

        return null;
    }
}
