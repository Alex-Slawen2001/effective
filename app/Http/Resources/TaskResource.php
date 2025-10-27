<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
class TaskResource extends JsonResource
{
    public function toArray($request): array
    {
        // Поддержка и моделей, и массивов (для file-драйвера)
        $data = $this->resource;
        $id = data_get($data, 'id');
        $title = data_get($data, 'title');
        $description = data_get($data, 'description');
        $status = data_get($data, 'status');
        $createdAt = data_get($data, 'created_at');
        $updatedAt = data_get($data, 'updated_at');
        return [
            'id' => $id !== null ? (int) $id : null,
            'title' => $title,
            'description' => $description,
            'status' => $status,
            'created_at' => $createdAt ? (string)$createdAt : null,
            'updated_at' => $updatedAt ? (string)$updatedAt : null,
        ];
    }
}
