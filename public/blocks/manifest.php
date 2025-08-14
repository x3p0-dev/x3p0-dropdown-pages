<?php
// This file is generated. Do not modify it manually.
return array(
	'pages-dropdown' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'x3p0/pages-dropdown',
		'title' => 'X3P0: Pages Dropdown',
		'description' => 'Display a dropdown menu of pages using wp_dropdown_pages().',
		'keywords' => array(
			'pages',
			'dropdown',
			'navigation',
			'select'
		),
		'category' => 'widgets',
		'icon' => 'menu-alt',
		'supports' => array(
			'html' => false,
			'className' => true,
			'customClassName' => true,
			'anchor' => false,
			'align' => false
		),
		'attributes' => array(
			'showOptionNone' => array(
				'type' => 'string',
				'default' => ''
			),
			'showOptionAll' => array(
				'type' => 'string',
				'default' => ''
			),
			'orderBy' => array(
				'type' => 'string',
				'default' => 'post_title',
				'enum' => array(
					'post_title',
					'menu_order',
					'post_date',
					'ID',
					'post_author',
					'post_name'
				)
			),
			'order' => array(
				'type' => 'string',
				'default' => 'ASC',
				'enum' => array(
					'ASC',
					'DESC'
				)
			),
			'excludeTree' => array(
				'type' => 'string',
				'default' => ''
			),
			'hierarchical' => array(
				'type' => 'boolean',
				'default' => true
			),
			'depth' => array(
				'type' => 'number',
				'default' => 0,
				'minimum' => 0,
				'maximum' => 10
			),
			'className' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'render' => 'file:./render.php',
		'editorScript' => 'file:./index.js',
		'textdomain' => 'pages-dropdown-block'
	)
);
