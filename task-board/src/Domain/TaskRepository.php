<?php
// src/Domain/TaskRepository.php
declare(strict_types=1);

namespace TaskBoard\Domain;

interface TaskRepository
{
	public function find(int $id): ?Task;

	 /** Inserts when the id is null, updates otherwise. Returns the task with its id. */
	public function save(Task $task): Task;

	/** @return list<Task> */
	public function all(): array;
}
