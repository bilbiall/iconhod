<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum EnquiryStatus: string implements HasColor, HasLabel
{
    case New = 'new';
    case Contacted = 'contacted';
    case SiteVisit = 'site_visit';
    case Quoted = 'quoted';
    case Won = 'won';
    case Lost = 'lost';
    case Spam = 'spam';

    public function getLabel(): string
    {
        return match ($this) {
            self::SiteVisit => 'Site Visit',
            default => ucfirst($this->value),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::New => 'info',
            self::Contacted => 'warning',
            self::SiteVisit => 'primary',
            self::Quoted => 'primary',
            self::Won => 'success',
            self::Lost => 'danger',
            self::Spam => 'gray',
        };
    }

    /** Pipeline order used by charts and the board */
    public static function pipeline(): array
    {
        return [self::New, self::Contacted, self::SiteVisit, self::Quoted, self::Won, self::Lost];
    }
}
