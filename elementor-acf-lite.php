<?php
/**
 * Plugin Name: Elementor ACF Lite Widgets
 * Description: Elementor FreeでACFフィールドを表示するための簡易ウィジェット。
 * Version: 1.2.1
 * Author: イー・フロンティア・システムズ
 */

if (!defined('ABSPATH')) {
    exit;
}

final class Elementor_ACF_Lite_Widgets
{
    public function __construct()
    {
        add_action('plugins_loaded', [$this, 'init']);
    }

    public function init()
    {
        if (!did_action('elementor/loaded')) {
            add_action('admin_notices', [$this, 'notice_elementor_missing']);
            return;
        }

        if (!function_exists('get_field')) {
            add_action('admin_notices', [$this, 'notice_acf_missing']);
            return;
        }

        add_action('wp_enqueue_scripts', function() {
            wp_register_script(
                'acf-thumbnail-gallery',
                plugin_dir_url(__FILE__) . 'assets/acf-thumbnail-gallery.js',
                [],
                '1.0.0',
                true
            );

            wp_register_style(
                'acf-thumbnail-gallery',
                plugin_dir_url(__FILE__) . 'assets/acf-thumbnail-gallery.css',
                [],
                '1.0.0'
            );
        });

        add_action('elementor/editor/after_enqueue_styles', function() {
            wp_enqueue_style(
                'acf-thumbnail-gallery',
                plugin_dir_url(__FILE__) . 'assets/acf-thumbnail-gallery.css',
                [],
                '1.0.0'
            );
        });

        add_action('elementor/elements/categories_registered', [$this, 'register_category']);
        add_action('elementor/widgets/register', [$this, 'register_widgets']);
    }

    public function register_category($elements_manager)
    {
        $elements_manager->add_category(
            'acf-lite-widgets',
            [
                'title' => 'ACF Widgets',
                'icon'  => 'fa fa-plug',
            ]
        );
    }

    public function register_widgets($widgets_manager)
    {
        require_once __DIR__ . '/widgets/acf-field-widget.php';
        $widgets_manager->register(new \Elementor_ACF_Field_Widget());
        
        require_once __DIR__ . '/widgets/acf-thumbnail-gallery-widget.php';
        $widgets_manager->register(new \Elementor_ACF_Thumbnail_Gallery_Widget());
    }

    public function notice_elementor_missing()
    {
        echo '<div class="notice notice-warning"><p>Elementor ACF Lite Widgets requires Elementor.</p></div>';
    }

    public function notice_acf_missing()
    {
        echo '<div class="notice notice-warning"><p>Elementor ACF Lite Widgets requires Advanced Custom Fields.</p></div>';
    }
}

new Elementor_ACF_Lite_Widgets();
