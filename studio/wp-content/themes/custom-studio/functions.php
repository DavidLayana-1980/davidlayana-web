<?php
declare(strict_types=1);

add_action('init', function () {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
});

add_action('wp_enqueue_scripts', function () {
    $version = '3.2.0'; // Invalida toda la memoria en caché

    wp_enqueue_style(
        'studio-services',
        get_template_directory_uri() . '/assets/css/services.css',
        [],
        $version
    );

    wp_enqueue_script(
        'gsap',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
        [],
        '3.12.5',
        true
    );

    wp_enqueue_script(
        'gsap-scrolltrigger',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
        ['gsap'],
        '3.12.5',
        true
    );

    wp_enqueue_script(
        'lenis',
        'https://cdn.jsdelivr.net/npm/@studio-freight/lenis@1.0.42/dist/lenis.min.js',
        [],
        '1.0.42',
        true
    );

    wp_enqueue_script(
        'studio-main',
        get_template_directory_uri() . '/assets/js/main.js',
        ['gsap', 'gsap-scrolltrigger', 'lenis'],
        $version,
        true
    );

    wp_enqueue_style(
        'studio-blog',
        get_template_directory_uri() . '/assets/css/blog.css',
        ['studio-services'],
        $version
    );
});