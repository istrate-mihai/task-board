<?php
// src/Domain/Task.php

declare(strict_types=1);

namespace TaskBoard\Domain;

final readonly class Task
{
	public function __construct(
		public ?int $id,
		public TaskTitle $title,
		public Priority $priority,
		public bool $done = false,
	) {}

	public function complete(): self
	{
		if ($this->done) {
			throw new TaskAlreadyDone("Task {$this->id} is already done.");
		}

		return new self($this->id, $this->title, $this->priority, true);
	}

	public function withId(int $id): self
	{
		return new self($id, $this->title, $this->priority, $this->done);
	}
}
