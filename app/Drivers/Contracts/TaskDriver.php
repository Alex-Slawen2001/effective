<?php
namespace App\Drivers\Contracts;
use Illuminate\Support\Collection;
interface TaskDriver
{
    /** @return array|object|null */
    public function find(int $id);
    /** @return Collection|array */
    public function all();
    /** @return array|object */
    public function create(array $data);
    /** @return array|object|null */
    public function update(int $id, array $data);
    public function delete(int $id): bool;
}
