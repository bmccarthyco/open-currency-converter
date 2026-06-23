<?php
/**
 * Shortcodes
 *
 * Shortcode functions
 *
 * @package	Open-Currency-Converter
 */

/**
 * Conversion Shortcode
 *
 * Shortcode to perform and output conversion
 *
 * @since	1.0
 *
 * @param	string	$paras		Shortcode parameters
 * @param	string	$content	Optional template
 * @return	string				Output
 */

function occ_convert_shortcode($paras = '', $content = '') {

	$atts = shortcode_atts(['number' => '', 'from' => '', 'to' => '', 'dp' => '', 'template' => '', 'thousands_separator' => ''], $paras);

	// If content provided, assume this to be the template

	$template = $atts['template'];
	if ('' !== $content) {$template = $content;}

	// Perform currency conversion using supplied parameters

	return occ_convert_currency(
		sanitize_text_field($atts['number']),
		sanitize_text_field($atts['from']),
		sanitize_text_field($atts['to']),
		sanitize_text_field($atts['dp']),
		$template,
		sanitize_text_field($atts['thousands_separator'])
	);

}
add_shortcode('convert', 'occ_convert_shortcode');
