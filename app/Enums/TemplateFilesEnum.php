<?php

namespace App\Enums;

enum TemplateFilesEnum: string
{
    case IMAGE = 'IMAGE';
    case VIDEO = 'VIDEO';

    public static function fromFile($file): self
    {
        $mime = $file->getMimeType();

        return match (true) {
            str_starts_with($mime, 'image/') => self::IMAGE,
            str_starts_with($mime, 'video/') => self::VIDEO,
            default => throw new \InvalidArgumentException("Tipo de arquivo não suportado: $mime"),
        };
    }
}
