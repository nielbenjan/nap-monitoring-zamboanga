<?php

namespace App\Support;

use ErrorException;
use Illuminate\Filesystem\Filesystem;
use RuntimeException;

class WindowsSafeFilesystem extends Filesystem
{
    /**
     * Replaces a file and ignores a concurrent Windows rename only when its content is already current.
     *
     * @param  string  $path
     * @param  string  $content
     * @param  int|null  $mode
     *
     * @throws ErrorException
     * @throws RuntimeException
     */
    public function replace($path, $content, $mode = null): void
    {
        if (DIRECTORY_SEPARATOR !== '\\') {
            parent::replace($path, $content, $mode);

            return;
        }

        clearstatcache(true, $path);

        $path = realpath($path) ?: $path;
        $temporaryPath = tempnam(dirname($path), basename($path));

        if ($temporaryPath === false) {
            throw new RuntimeException("Unable to create a temporary file for [{$path}].");
        }

        try {
            if (! is_null($mode)) {
                @chmod($temporaryPath, $mode);
            } else {
                @chmod($temporaryPath, 0777 - umask());
            }

            if (file_put_contents($temporaryPath, $content) === false) {
                throw new RuntimeException("Unable to write the temporary file for [{$path}].");
            }

            $renameException = null;

            try {
                $renamed = rename($temporaryPath, $path);
            } catch (ErrorException $exception) {
                $renamed = false;
                $renameException = $exception;
            }

            if ($renamed) {
                return;
            }

            clearstatcache(true, $path);

            $currentHash = is_file($path) ? hash_file('xxh128', $path) : false;

            if (is_string($currentHash) && hash_equals(hash('xxh128', $content), $currentHash)) {
                return;
            }

            if ($renameException instanceof ErrorException) {
                throw $renameException;
            }

            throw new RuntimeException("Unable to replace file [{$path}].");
        } finally {
            if (is_file($temporaryPath)) {
                @unlink($temporaryPath);
            }
        }
    }
}
