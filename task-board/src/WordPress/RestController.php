<?php
// src/WordPress/RestController.php
declare(strict_types=1);

namespace TaskBoard\WordPress;

use TaskBoard\Application\TaskService;
use TaskBoard\Domain\Priority;
use TaskBoard\Domain\Task;
use TaskBoard\Domain\TaskAlreadyDone;
use TaskBoard\Domain\TaskNotFound;

use WP_Error;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

final class RestController
{
	private const NAMESPACE = 'task-board/v1';
	public function __construct(private readonly TaskService $tasks)
	{
	}

	public function routes(): void
	{
		$priorities = array_column(Priority::cases(), 'value');

		register_rest_route(self::NAMESPACE, '/tasks', [
			[
				'methods' 				=> WP_REST_Server::READABLE,
				'callback'				=> [$this, 'list'],
				'permission_callback'	=> static fn(): bool => current_user_can('read'),
				'args'					=> [
					'priority'	=> ['type' => 'string', 'enum' => $priorities],
				],
			],
			[
				'methods'				=> WP_REST_Server::CREATABLE,
				'callback'				=> [$this, 'create'],
				'permission_callback'	=> static fn(): bool => current_user_can('edit_posts'),
				'args'					=> [
					'title'		=> ['type' => 'string', 'required' => true, 'sanitize_callback' => 'sanitize_text_field'],
					'priority'	=> ['type' => 'string', 'enum' => $priorities, 'default' => 'low'],
				],
			],
		]);


		register_rest_route(self::NAMESPACE, '/tasks/(?P<id>\d+)/complete', [
			'methods'				=> WP_REST_Server::CREATABLE,
			'callback'				=> [$this, 'complete'],
			'permission_callback'	=> static fn(): bool => current_user_can('edit_posts'),
			'args'					=> ['id' => ['type' => 'integer', 'minimum' => 1]],
		]);
	}

	public function list(WP_REST_Request $request): WP_REST_Response
	{
		$priority = Priority::tryFrom((string) $request['priority']);

		return new WP_REST_Response(array_map([$this, 'toArray'], $this->tasks->list($priority)));
	}

	public function create(WP_REST_Request $request): WP_REST_Response|WP_Error
	{
		try {
			$task = $this->tasks->create((string) $request['title'], (string) $request['priority']);
		}
		catch(\InvalidArgumentException | \ValueError $e) {
			return new WP_Error('tb_invalid', $e->getMessage(), ['status' => 400]);
		}

		return new WP_REST_Response($this->toArray($task), 201);
	}

	public function complete(WP_REST_Request $request): WP_REST_Response|WP_Error
	{
		try {
			$task = $this->tasks->complete((int) $request['id']);
		}
		catch (TaskNotFound $e) {
			return new WP_Error('tb_not_found', $e->getMessage(), ['status' => 404]);
		}
		catch (TaskAlreadyDone $e) {
			return new WP_Error('tb_already-done', $e->getMessage(), ['status' => 409]);
		}

		do_action('task_board_completed', $task);

		return new WP_REST_Response($this->toArray($task));
	}

	//** @return array{id: int|null, title: string, priority: string, done: bool} */
	private function toArray(Task $task): array
	{
		return [
			'id' 		=> $task->id,
			'title' 	=> $task->title->value,
			'priority' 	=> $task->priority,
			'done' 		=> $task->done,
		];
	}
}
