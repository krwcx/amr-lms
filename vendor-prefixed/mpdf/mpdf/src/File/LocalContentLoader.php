<?php

namespace StellarWP\AmrLms\Mpdf\File;

class LocalContentLoader implements \StellarWP\AmrLms\Mpdf\File\LocalContentLoaderInterface
{

	public function load($path)
	{
		return file_get_contents($path);
	}

}
