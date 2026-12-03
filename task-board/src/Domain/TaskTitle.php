<?php
// src/Domain/TaskTitle.php
declare(strict_types=1);

namespace TaskBoard\Domain;

final readonly class TaskTitle
{
	public function __construct(public string $value)
	{
		if (trim($value) === '' || mb_strlen($value) > 100) {
			throw new \InvalidArgumentException('Title must be 1-100 characters.');
		}
	}
}
