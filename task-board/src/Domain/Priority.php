<?php
// src/Domain/Priority.php
declare(strict_types=1);

namespace TaskBoard\Domain;

enum Priority: string
{
	case Low = 'low';
	case High = 'high';
}
