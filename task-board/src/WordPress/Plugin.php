<?php
// src/WordPress/Plugin.php
declare(strict_types=1);

namespace TaskBoard\WordPress;

use TaskBoard\Application\TaskService;

final class Plugin
{
	public static function boot(string $pluginFile): void
	{
		$tasks = new TaskService(new WpdbTaskRepository());

		add_action('rest_api_init', [new RestController($tasks), 'routes']);
		// add_shortcode('task_board', [new ShortCode($pluginFile), 'render']);
		// add_filter('wp_nav_menu_objects', [new RoleMenu(), 'filter']);	
	}
}
