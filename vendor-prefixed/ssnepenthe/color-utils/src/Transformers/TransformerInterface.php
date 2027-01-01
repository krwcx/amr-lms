<?php

namespace StellarWP\AmrLms\SSNepenthe\ColorUtils\Transformers;

use StellarWP\AmrLms\SSNepenthe\ColorUtils\Colors\Color;

/**
 * Interface TransformerInterface
 */
interface TransformerInterface
{
    /**
     * @param Color $color
     * @return Color
     */
    public function transform(Color $color) : Color;
}
