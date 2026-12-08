<?php

namespace Elearnac\PageBuilder\Livewire\Components;

use Elearnac\PageBuilder\Services\AssetStorage;
use League\Flysystem\FilesystemOperationFailed;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Illuminate\Validation\ValidationException;

/**
 * The sidebar control that uploads a file (video / image) for an element.
 *
 * The component owns the temporary upload and stores it on the configured
 * disk; the document itself is written by the Builder when it receives the
 * `pb-field-set` event — one place (the builder) is allowed to mutate the
 * document, so a crafted payload cannot write settings anywhere else.
 */
class UploadField extends Component
{
    use WithFileUploads;

    /** Shown when Livewire could not keep a copy of the file on disk. */
    private const RECEIVE_FAILED = 'فایل دریافت نشد؛ آپلود انجام نشد. دوباره تلاش کنید و اگر باز هم خطا داد، نام فایل را کوتاه‌تر و حجم آن را کمتر کنید.';

    /** Shown when the disk refuses the final write. */
    private const STORE_FAILED = 'ذخیره فایل روی سرور انجام نشد؛ دوباره تلاش کنید.';

    /** Path of the block the file belongs to, e.g. "0" or "0.children.1". */
    public string $block = '';

    /** Settings key the value is written to, e.g. "video". */
    public string $fieldKey = '';

    /** Upload kind: video | image (selects rules and directory). */
    public string $kind = AssetStorage::KIND_VIDEO;

    /** Currently stored path ("" when nothing is uploaded yet). */
    public string $current = '';

    /** TemporaryUploadedFile while the user is choosing a file. */
    public $upload = null;

    public function updatedUpload(): void
    {
        if (! $this->upload instanceof TemporaryUploadedFile) {
            return;
        }

        if (! $this->hasStoredTempCopy()) {
            // Livewire handed us a path it never wrote to disk — a file name
            // the filesystem refuses, or an upload PHP dropped. Validating it
            // would crash inside the size rule, so it is rejected with a
            // message instead.
            $this->reset('upload');
            $this->addError('upload', self::RECEIVE_FAILED);

            return;
        }

        $storage = app(AssetStorage::class);

        try {
            $this->validate(['upload' => $storage->rules($this->kind)]);
        } catch (ValidationException $exception) {
            // Drop the rejected temp file so picking a valid one next starts clean.
            $this->reset('upload');

            throw $exception;
        }

        $path = $storage->store($this->upload, $this->kind);

        if ($path === null) {
            $this->reset('upload');
            $this->addError('upload', self::STORE_FAILED);

            return;
        }

        $this->current = $path;
        $this->reset('upload');

        $this->dispatch('pb-field-set', block: $this->block, key: $this->fieldKey, value: $path);
    }

    /**
     * Is the temporary copy really on disk? Livewire names it after the
     * original file, and a name longer than the filesystem allows makes the
     * store fail silently — the path then points at the temp directory itself.
     */
    private function hasStoredTempCopy(): bool
    {
        try {
            $this->upload->getSize();
        } catch (FilesystemOperationFailed) {
            return false;
        }

        return true;
    }

    public function remove(): void
    {
        $this->dispatch('pb-field-set', block: $this->block, key: $this->fieldKey, value: '');
        $this->current = '';
    }

    public function render()
    {
        $url = app(AssetStorage::class)->url($this->current);

        return view('page-builder::livewire.upload-field', [
            'url' => $url,
            'accept' => match ($this->kind) {
                AssetStorage::KIND_IMAGE => 'image/*',
                AssetStorage::KIND_SUBTITLE => '.vtt,text/vtt',
                AssetStorage::KIND_AUDIO => 'audio/*',
                AssetStorage::KIND_MEDIA => 'image/*,video/*',
                default => 'video/*',
            },
        ]);
    }
}
