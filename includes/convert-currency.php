<?php
/**
 * Convert Currency
 *
 * Perform currency conversions
 *
 * @package Open-Currency-Converter
 */

/**
 * Convert Currency
 *
 * Perform a currency conversion and output the results
 *
 * @uses   occ_perform_conversion  Perform the actual currency conversion
 *
 * @param  string $number          Number to convert.
 * @param  string $from            Currency code to convert from.
 * @param  string $to              Currency code to convert to.
 * @param  string $dp              Number of decimal points.
 * @param  string $template        Output template.
 * @return string                  Output
 */
function occ_convert_currency($number = '', $from = '', $to = '', $dp = '', $template = '', $thousands_separator = '') {

	$tag = '%result%';
	$suppress_errors = false;

	// If no template has been provided, create a default one.

	if ('' === $template) {
		$template = $tag;
	} else {
		$suppress_errors = true;
	}

	if ('' === $number) {

		// Report an error if no number was supplied.

		$result = '#' . __('No number supplied for conversion', 'artiss-currency-converter');

	} else {

		// Perform the conversion.

		$result = occ_perform_conversion($number, $from, $to, $dp, $thousands_separator);

	}

	// If using a template and an error is returned, return nothing. Otherwise, replace the figure in the template.

	if (is_string($result)) {
		if ('#' === substr($result, 0, 1)) {
			if ($suppress_errors) {
				return;
			} else {
				return '<span style="font-weight: bold; color: #f00;">' . esc_html__('Open Currency Converter Error: ', 'artiss-currency-converter') . esc_html(substr($result, 1)) . '</span>';
			}
		} else {
			return wp_kses_post(str_replace($tag, esc_html($result), $template));
		}
	}
}

/**
 * Perform Currency Conversion
 *
 * Perform a currency conversion and output the results
 *
 * @uses    occ_get_options   Get the default options
 * @uses    occ_get_rates     Get the array of exchange rates
 *
 * @param  string $number     Number to convert.
 * @param  string $from       Currency code to convert from.
 * @param  string $to         Currency code to convert to.
 * @param  string $dp         Number of decimal points.
 * @return string             Result
 */
function occ_perform_conversion($number = '', $from = '', $to = '', $dp = '', $thousands_separator = '') {
	$error = '';
	$result = '';
	$options = occ_get_options();

	// Remove commas from number, if they exist.

	if (strpos($number, ',') !== false) {
		$number = str_replace(',', '', $number);
	}

	if (! is_numeric($number)) {
		return '#' . __('Invalid number supplied for conversion', 'artiss-currency-converter');
	}

	// If any of the details are missing, get them from the default options that are set.

	if ('' === $from) {
		if (defined('global_convert_from')) {
			$from = global_convert_from;
		} else {
			$from = $options['from'];
		}
	}
	if ('' === $to) {
		if (defined('global_convert_to')) {
			$to = global_convert_to;
		} else {
			$to = $options['to'];
		}
	}
	if ('' === $dp) {
		$dp = $options['dp'];
	}
	if ('' === $thousands_separator) {
		$thousands_separator = $options['thousands_separator'];
	}
	$thousands_separator = occ_sanitize_thousands_separator($thousands_separator);
	$from_code = occ_sanitize_currency_code($from);
	$to_code = occ_sanitize_currency_code($to);

	// Get exchange rates from array.

	$rates_array = occ_get_rates($options['rates_cache']);

	if (is_array($rates_array)) {

		if (! isset($rates_array[$from_code]) || ! isset($rates_array[$to_code])) {

			$error = '#' . __('Could not fetch one of the required exchange rates', 'artiss-currency-converter');

		} else {

			$from = $rates_array[$from_code];
			$to = $rates_array[$to_code];

			if (('' === $from) || ('' === $to)) {

				$error = '#' . __('Could not fetch one of the required exchange rates', 'artiss-currency-converter');

			} else {

				// If the DP parameter is to match then calculcate the number of decimal places that the passed value is.

				if ('match' === $dp || ! is_numeric($dp)) {
					$decimal_pos = strpos($number, '.');
					if (! $decimal_pos) {
						$dp = 0;
					} else {
						$dp = strlen($number) - ($decimal_pos + 1);
					}
				} else {
					$dp = min(absint($dp), 10);
				}

				// Perform the conversion.

				$result = number_format(round($number * ($to * (1 / $from)), $dp), $dp, '.', $thousands_separator);
			}
		}
	} else {

		$error = is_string($rates_array) ? $rates_array : '#' . __('Could not fetch exchange rate information', 'artiss-currency-converter');
	}

	if ('' !== $error) {
		$result = $error;
	}
	return $result;
}

/**
 * Sanitize a currency code for rate lookup.
 *
 * @param string $code Currency code.
 * @return string Sanitized currency code.
 */
function occ_sanitize_currency_code($code) {
	return strtoupper(preg_replace('/[^A-Za-z]/', '', $code));
}

/**
 * Sanitize thousands separator for number_format().
 *
 * @param string $separator Thousands separator.
 * @return string Sanitized thousands separator.
 */
function occ_sanitize_thousands_separator($separator) {
	return in_array($separator, [',', '.'], true) ? $separator : '';
}
