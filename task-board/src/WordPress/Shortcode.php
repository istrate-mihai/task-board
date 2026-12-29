<?php
// src/WordPress/Shortcode.php
declare(strict_types=1);

namespace TaskBoard\WordPress;

final class Shortcode
{
    public function __construct(private readonly string $pluginFile)
    {
    }

    public function render(): string
    {
        if (!is_user_logged_in()) {
            return '<p>' . esc_html__('Please log in to see your tasks.', 'task-board') . '</p>';
        }

        wp_enqueue_script_module('task-board-app', plugins_url('assets/app/browser/main.js', $this->pluginFile));

        $config = wp_json_encode(['nonce' => wp_create_nonce('wp_rest')]);

        return wp_get_inline_script_tag("window.taskBoard = {$config};") . '<app-root></app-root>';
    }
}
