<?php

namespace App\Traits;

use Illuminate\Support\Facades\File;
use Illuminate\Http\UploadedFile;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Str;

trait FileService
{
    protected function getImageManager()
    {
        return new ImageManager(new Driver());
    }

    public function uploadFile($folder = 'uploads', $resize = false)
    {
        $uploadedFiles = collect(request()->file())->first();

        if (empty($uploadedFiles)) {
            return null;
        }
        $folder = trim($folder, '/');
        $uploadPath = public_path($folder);

        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $manager = $this->getImageManager();

        $files = is_array($uploadedFiles) || $uploadedFiles instanceof \Illuminate\Support\Collection
            ? $uploadedFiles
            : [$uploadedFiles];

        $results = [];

        foreach ($files as $file) {
            if (!$file instanceof UploadedFile || !$file->isValid()) {
                continue;
            }

            $ext = strtolower($file->getClientOriginalExtension());
            $filename = md5(microtime() . $file->getClientOriginalName());
            $originalName = "$filename.$ext";

            $file->move($uploadPath, $originalName);
            $fullPath = "$folder/$originalName";
            $originalPath = public_path($fullPath);

            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']);
            var_dump($isImage);
            $isVideo = in_array($ext, ['mp4', 'avi', 'mov', 'mkv', 'webm']);
            $isDocument = in_array($ext, ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv', 'txt', 'zip', 'rar']);
            if ($isVideo) {
                $results[] = [
                    'type' => 'video',
                    'original' => $fullPath,
                ];
            } elseif ($isImage) {
                $sizes = [
                    'thumbnail' => [150, 100],
                    'mobile' => [480, 320],
                    'tablet' => [768, 512],
                    'desktop' => [1280, 720],
                ];

                $paths = [];

                if ($resize) {
                    foreach ($sizes as $key => [$width, $height]) {
                        $resizedName = "{$filename}_{$key}.{$ext}";
                        $resizedPath = public_path("$folder/$resizedName");

                        $image = $manager->read($originalPath)->resize($width, $height);
                        $image->text('© your company', $width - 130, $height - 20, function ($font) {
                            $font->size(20);
                            $font->color('rgba(255, 255, 255, 0.6)');
                            $font->align('right');
                            $font->valign('bottom');
                        });

                        $image->save($resizedPath);
                        $paths[$key] = "$folder/$resizedName";
                    }
                } else {
                    foreach ($sizes as $key => [$width, $height]) {
                        $resizedName = "{$filename}_{$key}.{$ext}";
                        $resizedPath = public_path("$folder/$resizedName");
                        File::copy($originalPath, $resizedPath);
                        $paths[$key] = "$folder/$resizedName";
                    }

                }
                $paths['type'] = 'image';
                $paths['original'] = $fullPath;
                $results[] = $paths;
            } elseif ($isDocument) {
                $docType = $ext === 'pdf' ? 'pdf' : 'file';
                $paths = [
                    'type' => $docType,
                    'original' => $fullPath,
                    'path' => $fullPath,
                ];
                $results[] = $paths;
            } else {
                $paths = [
                    'type' => 'file',
                    'original' => $fullPath,
                    'path' => $fullPath,
                ];
                $results[] = $paths;
            }
        }

        return count($results) === 1 ? $results[0] : $results;
    }

    public function deleteFile($imagePaths)
    {
        if (is_array($imagePaths)) {
            foreach ($imagePaths as $path) {
                if (is_array($path)) {
                    $this->deleteFile($path);
                    continue;
                }
                $filePath = public_path(parse_url($path, PHP_URL_PATH));
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
            }
        }
    }

    public function deleteImagesFromHtml($htmlContent)
    {
        $httpPrefix = request()->isSecure() ? 'https:' : 'http:';
        $imageUrls = [];

        $parts = explode('src="', $htmlContent);
        foreach ($parts as $part) {
            preg_match('/' . preg_quote($httpPrefix . '//', '/') . '[^"\']+/', $part, $matches);
            if (!empty($matches[0])) {
                $imageUrls[] = $matches[0];
            }
        }

        foreach ($imageUrls as $url) {
            $imagePath = parse_url($url, PHP_URL_PATH);
            $absolutePath = public_path($imagePath);
            if (file_exists($absolutePath)) {
                @unlink($absolutePath);
            }
        }
    }
}
