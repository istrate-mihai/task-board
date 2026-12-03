<?php
/**
 * Plugin Name:			TaskBoard
 * Description:			Tasks with a REST API, an Angular front end and a role-aware menu
 * Version:				0.1.0
 * Requires:			6.5
 * Requires at least:	8.3
 * Requires PHP:		8.3
 * Author:				Istrate Mihai
 * License:				GPL-2.0-or-later
 * Text Domain:			task-board
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

require_once __DIR__ . 'vendor/autoload.php';
 