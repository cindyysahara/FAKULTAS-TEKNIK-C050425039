<?php

namespace App\Models;

use Database\Factories\SiteProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['dean_name', 'dean_photo', 'greeting', 'vision', 'mission'])]
class SiteProfile extends Model
{
    /** @use HasFactory<SiteProfileFactory> */
    use HasFactory;

    /**
     * Misi disimpan satu baris per poin agar mudah diubah di panel admin.
     *
     * @return array<int, string>
     */
    public function missionLines(): array
    {
        return array_values(array_filter(array_map(
            'trim',
            preg_split('/\R/u', $this->mission ?? '') ?: []
        ), fn (string $line): bool => $line !== ''));
    }
}
