<?php


/* =========================================================
   2. SLIDES
   ========================================================= */


if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


function serin_register_slides_cpt() {
    if (post_type_exists('slide')) return;

    $labels = array(
        'name' => 'Slides',
        'singular_name' => 'Slide',
        'menu_name' => 'Slides',
        'add_new' => 'Agregar Nuevo',
        'add_new_item' => 'Agregar Nuevo Slide',
        'edit_item' => 'Editar Slide',
        'new_item' => 'Nuevo Slide',
        'view_item' => 'Ver Slide',
        'search_items' => 'Buscar Slides',
        'not_found' => 'No se encontraron slides',
        'not_found_in_trash' => 'No hay slides en la papelera'
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'exclude_from_search' => true,
        'publicly_queryable' => false,
        'show_in_menu' => 'Serin',
        'menu_icon' => 'dashicons-images-alt2',
        'supports' => array('title', 'editor', 'thumbnail'),
        'has_archive' => false,
        'show_in_rest' => true
    );

    register_post_type('slide', $args);
}
add_action('init', 'serin_register_slides_cpt', 20);

// Metaboxes para Slides
function serin_slide_metabox() {
    add_meta_box('serin_slide_options', 'Opciones del Slide', 'serin_slide_metabox_cb', 'slide', 'normal', 'high');
}
add_action('add_meta_boxes', 'serin_slide_metabox');

function serin_slide_metabox_cb($post) {
    wp_nonce_field('serin_slide_nonce', 'serin_slide_nonce');
    $url = get_post_meta($post->ID, '_slide_url', true);
    $text = get_post_meta($post->ID, '_slide_button_text', true);
    $order = get_post_meta($post->ID, '_slide_order', true);
    ?>
    <p><label><strong>URL del botón:</strong></label>
    <input type="url" name="slide_url" value="<?php echo esc_attr($url); ?>" class="widefat" placeholder="https://ejemplo.com"></p>
    <p><label><strong>Texto del botón:</strong></label>
    <input type="text" name="slide_button_text" value="<?php echo esc_attr($text ?: 'Ver más'); ?>" class="widefat"></p>
    <p><label><strong>Orden:</strong></label>
    <input type="number" name="slide_order" value="<?php echo esc_attr($order ?: 0); ?>" style="width:100px;"></p>
    <?php
}

function serin_save_slide_meta($post_id) {
    if (!isset($_POST['serin_slide_nonce']) || !wp_verify_nonce($_POST['serin_slide_nonce'], 'serin_slide_nonce')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    $fields = array(
        'slide_url' => '_slide_url',
        'slide_button_text' => '_slide_button_text',
        'slide_order' => '_slide_order'
    );

    foreach ($fields as $input => $meta_key) {
        if (isset($_POST[$input])) {
            update_post_meta($post_id, $meta_key, sanitize_text_field($_POST[$input]));
        }
    }
}
add_action('save_post_slide', 'serin_save_slide_meta');