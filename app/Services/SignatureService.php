<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class SignatureService
{
    public static function placeholder(): string
    {
        return '<div style="height: 80px;"></div>';
    }

    public static function imageHtml(string $storagePath): string
    {
        $url = asset('storage/'.$storagePath);

        return '<div style="text-align: center; margin: 6px 0 10px; line-height: 0;">'
            .'<img src="'.$url.'" alt="Tanda Tangan" style="max-width: 180px; max-height: 90px; display: inline-block; object-fit: contain;">'
            .'</div>';
    }

    public static function embedInContent(string $content, ?string $signaturePath, bool $removeExisting = true): string
    {
        if ($removeExisting) {
            $content = self::stripExistingSignatures($content);
        }

        if (! $signaturePath || ! Storage::disk('public')->exists($signaturePath)) {
            if (str_contains($content, '{tanda_tangan}')) {
                return str_replace('{tanda_tangan}', self::placeholder(), $content);
            }

            return $content;
        }

        $signatureHtml = self::imageHtml($signaturePath);

        if (str_contains($content, '{tanda_tangan}')) {
            return str_replace('{tanda_tangan}', $signatureHtml, $content);
        }

        return self::embedLegacyContent($content, $signatureHtml);
    }

    public static function stripExistingSignatures(string $content): string
    {
        $content = preg_replace('/<div[^>]*>\s*<img[^>]*alt="Tanda Tangan"[^>]*>\s*<\/div>/i', '', $content) ?? $content;
        $content = preg_replace('/<img[^>]*alt="Tanda Tangan"[^>]*>/i', '', $content) ?? $content;

        return $content;
    }

    private static function embedLegacyContent(string $content, string $signatureHtml): string
    {
        if (preg_match('/(Kepala Sekolah,)(\s*(?:<br\s*\/?>\s*)+)(<strong>|<u>)/is', $content)) {
            return preg_replace(
                '/(Kepala Sekolah,)(\s*(?:<br\s*\/?>\s*)+)(<strong>|<u>)/is',
                '$1<br>'.$signatureHtml.'$3',
                $content,
                1
            ) ?? $content;
        }

        return $content;
    }
}
