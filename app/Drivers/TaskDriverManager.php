<?php
namespace App\Drivers;
use App\Drivers\Contracts\TaskDriver;
use Illuminate\Support\Arr;
use InvalidArgumentException;
class TaskDriverManager
{
    protected TaskDriver $driver;
    public function __construct()
    {
        $this->driver = $this->resolveDriver(config('tasks.driver', 'eloquent'));
    }
    public function driver(?string $name = null): TaskDriver
    {
        if ($name === null) {
            return $this->driver;
        }
        return $this->resolveDriver($name);
    }
    protected function resolveDriver(string $name): TaskDriver
    {
        $map = config('tasks.drivers', []);
        $class = Arr::get($map, $name);
        if (!$class || !class_exists($class)) {
            throw new InvalidArgumentException("Unknown tasks driver: {$name}");
        }
        $driver = app($class);
        if (!$driver instanceof TaskDriver) {
            throw new InvalidArgumentException("Driver {$class} must implement ".TaskDriver::class);
        }
        return $driver;
    }
}
