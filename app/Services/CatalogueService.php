<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Throwable;

class CatalogueService
{
    public function __construct(private CloudinaryService $images) {}

    public function save(Model $record, array $data, ?UploadedFile $image): bool
    {
        $oldImage = $record->image_public_id;
        $removeImage = (bool) ($data['remove_image'] ?? false);
        unset($data['image'], $data['remove_image']);
        $uploaded = $image ? $this->images->upload($image) : null;

        if ($uploaded) {
            $data = array_merge($data, $uploaded);
        } elseif ($removeImage) {
            $data['image_url'] = null;
            $data['image_public_id'] = null;
        }

        try {
            $record->fill($data)->save();
        } catch (Throwable $exception) {
            if ($uploaded) {
                $this->images->delete($uploaded['image_public_id']);
            }
            throw $exception;
        }

        return ($uploaded || $removeImage) ? $this->images->delete($oldImage) : true;
    }

    public function delete(Model $record): bool
    {
        $publicId = $record->image_public_id;
        $record->delete();

        return $this->images->delete($publicId);
    }
}
