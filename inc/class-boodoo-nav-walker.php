<?php
class Boodoo_Nav_Walker extends Walker_Nav_Menu {
    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '<ul class="dropdown-menu">';
    }

    public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
        $classes = empty( $data_object->classes ) ? array() : (array) $data_object->classes;
        $has_children = in_array( 'menu-item-has-children', $classes, true );

        $li_class = $depth === 0 ? 'nav-item' : '';
        if ( $has_children && $depth === 0 ) {
            $li_class .= ' dropdown';
        }

        $output .= '<li class="' . esc_attr( trim( $li_class ) ) . '">';

        $link_class = $depth === 0 ? 'nav-link' : 'dropdown-item';
        if ( $has_children && $depth === 0 ) {
            $link_class .= ' dropdown-toggle';
        }

        $atts = 'href="' . esc_url( $data_object->url ) . '" class="' . esc_attr( $link_class ) . '"';
        if ( $has_children && $depth === 0 ) {
            $atts .= ' data-boodoo-toggle="dropdown" aria-expanded="false"';
        }

        $output .= '<a ' . $atts . '><span>' . esc_html( $data_object->title ) . '</span></a>';
    }
}
