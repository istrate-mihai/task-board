<?php
// src/Application/TaskService.php
declare(strict_types=1);

namespace TaskBoard\Application;

use TaskBoard\Domain\Priority;
use TaskBoard\Domain\Task;
use TaskBoard\Domain\TaskNotFound;
use TaskBoard\Domain\TaskRepository;
use TaskBoard\Domain\TaskTitle;

final readonly class TaskService
{
	public function __construct(private TaskRepository $tasks) {}

	public function create(string $title, string $priority): Task
	{
		$task = new Task(null, new TaskTitle($title), Priority::from($priority));

		return $this->tasks->save($task);
	}

	public function complete(int $id): Task
	{
		$task = $this->tasks->find($id) ?? throw new TaskNotFound("Task {$id} not found.");

		return $this->tasks->save($task->complete());
	}

	/** @return list<Task> */
	public function list(?Priority $priority = null): array
	{
		$tasks = $this->tasks->all();

		if ($priority === null) {
			return $tasks;
		}

		return array_values(array_filter($tasks, static fn(Task $t): bool => $t->priority === $priority));
	}
}
