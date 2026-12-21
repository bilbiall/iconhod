<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum VideoCategory: string implements HasLabel
{
    case ProjectTours = 'project-tours';
    case DesignTips = 'design-tips';
    case BehindTheBuild = 'behind-the-build';

    public function getLabel(): string
    {
        return match ($this) {
            self::ProjectTours => 'Project Tours',
            self::DesignTips => 'Design Tips',
            self::BehindTheBuild => 'Behind the Build',
        };
    }
}
