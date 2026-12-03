<?php
// tests/TaskServiceTest.php
declare(strict_types=1);

namespace TaskBoard\Tests;

use PHPUnit\Framework\TestCase;

use TaskBoard\Application\TaskService;
use TaskBoard\Domain\Priority;
use TaskBoard\Domain\TaskAlreadyDone;
use TaskBoard\Domain\TaskNotFound;

final class TaskServiceTest extends TestCase
{
	private TaskService $service;

	protected function setUp(): void
	{
		$this->service = new TaskService(new InMemoryTaskRepository()); 
	}

	public function testCrateGivesTheTaskAndId(): void
	{
		$task = $this->service->create('Write tests', 'high');

		$this->assertSame(1, $task->id);
		$this->assertFalse($task->done);
	}

	public function testCompleteMarksThetaskDone(): void
	{
		$task = $this->service->create('Write tests', 'low');

		$this->assertTrue($this->service->complete($task->id)->done);
	}

	public function testCannotCompleteTwice(): void
	{
		$this->expectException(TaskAlreadyDone::class);

		$task = $this->service->create('Write tests', 'low');
		$this->service->complete($task->id);
		$this->service->complete($task->id);
	}

	public function testCompletingAnUnknownTaskThrows(): void
	{
		$this->expectException(TaskNotFound::class);

		$this->service->complete(99);
	}

	public function testEmptyTitleIsRejected(): void
	{
		$this->expectException(\InvalidArgumentException::class);

		$this->service->create('  ', 'low');
	}

	public function testListFiltersByPriority(): void
	{
		$this->service->create('Write tests', 'high');
		$this->service->create('Write README', 'low');

		$high = $this->service->list(Priority::High);
		$this->assertCount(1, $high);
		$this->assertSame('Write tests', $high[0]->title->value);
	}
}
