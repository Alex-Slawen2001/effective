<?php
namespace App\Drivers;
use App\Drivers\Contracts\TaskDriver;
use App\Models\Task;
use Illuminate\Support\Collection;
class EloquentTaskDriver implements TaskDriver
{
    public function find(int $id)
    {
        return Task::find($id);
    }
    public function all(): Collection
    {
        return Task::orderByDesc('created_at')->get();
    }
    public function create(array $data)
    {
        // Значение по умолчанию для статуса
        if (empty($data['status'])) {
            $data['status'] = 'pending';
        }
        return Task::create($data);
    }
    public function update(int $id, array $data)
    {
        $task = Task::find($id);
        if (!$task) {
            return null;
        }
        $task->fill($data);
        $task->save();
        return $task;
    }
    public function delete(int $id): bool
    {
        $task = Task::find($id);
        if (!$task) {
            return false;
        }
        return (bool) $task->delete();
    }
}
