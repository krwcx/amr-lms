<?php

if (!function_exists('amrlms_core_dd')) {
	function amrlms_core_dd(...$args)
	{
		if (function_exists('dump')) {
			dump(...$args);
		} else {
			var_dump(...$args);
		}
		die;
	}
}
