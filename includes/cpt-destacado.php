<?php


/* =========================================================
   3. DESTACADOS
   ========================================================= */


if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function serin_register_destacados_cpt() {
    if (post_type_exists('destacado')) return;

    $labels = array(
        'name' => 'Destacados',
        'singular_name' => 'Destacado',
        'menu_name' => 'Destacados',
        'add_new' => 'Agregar Nuevo',
        'add_new_item' => 'Agregar Nuevo Destacado',
        'edit_item' => 'Editar Destacado',
        'new_item' => 'Nuevo Destacado',
        'view_item' => 'Ver Destacado',
        'search_items' => 'Buscar Destacados',
        'not_found' => 'No se encontraron Destacados',
        'not_found_in_trash' => 'No hay Destacados en la papelera'
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'exclude_from_search' => true,
        'publicly_queryable' => false,
        'show_in_menu' => 'Serin',
        'menu_icon' => 'dashicons-align-left',
        'supports' => array('title', 'editor', 'thumbnail'),
        'has_archive' => false,
        'show_in_rest' => true
    );

    register_post_type('destacado', $args);
}
add_action('init', 'serin_register_destacados_cpt', 20);

// Metaboxes para Destacados
function serin_destacado_metabox() {
    add_meta_box('serin_destacado_options', 'Opciones del Destacado', 'serin_destacado_metabox_cb', 'destacado', 'normal', 'high');
}
add_action('add_meta_boxes', 'serin_destacado_metabox');

function serin_destacado_metabox_cb($post) {
    wp_nonce_field('serin_destacado_nonce', 'serin_destacado_nonce');
    $url = get_post_meta($post->ID, '_destacado_url', true);
    $text = get_post_meta($post->ID, '_destacado_button_text', true);
    $order = get_post_meta($post->ID, '_destacado_order', true);
    $featured = get_post_meta($post->ID, '_destacado_featured', true);
    ?>
    <p><label><strong>URL del Enlace:</strong></label>
    <input type="url" name="destacado_url" value="<?php echo esc_attr($url); ?>" class="widefat" placeholder="https://ejemplo.com"></p>
    <p><label><strong>Texto del Botón:</strong></label>
    <input type="text" name="destacado_button_text" value="<?php echo esc_attr($text ?: 'Ver más'); ?>" class="widefat"></p>
    <p><label><strong>Orden:</strong></label>
    <input type="number" name="destacado_order" value="<?php echo esc_attr($order ?: 0); ?>" style="width:100px;"></p>
    <p><label><input type="checkbox" name="destacado_featured" value="1" <?php checked($featured, '1'); ?>> Marcar como destacado</label></p>
    <?php
}

function serin_save_destacado_meta($post_id) {
    if (!isset($_POST['serin_destacado_nonce']) || !wp_verify_nonce($_POST['serin_destacado_nonce'], 'serin_destacado_nonce')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    $fields = array(
        'destacado_url' => '_destacado_url',
        'destacado_button_text' => '_destacado_button_text',
        'destacado_order' => '_destacado_order',
        'destacado_featured' => '_destacado_featured'
    );

    foreach ($fields as $input => $meta_key) {
        if (isset($_POST[$input])) {
            $value = sanitize_text_field($_POST[$input]);
            update_post_meta($post_id, $meta_key, $value);
        } else {
            delete_post_meta($post_id, $meta_key);
        }
    }
}
add_action('save_post_destacado', 'serin_save_destacado_meta');
