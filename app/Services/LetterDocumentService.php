<?php

namespace App\Services;

use App\Models\Letter;
use Barryvdh\DomPDF\Facade\Pdf;

class LetterDocumentService
{
    public static function absoluteAssetUrls(string $html): string
    {
        $html = preg_replace('/src="\/([^"]+)"/', 'src="'.url('/$1').'"', $html) ?? $html;

        return self::localFilePaths($html);
    }

    public static function localFilePaths(string $html): string
    {
        return preg_replace_callback('/src="([^"]+)"/', function (array $matches) {
            $src = $matches[1];

            if (str_starts_with($src, 'file://') || str_starts_with($src, 'data:')) {
                return $matches[0];
            }

            if (str_starts_with($src, url('/storage/'))) {
                $relative = str_replace(url('/storage/'), '', $src);
                $path = storage_path('app/public/'.$relative);
                if (file_exists($path)) {
                    return 'src="'.$path.'"';
                }
            }

            if (str_starts_with($src, url('/'))) {
                $relative = ltrim(str_replace(url('/'), '', $src), '/');
                $path = public_path($relative);
                if (file_exists($path)) {
                    return 'src="'.$path.'"';
                }
            }

            if (str_starts_with($src, '/')) {
                $path = public_path(ltrim($src, '/'));
                if (file_exists($path)) {
                    return 'src="'.$path.'"';
                }
            }

            return $matches[0];
        }, $html) ?? $html;
    }

    public static function buildPrintableHtml(Letter $letter): string
    {
        $content = self::absoluteAssetUrls($letter->renderedContent());

        return view('letters.print', [
            'letter' => $letter,
            'content' => $content,
        ])->render();
    }

    public static function generateApprovedPdf(Letter $letter): \Barryvdh\DomPDF\PDF
    {
        $content = self::absoluteAssetUrls($letter->renderedContent());

        $html = view('letters.pdf', [
            'letter' => $letter,
            'content' => $content,
        ])->render();

        return Pdf::loadHTML($html)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'defaultFont' => 'DejaVu Serif',
                'chroot' => [public_path(), storage_path('app/public')],
            ]);
    }

    public static function downloadFilename(Letter $letter, string $suffix = ''): string
    {
        $slug = preg_replace('/[^a-zA-Z0-9_-]+/', '-', $letter->letter_number) ?: 'surat';
        $slug = trim($slug, '-');

        return 'surat-'.$slug.($suffix ? '-'.$suffix : '');
    }
}
