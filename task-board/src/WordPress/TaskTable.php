<?php
// src/WordPress/TaskTable.php
declare(strict_types=1);

namespace TaskBoard\WordPress;

final class TaskTable
{
	public static function name(): string
	{
		global $wpdb;

		return $wpdb->prefix . 'tb_tasks';
	}

	public static function install(): void
	{
		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$table = self::name();

		$charset = $wpdb->get_charset_collate();

		dbDelta("CREATE TABLE {$table} (
	id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	title varchar(100) NOT NULL,
	priority varchar(10) NOT NULL,
	done tinyint(1) NOT NULL default 0,
	PRIMARY KEY (id),
	KEY done (done)
) {$charset};");
	}
}
