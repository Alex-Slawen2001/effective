<?php
namespace App\Drivers;
use App\Drivers\Contracts\TaskDriver;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
class FileTaskDriver implements TaskDriver
{
    protected string $path;
    public function __construct()
    {
        $this->path = config('tasks.file.path', storage_path('app/tasks.json'));
        $this->ensureFile();
    }
    protected function ensureFile(): void
    {
        $dir = dirname($this->path);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        if (!file_exists($this->path)) {
            File::put($this->path, json_encode(['auto_increment' => 1, 'items' => []], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
    }
    protected function read(): array
    {
        $raw = File::get($this->path);
        $data = json_decode($raw, true) ?: [];
        $data['auto_increment'] = $data['auto_increment'] ?? 1;
        $data['items'] = $data['items'] ?? [];
        return $data;
    }
    protected function write(array $data): void
    {
        File::put($this->path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    public function find(int $id)
    {
        $data = $this->read();
        foreach ($data['items'] as $item) {
            if ((int)$item['id'] === $id) {
                return $item;
            }
        }
        return null;
    }
    public function all(): Collection
    {
        $data = $this->read();
        $items = collect($data['items'])
            ->sortByDesc('created_at')
            ->values();
        return $items;
    }
    public function create(array $payload)
    {
        $data = $this->read();
        $id = (int) $data['auto_increment'];
        $now = now()->toDateTimeString();
        $statuses = config('tasks.statuses', ['pending', 'in_progress', 'done']);
        $status = Arr::get($payload, 'status', 'pending');
        if (!in_array($status, $statuses, true)) {
            $status = 'pending';
        }
        $item = [
            'id' => $id,
            'title' => (string) Arr::get($payload, 'title'),
            'description' => Arr::get($payload, 'description'),
            'status' => $status,
            'created_at' => $now,
            'updated_at' => $now,
        ];
        $data['items'][] = $item;
        $data['auto_increment'] = $id + 1;
        $this->write($data);
        return $item;
    }
    public function update(int $id, array $payload)
    {
        $data = $this->read();
        $found = false;
        foreach ($data['items'] as &$item) {
            if ((int)$item['id'] === $id) {
                if (array_key_exists('title', $payload)) {
                    $item['title'] = (string) $payload['title'];
                }
                if (array_key_exists('description', $payload)) {
                    $item['description'] = $payload['description'];
                }
                if (array_key_exists('status', $payload)) {
                    $statuses = config('tasks.statuses', ['pending', 'in_progress', 'done']);
                    if (in_array($payload['status'], $statuses, true)) {
                        $item['status'] = $payload['status'];
                    }
                }
                $item['updated_at'] = now()->toDateTimeString();
                $found = true;
                break;
            }
        }
        unset($item);
        if (!$found) {
            return null;
        }
        $this->write($data);
        foreach ($data['items'] as $it) {
            if ((int)$it['id'] === $id) {
                return $it;
            }
        }
        return null;
    }
    public function delete(int $id): bool
    {
        $data = $this->read();
        $initialCount = count($data['items']);
        $data['items'] = array_values(array_filter($data['items'], function ($item) use ($id) {
            return (int)$item['id'] !== $id;
        }));
        $this->write($data);
        return count($data['items']) < $initialCount;
    }
}
