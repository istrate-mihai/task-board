<?php
// tests/InMemoryTaskRepository.php
declare(strict_types=1);

namespace TaskBoard\Tests;

use TaskBoard\Domain\Task;
use TaskBoard\Domain\TaskRepository;

final class InMemoryTaskRepository implements TaskRepository
{
	/**@var array<int, Task> */
	private array $tasks = [];
	private int $nextId = 1;
	
	public function find(int $id): ?Task
	{
		return $this->tasks[$id] ?? null;
	}

	public function save(Task $task): Task
	{
		if ($task->id === null) {
			$task = $task->withId($this->nextId++);
		}

		$this->tasks[$task->id] = $task;
		
		return $task;
	}

	public function all(): array
	{
		return array_values($this->tasks);
	}
} 
