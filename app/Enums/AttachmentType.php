<?php

namespace App\Enums;

enum AttachmentType: string
{
    case Drive = 'drive';
    case Link = 'link';
    case File = 'file';
    case Youtube = 'youtube';

    public function label(): string
    {
        return match ($this) {
            self::Drive => 'Google Drive',
            self::Link => 'Link',
            self::File => 'File',
            self::Youtube => 'YouTube',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Drive => 'cloud',
            self::Link => 'link',
            self::File => 'description',
            self::Youtube => 'play_circle',
        };
    }
}
