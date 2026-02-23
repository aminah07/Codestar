<?php

defined( 'ABSPATH' ) || exit;

/**
 * Register Book Info metabox using CodeStar Framework
 */
function csdemo_register_book_metabox( $metaboxes ) {

	$metaboxes[] = array(
		'id'        => 'csdemo_book_info',
		'title'     => __( 'Book Info', 'codestar-demo' ),
		'post_type' => array( 'book' ),
		'context'   => 'normal',
		'priority'  => 'default',
		'sections'  => array(
			array(
				'name'   => 'csdemo_bookinfo_section',
				'icon'   => 'fa fa-book',
				'fields' => array(
					array(
						'id'    => 'author',
						'title' => __( 'Book Author', 'codestar-demo' ),
						'type'  => 'text',
					),
					array(
						'id'    => 'year',
						'title' => __( 'Publication Year', 'codestar-demo' ),
						'type'  => 'text',
					),
					array(
						'id'    => 'isbn',
						'title' => __( 'ISBN Number', 'codestar-demo' ),
						'type'  => 'text',
					),
				),
			),
		),
	);

	return $metaboxes;
}

add_filter( 'cs_metabox_options', 'csdemo_register_book_metabox' );