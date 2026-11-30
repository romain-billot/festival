<?php

namespace App\Modules\Shared\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileService
{
    private string $disk;

    private string $backupDirectory;

    public function __construct(string $disk = 'public')
    {
        $this->disk = $disk;
        $this->backupDirectory = config('fileservice.backup_directory');
    }

    /**
     * Updates a file by deleting the old file (if it exists) and saving the new file.
     *
     * @param UploadedFile|null $newFile The new file to be saved. Null if no new file is provided.
     * @param string|null $oldFilePath The file path of the old file to be deleted. Null if no old file exists.
     * @param string $savePath The directory path where the new file should be saved.
     * @return string|null Returns the file path of the new file if successfully saved, or the old file path if no new file is provided.
     */
    public function updateFile(?UploadedFile $newFile, ?string $oldFilePath, string $savePath): ?string
    {
        if (!$newFile) {
            return $oldFilePath;
        }

        $this->deleteFile($oldFilePath);

        return $this->saveFile($newFile, $savePath);
    }

    /**
     * Deletes a file from the configured storage disk.
     *
     * @param string|null $path The file path to be deleted. Null if no file path is provided.
     * @return bool Returns true if the file was successfully deleted, or false if the path is null or the deletion fails.
     */
    public function deleteFile(?string $path): bool
    {
        if (!$path) {
            return false;
        }

        return Storage::disk($this->disk)->delete($path);
    }

    /**
     * Saves a given file to the specified path on the configured storage disk.
     *
     * @param UploadedFile $file The file instance to be saved.
     * @param string $path The directory path where the file should be stored.
     * @return string Returns the file path where the file was successfully stored.
     */
    public function saveFile(UploadedFile $file, string $path): string
    {
        return Storage::disk($this->disk)->put($path, $file);
    }

    /**
     * Creates a backup of the specified files by copying them to a backup directory.
     *
     * @param array<string|null> $filePaths The path of the file to be backed up.
     * @return array<string|null> Returns the files paths of the backup if successfully created, or an empty string if
     *                            the files do not exist or the files path are invalid.
     */
    public function backupFiles(array $filePaths): array
    {
        $backupPaths = [];
        foreach ($filePaths as $filePath) {
            $backupPaths[] = $this->backupFile($filePath);
        }

        return $backupPaths;
    }

    /**
     * Creates a backup of the specified file by copying it to a backup directory.
     *
     * @param string|null $filePath The path of the file to be backed up.
     * @return string Returns the file path of the backup if successfully created, or an empty string if the file does not exist or the file path is invalid.
     */
    public function backupFile(?string $filePath): string
    {
        if (!$filePath || !Storage::disk($this->disk)->exists($filePath)) {
            return '';
        }

        $backupPath = $this->convertToBackupPath($filePath);

        if (!Storage::disk($this->disk)->exists($this->backupDirectory)) {
            Storage::disk($this->disk)->makeDirectory($this->backupDirectory);
        }

        Storage::disk($this->disk)->copy($filePath, $backupPath);

        return $backupPath;
    }

    /**
     * Converts a file path to its corresponding backup path.
     *
     * @param string $filePath The original file path to be converted.
     * @return string Returns the backup file path.
     */
    protected function convertToBackupPath(string $filePath): string
    {
        return $this->backupDirectory . $filePath;
    }

    /**
     * Restores files from a backup location to them original location.
     *
     * @param array<string> $filePaths The file paths of the backup files to be restored.
     */
    public function restoreFiles(array $filePaths): void
    {
        foreach ($filePaths as $filePath) {
            $this->restoreFile($filePath);
        }
    }

    /**
     * Restores a file from a backup location to its original location.
     *
     * @param string $filePath The file path of the backup file to be restored.
     * @return bool Returns true if the file is successfully restored, or false if the backup file does not exist or the operation fails.
     */
    public function restoreFile(?string $filePath): bool
    {
        if (!$filePath) {
            return false;
        }

        $backupFilePath = $this->convertToBackupPath($filePath);
        if (!Storage::disk($this->disk)->exists($backupFilePath)) {
            return false;
        }

        return Storage::disk($this->disk)->move($backupFilePath, $filePath);
    }

    /**
     * Clears backup files by deleting them from the backup directory.
     *
     * @param array<string> $filePaths The file paths of the backup files to be deleted.
     */
    public function clearBackupFiles(array $filePaths): void
    {
        foreach ($filePaths as $filePath) {
            $this->clearBackupFile($filePath);
        }
    }

    /**
     * Clears a specific backup file by deleting it from the backup directory.
     *
     * @param string $filePath The file path of the backup file to be deleted.
     */
    public function clearBackupFile(?string $filePath): void
    {
        if (!$filePath) {
            return;
        }

        $backupFilePath = $this->convertToBackupPath($filePath);

        if (Storage::disk($this->disk)->exists($backupFilePath)) {
            Storage::disk($this->disk)->delete($backupFilePath);
        }
    }
}
