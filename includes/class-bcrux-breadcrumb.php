<?php
/**
 * Shared breadcrumb engine.
 *
 * Builds and renders the trail. Used by both the Elementor widget
 * and the Gutenberg block so the logic lives in one place.
 *
 * @package Breadcrux
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BCRUX_Breadcrumb {

	/**
	 * Allowed HTML tags for escaping breadcrumb output with wp_kses().
	 * Includes the tags used by Elementor / Font Awesome icons (i, svg, path).
	 *
	 * @return array
	 */
	public static function allowed_html() {
		return array(
			'nav'  => array(
				'class'      => true,
				'aria-label' => true,
			),
			'span' => array( 'class' => true ),
			'a'    => array(
				'href'  => true,
				'class' => true,
				'rel'   => true,
				'title' => true,
			),
			'i'    => array(
				'class'       => true,
				'aria-hidden' => true,
			),
			'svg'  => array(
				'class'       => true,
				'aria-hidden' => true,
				'role'        => true,
				'focusable'   => true,
				'xmlns'       => true,
				'viewbox'     => true,
				'width'       => true,
				'height'      => true,
				'fill'        => true,
			),
			'path' => array(
				'd'         => true,
				'fill'      => true,
				'fill-rule' => true,
				'clip-rule' => true,
			),
			'g'    => array( 'fill' => true ),
		);
	}

	/**
	 * Pick a taxonomy automatically for a given post type.
	 *
	 * @param string $post_type Post type slug.
	 * @return string Taxonomy slug, or '' if none found.
	 */
	public static function auto_taxonomy( $post_type ) {
		$taxes = get_object_taxonomies( $post_type, 'objects' );
		foreach ( $taxes as $tax ) {
			if ( 'post_format' === $tax->name ) {
				continue;
			}
			if ( ! empty( $tax->public ) ) {
				return $tax->name;
			}
		}
		if ( 'post' === $post_type ) {
			return 'category';
		}
		return '';
	}

	/**
	 * Return parent terms (top-most first) for hierarchical taxonomies.
	 *
	 * @param WP_Term $term     The term object.
	 * @param string  $taxonomy Taxonomy slug.
	 * @return array Array of WP_Term objects.
	 */
	public static function term_ancestors( $term, $taxonomy ) {
		$out       = array();
		$ancestors = get_ancestors( $term->term_id, $taxonomy, 'taxonomy' );
		foreach ( array_reverse( $ancestors ) as $aid ) {
			$ancestor = get_term( $aid, $taxonomy );
			if ( $ancestor && ! is_wp_error( $ancestor ) ) {
				$out[] = $ancestor;
			}
		}
		return $out;
	}

	/**
	 * Build the breadcrumb trail based on the current page.
	 *
	 * @param array $args Settings.
	 * @return array List of items: each has 'text', 'url', 'type'.
	 */
	public static function build_trail( $args ) {
		$args = wp_parse_args(
			$args,
			array(
				'home_text'      => __( 'Home', 'breadcrux' ),
				'show_home'      => true,
				'show_post_type' => true,
				'show_category'  => true,
				'taxonomy_slug'  => '',
			)
		);

		$items = array();

		if ( $args['show_home'] ) {
			$items[] = array(
				'text' => $args['home_text'],
				'url'  => home_url( '/' ),
				'type' => 'home',
			);
		}

		if ( is_singular() ) {
			$post_id   = get_the_ID();
			$post_type = get_post_type( $post_id );
			$pt_obj    = get_post_type_object( $post_type );

			// Optional post type name -> links to its archive.
			if (
				$args['show_post_type']
				&& $pt_obj
				&& ! in_array( $post_type, array( 'post', 'page' ), true )
				&& get_post_type_archive_link( $post_type )
			) {
				$items[] = array(
					'text' => $pt_obj->labels->name,
					'url'  => get_post_type_archive_link( $post_type ),
					'type' => 'posttype',
				);
			}

			// Optional taxonomy term(s).
			if ( $args['show_category'] ) {
				$taxonomy = trim( (string) $args['taxonomy_slug'] );
				if ( '' === $taxonomy ) {
					$taxonomy = self::auto_taxonomy( $post_type );
				}

				if ( $taxonomy && taxonomy_exists( $taxonomy ) ) {
					$terms = get_the_terms( $post_id, $taxonomy );
					if ( $terms && ! is_wp_error( $terms ) ) {
						$term = $terms[0];
						foreach ( self::term_ancestors( $term, $taxonomy ) as $ancestor ) {
							$items[] = array(
								'text' => $ancestor->name,
								'url'  => get_term_link( $ancestor ),
								'type' => 'category',
							);
						}
						$items[] = array(
							'text' => $term->name,
							'url'  => get_term_link( $term ),
							'type' => 'category',
						);
					}
				}
			}

			$items[] = array(
				'text' => get_the_title(),
				'url'  => '',
				'type' => 'current',
			);

		} elseif ( is_page() ) {
			foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor_id ) {
				$items[] = array(
					'text' => get_the_title( $ancestor_id ),
					'url'  => get_permalink( $ancestor_id ),
					'type' => 'link',
				);
			}
			$items[] = array(
				'text' => get_the_title(),
				'url'  => '',
				'type' => 'current',
			);

		} elseif ( is_post_type_archive() ) {
			$items[] = array(
				'text' => post_type_archive_title( '', false ),
				'url'  => '',
				'type' => 'current',
			);

		} elseif ( is_tax() || is_category() || is_tag() ) {
			$queried = get_queried_object();
			if ( $queried && isset( $queried->taxonomy, $queried->term_id ) ) {
				foreach ( self::term_ancestors( $queried, $queried->taxonomy ) as $ancestor ) {
					$items[] = array(
						'text' => $ancestor->name,
						'url'  => get_term_link( $ancestor ),
						'type' => 'category',
					);
				}
				$items[] = array(
					'text' => $queried->name,
					'url'  => '',
					'type' => 'current',
				);
			} else {
				$items[] = array(
					'text' => single_term_title( '', false ),
					'url'  => '',
					'type' => 'current',
				);
			}

		} elseif ( is_author() ) {
			$items[] = array(
				'text' => get_the_author(),
				'url'  => '',
				'type' => 'current',
			);

		} elseif ( is_search() ) {
			$items[] = array(
				/* translators: %s: search query. */
				'text' => sprintf( __( 'Search: %s', 'breadcrux' ), get_search_query() ),
				'url'  => '',
				'type' => 'current',
			);

		} elseif ( is_404() ) {
			$items[] = array(
				'text' => __( '404 Not Found', 'breadcrux' ),
				'url'  => '',
				'type' => 'current',
			);

		} elseif ( is_archive() ) {
			$items[] = array(
				'text' => wp_strip_all_tags( get_the_archive_title() ),
				'url'  => '',
				'type' => 'current',
			);
		}

		/**
		 * Filter the breadcrumb items before rendering.
		 *
		 * @param array $items The trail items.
		 * @param array $args  The settings used.
		 */
		return apply_filters( 'bcrux_breadcrumb_items', $items, $args );
	}

	/**
	 * Render the breadcrumb HTML.
	 *
	 * @param array $args Settings. Accepts everything build_trail() takes, plus:
	 *                    'separator_html' (string) and 'home_icon_html' (string).
	 *                    These two are expected to be pre-escaped markup.
	 * @return string Safe HTML, or '' if there is nothing to show.
	 */
	public static function render( $args ) {
		$args = wp_parse_args(
			$args,
			array(
				'separator_html' => '<span class="bcrux-separator">&rsaquo;</span>',
				'home_icon_html' => '',
			)
		);

		$items = self::build_trail( $args );
		if ( empty( $items ) ) {
			return '';
		}

		$separator = $args['separator_html']; // Pre-escaped by the caller.
		$total     = count( $items );

		$out  = '<nav class="bcrux-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'breadcrux' ) . '">';

		foreach ( $items as $index => $item ) {
			$is_last = ( $index === $total - 1 );

			$out .= '<span class="bcrux-item bcrux-' . esc_attr( $item['type'] ) . '">';

			if ( 'home' === $item['type'] && '' !== $args['home_icon_html'] && ! empty( $item['url'] ) ) {
				$out .= '<a href="' . esc_url( $item['url'] ) . '">'
					. $args['home_icon_html'] // Pre-escaped.
					. ' ' . esc_html( $item['text'] ) . '</a>';
			} elseif ( ! empty( $item['url'] ) && ! $is_last ) {
				$out .= '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['text'] ) . '</a>';
			} else {
				$out .= '<span class="bcrux-current">' . esc_html( $item['text'] ) . '</span>';
			}

			$out .= '</span>';

			if ( ! $is_last ) {
				$out .= $separator; // Pre-escaped.
			}
		}

		$out .= '</nav>';

		return $out;
	}
}
