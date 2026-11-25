<?php

function moshuset_setup() {
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
}

add_action('after_setup_theme', 'moshuset_setup');

function moshuset_enqueue_styles() {
    wp_enqueue_style(
        'moshuset-tailwind',
        get_template_directory_uri() . '/output.css',
        array(),
        filemtime(get_template_directory() . '/output.css')
    );
}

add_action('wp_enqueue_scripts', 'moshuset_enqueue_styles');

function moshuset_enqueue_scripts() {
    wp_enqueue_script(
        'moshuset-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        filemtime(get_template_directory() . '/assets/js/main.js'),
        true
    );
}

add_action('wp_enqueue_scripts', 'moshuset_enqueue_scripts');