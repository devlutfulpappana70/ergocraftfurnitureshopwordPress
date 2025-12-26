<?php
return array(
	'name' => esc_html__( 'Help', 'ergocraft' ),
	'auto' => true,
	'config' => array(

		array(
			'name' => esc_html__( 'Help', 'ergocraft' ),
			'type' => 'title',
			'desc' => '',
		),

		array(
			'name' => esc_html__( 'Help', 'ergocraft' ),
			'type' => 'start',
			'nosave' => true,
		),
//----
		array(
			'type' => 'docs',
		),

			array(
				'type' => 'end',
			),
	),
);
