<?php


/* =========================================================
   1. TARJETAS INFORMATIVAS
   ========================================================= */

   
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
function serin_register_tarjetas_cpt() {
    if (post_type_exists('tarjeta_informativa')) return;

    register_post_type('tarjeta_informativa', array(
        'labels' => array(
            'name' => __('Tarjetas Informativas', 'serin'),
            'singular_name' => __('Tarjeta Informativa', 'serin')
        ),
        'public' => true,
        'has_archive' => false,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-index-card',
        'show_in_rest' => true,
        'show_in_menu' => 'Serin',
    ));
}
add_action('init', 'serin_register_tarjetas_cpt', 20);

// Metaboxes
function serin_add_tarjetas_metaboxes() {
    add_meta_box('tarjeta_icono', 'Icono de la Tarjeta', 'serin_tarjeta_icono_cb', 'tarjeta_informativa', 'normal', 'high');
    add_meta_box('tarjeta_enlace', 'Enlace de la Tarjeta', 'serin_tarjeta_enlace_cb', 'tarjeta_informativa', 'normal', 'high');
}
add_action('add_meta_boxes', 'serin_add_tarjetas_metaboxes');

function serin_tarjeta_icono_cb($post) {
    $icono = get_post_meta($post->ID, '_tarjeta_icono', true);
    echo '<input type="text" name="tarjeta_icono" value="' . esc_attr($icono) . '" class="widefat" placeholder="fas fa-graduation-cap">';
    echo '<p class="description">Ingresa la clase de FontAwesome para el icono (ej: fas fa-graduation-cap)</p>';
}

function serin_tarjeta_enlace_cb($post) {
    $enlace = get_post_meta($post->ID, '_tarjeta_enlace', true);
    $texto = get_post_meta($post->ID, '_tarjeta_texto_enlace', true);

    echo '<p><label for="tarjeta_enlace"><strong>URL del Enlace:</strong></label>';
    echo '<input type="url" name="tarjeta_enlace" value="' . esc_url($enlace) . '" class="widefat" placeholder="https://ejemplo.com/pagina"></p>';
    echo '<p><label for="tarjeta_texto_enlace"><strong>Texto del Enlace (opcional):</strong></label>';
    echo '<input type="text" name="tarjeta_texto_enlace" value="' . esc_attr($texto) . '" class="widefat" placeholder="Ver más información"></p>';
}

function serin_guardar_tarjeta_meta($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $fields = array(
        'tarjeta_icono' => '_tarjeta_icono',
        'tarjeta_enlace' => '_tarjeta_enlace',
        'tarjeta_texto_enlace' => '_tarjeta_texto_enlace'
    );

    foreach ($fields as $input => $meta_key) {
        if (isset($_POST[$input])) {
            $value = sanitize_text_field($_POST[$input]);
            update_post_meta($post_id, $meta_key, $value);
        }
    }
}
add_action('save_post_tarjeta_informativa', 'serin_guardar_tarjeta_meta');

// Shortcode
function serin_shortcode_tarjetas() {
    $query = new WP_Query(array('post_type' => 'tarjeta_informativa', 'posts_per_page' => -1, 'order' => 'ASC'));
    $html = '<section class="cards-container">';

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $icon = get_post_meta(get_the_ID(), '_tarjeta_icono', true);
            $link = get_post_meta(get_the_ID(), '_tarjeta_enlace', true);
            $text = get_post_meta(get_the_ID(), '_tarjeta_texto_enlace', true) ?: __('', 'serin');

            $html .= '<div class="card">';
            $html .= '<div class="card-icon"><i class="' . esc_attr($icon ?: 'fas fa-star') . '"></i></div>';
            $html .= '<h3>' . get_the_title() . '</h3><p>' . get_the_content() . '</p><br><br>';
            if ($link) {
                $html .= '<a href="' . esc_url($link) . '" class="card-link">';
                $html .= esc_html($text) . ' <span class="card-arrow">➜</span>';
                $html .= '</a>';
            }
            $html .= '</div>';
        }
        wp_reset_postdata();
    } else {
        $html .= '<p>No hay tarjetas informativas disponibles.</p>';
    }

    $html .= '</section>';
    return $html;
}
add_shortcode('tarjetas_informativas', 'serin_shortcode_tarjetas');