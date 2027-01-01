<?php

namespace StellarWP\AmrLms\SSNepenthe\ColorUtils\Converters;

use StellarWP\AmrLms\SSNepenthe\ColorUtils\Colors\ColorInterface;

/**
 * Interface ConverterInterface
 */
interface ConverterInterface
{
    /**
     * @param ColorInterface $color
     * @return ColorInterface
     */
    public function convert(ColorInterface $color) : ColorInterface;
}
