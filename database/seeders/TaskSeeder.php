<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Task;
class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        Task::insert([
            [
                'title' => 'Купить хлеб',
                'description' => 'Батон и цельнозерновой',
                'status' => 'pending',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Позвонить клиенту',
                'description' => 'Уточнить требования по проекту',
                'status' => 'in_progress',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Подготовить отчёт',
                'description' => 'Еженедельный отчёт по задачам',
                'status' => 'pending',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Оплатить счет',
                'description' => 'Коммунальные услуги за месяц',
                'status' => 'done',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Планирование спринта',
                'description' => 'Составить список задач на следующий спринт',
                'status' => 'pending',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
        if (class_exists(\Database\Factories\TaskFactory::class)) {
            Task::factory()->count(20)->create();
        }
    }
}
