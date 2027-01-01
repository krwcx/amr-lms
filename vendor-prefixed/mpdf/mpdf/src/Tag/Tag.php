<?php

namespace StellarWP\AmrLms\Mpdf\Tag;

use StellarWP\AmrLms\Mpdf\Strict;

use StellarWP\AmrLms\Mpdf\Cache;
use StellarWP\AmrLms\Mpdf\Color\ColorConverter;
use StellarWP\AmrLms\Mpdf\CssManager;
use StellarWP\AmrLms\Mpdf\Form;
use StellarWP\AmrLms\Mpdf\Image\ImageProcessor;
use StellarWP\AmrLms\Mpdf\Language\LanguageToFontInterface;
use StellarWP\AmrLms\Mpdf\Mpdf;
use StellarWP\AmrLms\Mpdf\Otl;
use StellarWP\AmrLms\Mpdf\SizeConverter;
use StellarWP\AmrLms\Mpdf\TableOfContents;

abstract class Tag
{

	use Strict;

	/**
	 * @var \StellarWP\AmrLms\Mpdf\Mpdf
	 */
	protected $mpdf;

	/**
	 * @var \StellarWP\AmrLms\Mpdf\Cache
	 */
	protected $cache;

	/**
	 * @var \StellarWP\AmrLms\Mpdf\CssManager
	 */
	protected $cssManager;

	/**
	 * @var \StellarWP\AmrLms\Mpdf\Form
	 */
	protected $form;

	/**
	 * @var \StellarWP\AmrLms\Mpdf\Otl
	 */
	protected $otl;

	/**
	 * @var \StellarWP\AmrLms\Mpdf\TableOfContents
	 */
	protected $tableOfContents;

	/**
	 * @var \StellarWP\AmrLms\Mpdf\SizeConverter
	 */
	protected $sizeConverter;

	/**
	 * @var \StellarWP\AmrLms\Mpdf\Color\ColorConverter
	 */
	protected $colorConverter;

	/**
	 * @var \StellarWP\AmrLms\Mpdf\Image\ImageProcessor
	 */
	protected $imageProcessor;

	/**
	 * @var \StellarWP\AmrLms\Mpdf\Language\LanguageToFontInterface
	 */
	protected $languageToFont;

	const ALIGN = [
		'left' => 'L',
		'center' => 'C',
		'right' => 'R',
		'top' => 'T',
		'text-top' => 'TT',
		'middle' => 'M',
		'baseline' => 'BS',
		'bottom' => 'B',
		'text-bottom' => 'TB',
		'justify' => 'J'
	];

	public function __construct(
		Mpdf $mpdf,
		Cache $cache,
		CssManager $cssManager,
		Form $form,
		Otl $otl,
		TableOfContents $tableOfContents,
		SizeConverter $sizeConverter,
		ColorConverter $colorConverter,
		ImageProcessor $imageProcessor,
		LanguageToFontInterface $languageToFont
	) {

		$this->mpdf = $mpdf;
		$this->cache = $cache;
		$this->cssManager = $cssManager;
		$this->form = $form;
		$this->otl = $otl;
		$this->tableOfContents = $tableOfContents;
		$this->sizeConverter = $sizeConverter;
		$this->colorConverter = $colorConverter;
		$this->imageProcessor = $imageProcessor;
		$this->languageToFont = $languageToFont;
	}

	public function getTagName()
	{
		$tag = get_class($this);
		return strtoupper(str_replace('StellarWP\AmrLms\Mpdf\Tag\\', '', $tag));
	}

	protected function getAlign($property)
	{
		$property = strtolower($property);
		return array_key_exists($property, self::ALIGN) ? self::ALIGN[$property] : '';
	}

	abstract public function open($attr, &$ahtml, &$ihtml);

	abstract public function close(&$ahtml, &$ihtml);

}
