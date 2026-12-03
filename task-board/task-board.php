<?php
/**
 * Plugin Name:			TaskBoard
 * Description:			Tasks with a REST API, an Angular front end and a role-aware menu
 * Version:				0.1.0
 * Requires at least:	6.5
 * Requires PHP:		8.3
 * Author:				Istrate Mihai
 * License:				GPL-2.0-or-later
 * Text Domain:			task-board
 */

declare(strict_types=1);

namespace TaskBoard;

use TaskBoard\WordPress\Plugin;
use TaskBoard\WordPress\TaskTable;

if (!defined('ABSPATH')) {
	exit;
}

require_once __DIR__ . '/vendor/autoload.php';

register_activation_hook(__FILE__, [TaskTable::class, 'install']);
add_action('plugins_loaded', static function(): void {
	Plugin::boot(__FILE__);
});
