<?php

namespace App\Services\Aquadmin;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use InvalidArgumentException;

class MediaService
{
    private const IMAGE_EXTS = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    private const IMAGE_MIMES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    private const VIDEO_EXTS = ['mp4', 'webm'];
    private const VIDEO_MIMES = ['video/mp4', 'video/webm'];
    private const DNA_EXTS = ['txt', 'fasta', 'fa', 'seq', 'ab1'];

    public function bucketDir(string $bucket): string
    {
        return match ($bucket) {
            'foto' => public_path('uploads/herbaquatic/foto'),
            'gulma' => public_path('uploads/herbaquatic/gulma'),
            'senyawa' => public_path('uploads/herbaquatic/senyawa'),
            'dna' => public_path('uploads/herbaquatic/dna'),
            'videos' => public_path('uploads/herbaquatic/videos'),
            'hero' => public_path('images'),
            default => throw new InvalidArgumentException("Bucket upload tidak dikenal: {$bucket}"),
        };
    }

    public function storeImage(UploadedFile $file, string $bucket = 'foto', int $maxKb = 5120): string
    {
        if (!$file->isValid()) {
            throw new InvalidArgumentException('File gambar gagal diunggah.');
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: '');
        if (!in_array($ext, self::IMAGE_EXTS, true)) {
            throw new InvalidArgumentException('Format gambar harus JPG, PNG, WEBP, atau GIF.');
        }

        $mime = strtolower((string) $file->getMimeType());
        if (!in_array($mime, self::IMAGE_MIMES, true)) {
            throw new InvalidArgumentException('Tipe MIME file gambar tidak valid.');
        }

        if ($file->getSize() > $maxKb * 1024) {
            throw new InvalidArgumentException('Ukuran gambar melebihi batas maksimal 5 MB.');
        }

        $realPath = $file->getRealPath();
        if (!$realPath || @getimagesize($realPath) === false) {
            throw new InvalidArgumentException('File bukan gambar yang valid.');
        }

        $dir = $this->ensureDir($this->bucketDir($bucket));
        $filename = Str::uuid()->toString() . '.' . $ext;
        $file->move($dir, $filename);

        return $filename;
    }

    public function storePdf(UploadedFile $file, string $bucket = 'senyawa', int $maxKb = 15360): string
    {
        if (!$file->isValid()) {
            throw new InvalidArgumentException('File PDF gagal diunggah.');
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: '');
        if ($ext !== 'pdf') {
            throw new InvalidArgumentException('File senyawa harus berformat PDF.');
        }

        $mime = strtolower((string) $file->getMimeType());
        if (!in_array($mime, ['application/pdf', 'application/x-pdf', 'application/octet-stream'], true)) {
            throw new InvalidArgumentException('Tipe MIME file bukan PDF.');
        }

        if ($file->getSize() > $maxKb * 1024) {
            throw new InvalidArgumentException('Ukuran PDF melebihi batas maksimal 15 MB.');
        }

        $realPath = $file->getRealPath();
        $fh = $realPath ? @fopen($realPath, 'rb') : false;
        $header = $fh ? fread($fh, 5) : '';
        if ($fh) {
            fclose($fh);
        }
        if ($header !== '%PDF-') {
            throw new InvalidArgumentException('Header file PDF tidak valid.');
        }

        $dir = $this->ensureDir($this->bucketDir($bucket));
        $filename = Str::uuid()->toString() . '.pdf';
        $file->move($dir, $filename);

        return $filename;
    }

    /**
     * Store a DNA file safely and extract sequence metadata.
     *
     * @return array{filename: string, nama: string, panjang_dna: string, dna: string}
     */
    public function storeDna(UploadedFile $file, int $maxKb = 5120): array
    {
        if (!$file->isValid()) {
            throw new InvalidArgumentException('File DNA gagal diunggah.');
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'txt');
        if (!in_array($ext, self::DNA_EXTS, true)) {
            throw new InvalidArgumentException('Format file DNA harus .txt, .fasta, .fa, .seq, atau .ab1.');
        }

        if ($file->getSize() > $maxKb * 1024) {
            throw new InvalidArgumentException('Ukuran file DNA melebihi batas maksimal 5 MB.');
        }

        $realPath = $file->getRealPath();
        $raw = $realPath ? (string) @file_get_contents($realPath) : '';
        if (preg_match('/<\?(php|=)|<script\b/i', $raw)) {
            throw new InvalidArgumentException('Konten file DNA tidak diizinkan.');
        }

        $dir = $this->ensureDir($this->bucketDir('dna'));
        $filename = Str::uuid()->toString() . '.' . $ext;
        $file->move($dir, $filename);

        $parsed = $this->parseDnaContent($raw, pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));

        return [
            'filename' => $filename,
            'nama' => $parsed['nama'],
            'panjang_dna' => $parsed['panjang_dna'],
            'dna' => $parsed['dna'],
        ];
    }

    public function storeVideo(UploadedFile $file, int $maxKb = 102400): string
    {
        if (!$file->isValid()) {
            throw new InvalidArgumentException('File video gagal diunggah.');
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: '');
        if (!in_array($ext, self::VIDEO_EXTS, true)) {
            throw new InvalidArgumentException('Format video harus MP4 atau WEBM.');
        }

        $mime = strtolower((string) $file->getMimeType());
        if (!in_array($mime, self::VIDEO_MIMES, true)) {
            throw new InvalidArgumentException('Tipe MIME video tidak valid.');
        }

        if ($file->getSize() > $maxKb * 1024) {
            throw new InvalidArgumentException('Ukuran video melebihi batas maksimal 100 MB.');
        }

        $dir = $this->ensureDir($this->bucketDir('videos'));
        $filename = Str::uuid()->toString() . '.' . $ext;
        $file->move($dir, $filename);

        return 'uploads/herbaquatic/videos/' . $filename;
    }

    public function deleteFile(?string $filename, string $bucket): void
    {
        if (empty($filename)) {
            return;
        }

        $safeName = basename(trim($filename));
        if ($safeName === '' || $safeName === '.' || $safeName === '..') {
            return;
        }

        $baseDir = realpath($this->bucketDir($bucket));
        if (!$baseDir) {
            return;
        }

        $target = realpath($baseDir . DIRECTORY_SEPARATOR . $safeName);
        if ($target && str_starts_with($target, $baseDir . DIRECTORY_SEPARATOR) && is_file($target)) {
            @unlink($target);
        }
    }

    public function resolveUrl(?string $filename, string $bucket = 'foto'): ?string
    {
        if (empty($filename)) {
            return null;
        }

        $trimmed = trim($filename);
        if ($bucket === 'videos') {
            $clean = ltrim(str_replace(['../', './'], '', $trimmed), '/');
            if (file_exists(public_path($clean))) {
                return asset($clean);
            }
            return null;
        }

        $safeName = basename($trimmed);
        if ($bucket === 'hero') {
            return file_exists(public_path('images/' . $safeName))
                ? asset('images/' . rawurlencode($safeName))
                : null;
        }

        if ($bucket === 'gulma') {
            foreach (['uploads/herbaquatic/gulma/', 'aquadmin/foto/gulma/', 'uploads/herbaquatic/foto/', 'aquadmin/foto/'] as $prefix) {
                if (file_exists(public_path($prefix . $safeName))) {
                    return asset($prefix . rawurlencode($safeName));
                }
            }
            return null;
        }

        $prefixNew = "uploads/herbaquatic/{$bucket}/";
        $prefixLegacy = "aquadmin/{$bucket}/";
        foreach ([$prefixNew, $prefixLegacy] as $prefix) {
            if (file_exists(public_path($prefix . $safeName))) {
                return asset($prefix . rawurlencode($safeName));
            }
        }

        if ($bucket === 'foto') {
            foreach (['adex/assets/images/', 'images/'] as $prefix) {
                if (file_exists(public_path($prefix . $safeName))) {
                    return asset($prefix . rawurlencode($safeName));
                }
            }
        }

        return null;
    }

    /**
     * @return array{nama: string, panjang_dna: string, dna: string}
     */
    private function parseDnaContent(string $raw, string $fallbackName): array
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($raw)) ?: [];
        $header = $fallbackName;
        $seqLines = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            if (str_starts_with($line, '>')) {
                $header = ltrim($line, '> ');
                continue;
            }
            $seqLines[] = $line;
        }

        $rawSeq = strtoupper(preg_replace('/[^ACGTUNRYWSMKBDHV]/i', '', implode('', $seqLines)) ?? '');
        $len = strlen($rawSeq);

        if ($len === 0 && str_contains($raw, 'ab1')) {
            $compact = preg_replace('/\s+/', '', $raw) ?? '';
            $parts = explode('ab1', $compact);
            $last = end($parts) ?: '';
            $digits = trim((string) preg_replace('/([^0-9]+)/', ' ', $last));
            $letters = trim((string) preg_replace('/([^A-Z]+)/', '', $last));
            $rawSeq = $letters;
            $len = strlen($letters);
            $header = ltrim($parts[0] ?? $fallbackName, '>');
            if ($digits !== '' && $len === 0) {
                return [
                    'nama' => $header ?: $fallbackName,
                    'panjang_dna' => $digits,
                    'dna' => '',
                ];
            }
        }

        return [
            'nama' => $header !== '' ? $header : $fallbackName,
            'panjang_dna' => $len > 0 ? (string) $len : '',
            'dna' => $rawSeq,
        ];
    }

    private function ensureDir(string $dir): string
    {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        return $dir;
    }
}
