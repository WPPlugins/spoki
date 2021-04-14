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