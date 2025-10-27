<?php
namespace App\Http\Controllers\Api;
use App\Drivers\TaskDriverManager;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use Illuminate\Http\JsonResponse;
class TaskController extends Controller
{
    protected $driver;
    public function __construct(TaskDriverManager $manager)
    {
        $this->driver = $manager->driver();
    }
    public function index()
    {
        $items = $this->driver->all();
        return TaskResource::collection($items);
    }
    public function show(int $id): JsonResponse|TaskResource
    {
        $task = $this->driver->find($id);
        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }
        return new TaskResource($task);
    }
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $payload = $request->validated();
        if (empty($payload['status'])) {
            $payload['status'] = 'pending';
        }
        $created = $this->driver->create($payload);
        return (new TaskResource($created))
            ->response()
            ->setStatusCode(201);
    }
    public function update(UpdateTaskRequest $request, int $id): JsonResponse|TaskResource
    {
        $payload = $request->validated();
        $updated = $this->driver->update($id, $payload);
        if (!$updated) {
            return response()->json(['message' => 'Task not found'], 404);
        }
        return new TaskResource($updated);
    }
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->driver->delete($id);
        if (!$deleted) {
            return response()->json(['message' => 'Task not found'], 404);
        }
        return response()->json(null, 204);
    }
    public function getStore() {
        return view('forms.formStore');
    }
}

