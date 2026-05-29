<?php

namespace App\Models;

use Spatie\Translatable\HasTranslations;

class LanguageLineCustom extends LanguageLine
{
    use HasTranslations;

    protected $table = 'language_lines';

    public array $translatable = ['text'];

    protected $casts = ['text' => 'json'];
}
