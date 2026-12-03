<?php
// src/WordPress/WpdbTaskRepository.php
declare(strict_types=1);

namespace TaskBoard\WordPress;

use TaskBoard\Domain\Priority;
use TaskBoard\Domain\Task;
use TaskBoard\Domain\TaskRepository;
use TaskBoard\Domain\TaskTitle;

final class WpdbTaskRepository implements TaskRepository
{
	private const CACHE_KEY = 'task_board_all';

	public function find(int $id): ?Task
	{
		global $wpdb;

		$table = TaskTable::name();
		$row = $wpdb->get_row(
			$wpdb->prepare("SELECT id, title, priority, done FROM {$table} WHERE id = %d", $id),
			ARRAY_A
		);

		return $row === null ? null : $this->toTask($row);
	}

	public function save(Task $task): Task
	{
		global $wpdb;

		$data = [
			'title' 	=> $task->title->value,
			'priority' 	=> $task->priority->value,
			'done' 		=> (int) $task->done
		];
		$formats = ['%s', '%s', '%d'];

		if ($task->id === null) {
			$wpdb->insert(TaskTable::name(), $data, $formats);
			$task = $task->withId((int) $wpdb->insert_id);
		}
		else {
			$wpdb->update(TaskTable::name(), $data, ['id' => $task->id], $formats, ['%d']);
		}

		delete_transient(self::CACHE_KEY);

		return $task;
	}

	public function all(): array
	{
		$rows = get_transient(self::CACHE_KEY);
		if ($rows === false) {
			global $wpdb;

			$table = TaskTable::name();
			$rows = $wpdb->get_results("SELECT id, title, priority, done FROM {$table} ORDER BY id DESC", ARRAY_A);
			set_transient(self::CACHE_KEY, $rows, HOUR_IN_SECONDS);
		}

		return array_map([$this, 'toTask'], $rows);
	}

	/** @param array<string, string|int> $row */
	private function toTask(array $row): Task
	{
		return new Task(
			(int) $row['id'],
			new TaskTitle((string) $row['title']),
			Priority::from((string) $row['priority']),
			(bool) $row['done'],
		);
	}
}
