<?php

function allan_theme_styles() {
    wp_enqueue_style('allan-style', get_stylesheet_uri());
}

add_action('wp_enqueue_scripts', 'allan_theme_styles');