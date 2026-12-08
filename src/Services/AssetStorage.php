<?php

namespace Elearnac\PageBuilder\Services;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use League\Flysystem\FilesystemOperationFailed;

/**
 * Storage for package-native uploads (the video and audio players, posters,
 * subtitles).
 *
 * Every path that reaches the page is validated against the configured
 * upload directory, so a crafted value can never point at another file on
 * the disk, and every URL is produced here — one place decides what a
 * stored upload looks like on the page.
 */
final class AssetStorage
{
    public const KIND_VIDEO = 'video';

    public const KIND_IMAGE = 'image';

    public const KIND_SUBTITLE = 'subtitle';

    public const KIND_AUDIO = 'audio';

    /** One picker that accepts a picture or a clip (the story element). */
    public const KIND_MEDIA = 'media';

    /** Every kind a stored path may belong to. */
    private const KINDS = [self::KIND_VIDEO, self::KIND_IMAGE, self::KIND_SUBTITLE, self::KIND_AUDIO, self::KIND_MEDIA];

    public function rules(string $kind): array
    {
        $config = $this->config($kind);

        return [
            'required',
            'file',
            'mimes:'.implode(',', $config['mimes']),
            'max:'.$config['max_kb'],
        ];
    }

    /**
     * Store an uploaded file and return its path relative to the disk root.
     *
     * The extension is decided by sniffing the CONTENT (never by the name the
     * client sent): a file that claims to be a video but is really a script can
     * never be written under a server-executable extension.
     *
     * @return string|null null when the disk refuses the write — a silent
     *                     failure there must never reach the caller as a path
     *
     * @throws \RuntimeException when no allowed extension can be derived
     */
    public function store(UploadedFile $file, string $kind): ?string
    {
        $config = $this->config($kind);
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $name = $name !== '' ? $name : 'upload';
        $name = Str::limit($name, 60, '');
        $extension = $this->safeExtension($file, $config['extensions']);

        try {
            $stored = $file->storeAs(
                $config['directory'],
                $name.'-'.Str::lower(Str::random(8)).'.'.$extension,
                ['disk' => $this->disk()]
            );
        } catch (FilesystemOperationFailed) {
            return null;
        }

        return $stored === false ? null : $stored;
    }

    /**
     * Content-derived extension, falling back to the client's name only when
     * that name is itself on the allow-list.
     */
    private function safeExtension(UploadedFile $file, array $allowed): string
    {
        $guessed = strtolower((string) $file->guessExtension());

        if ($guessed !== '' && in_array($guessed, $allowed, true)) {
            return $guessed;
        }

        $client = strtolower($file->getClientOriginalExtension());

        if ($client !== '' && in_array($client, $allowed, true)) {
            return $client;
        }

        throw new \RuntimeException('No allowed extension could be derived for this upload.');
    }

    /**
     * Public URL of a stored path (or the value itself when it is already a
     * remote URL). Anything outside the upload directory resolves to null.
     */
    public function url(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        if ($value === '') {
            return null;
        }

        if (Str::startsWith($value, ['https://', 'http://', '//'])) {
            return $value;
        }

        foreach (self::KINDS as $kind) {
            if ($this->isStored($value, $kind)) {
                return $this->publicUrl($value);
            }
        }

        return null;
    }

    /**
     * Root-relative URL of a stored path: the same build must work on any
     * host the package is served from, without baking a domain into the
     * document.
     */
    private function publicUrl(string $value): ?string
    {
        try {
            $url = Storage::disk($this->disk())->url($value);
        } catch (\Throwable) {
            return null;
        }

        $parts = parse_url($url);

        if (! is_array($parts) || ! isset($parts['path'])) {
            return null;
        }

        return $parts['path'].(isset($parts['query']) ? '?'.$parts['query'] : '');
    }

    /**
     * Remove a stored upload — only ever inside its own directory.
     */
    public function delete(mixed $value, string $kind): void
    {
        if (! is_string($value) || ! $this->isStored($value, $kind)) {
            return;
        }

        $disk = Storage::disk($this->disk());

        if ($disk->exists($value)) {
            $disk->delete($value);
        }
    }

    /**
     * Is this value a real path inside the configured directory of $kind?
     */
    public function isStored(string $value, string $kind): bool
    {
        if (str_contains($value, '..') || str_contains($value, "\0") || Str::startsWith($value, '/')) {
            return false;
        }

        $directory = trim($this->config($kind)['directory'], '/');

        if ($directory === '') {
            return false;
        }

        return Str::startsWith(str_replace('\\', '/', $value), $directory.'/');
    }

    /**
     * @return array{directory: string, extensions: array<int, string>, mimes: array<int, string>, max_kb: int}
     */
    private function config(string $kind): array
    {
        if (! in_array($kind, self::KINDS, true)) {
            $kind = self::KIND_VIDEO;
        }

        $defaults = [
            self::KIND_VIDEO => [
                'directory' => 'page-builder/videos',
                'extensions' => ['mp4', 'webm', 'ogv'],
                'mimes' => ['mp4', 'webm', 'ogv'],
                'max_kb' => 512000,
            ],
            self::KIND_IMAGE => [
                'directory' => 'page-builder/images',
                'extensions' => ['jpg', 'jpeg', 'png', 'webp'],
                'mimes' => ['jpg', 'jpeg', 'png', 'webp'],
                'max_kb' => 8192,
            ],
            self::KIND_SUBTITLE => [
                'directory' => 'page-builder/subtitles',
                'extensions' => ['vtt'],
                'mimes' => ['vtt'],
                'max_kb' => 1024,
            ],
            self::KIND_AUDIO => [
                'directory' => 'page-builder/audio',
                'extensions' => ['mp3', 'm4a', 'aac', 'ogg', 'oga', 'opus', 'wav', 'flac', 'webm'],
                'mimes' => ['mp3', 'm4a', 'aac', 'ogg', 'oga', 'opus', 'wav', 'flac', 'webm', 'mp4'],
                'max_kb' => 204800,
            ],
            self::KIND_MEDIA => [
                'directory' => 'page-builder/stories',
                'extensions' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'mp4', 'webm', 'ogv', 'm4v', 'mov'],
                'mimes' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'mp4', 'webm', 'ogv', 'm4v', 'mov'],
                'max_kb' => 512000,
            ],
        ];

        return array_merge($defaults[$kind], (array) config('page-builder.uploads.'.$kind, []));
    }

    private function disk(): string
    {
        return (string) config('page-builder.uploads.disk', 'public');
    }

    /**
     * The filesystem behind the configured disk (used by tests to assert
     * a file really landed on it).
     */
    public function filesystem(): Filesystem
    {
        return Storage::disk($this->disk());
    }
}
