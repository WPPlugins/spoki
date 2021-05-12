<?php

/**
 * Get telephone number with prefix
 *
 * @param $telephone
 * @return string
 */
function spoki_get_formatted_telephone($telephone): string
{
	// By default IT prefix
	$default_prefix = '+39';
	$response = $telephone;
	if (isset($telephone) && $telephone != '' && substr($response, 0, 1) != '+') {
		$response = $default_prefix . $response;
	}
	return $response;
}

/**
 * Load last .po and .pot
 *
 * @hook init
 * @return $loaded
 */
function spoki_update_po_file()
{
	$domain = SPOKI_PLUGIN_NAME;
	$locale = apply_filters('plugin_locale', get_locale(), $domain);
	$loaded = load_textdomain($domain, SPOKI_DIR . 'languages/' . $domain . '-' . $locale . '.mo');
	if ($loaded) {
		return $loaded;
	} else {
		return load_plugin_textdomain($domain, false, SPOKI_DIR . 'languages/');
	}
}

/**
 * Check if a string starts with another
 *
 * @param $string
 * @param $startString
 * @return bool
 */
function spoki_starts_with($string, $startString)
{
	$len = strlen($startString);
	return (substr($string, 0, $len) === $startString);
}