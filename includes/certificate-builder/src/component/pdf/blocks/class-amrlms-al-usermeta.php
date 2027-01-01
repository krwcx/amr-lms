<?php
/**
 * Process the block.
 *
 * @file
 * @package AmrLms\Certificate_Builder
 */

namespace AmrLms_Certificate_Builder\Component\Builder\Pdf\Blocks;

use AmrLms\Core\Utilities\Cast;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class AmrLms_al_Usermeta
 *
 * @package AmrLms\Certificate_Builder
 */
class AmrLms_al_Usermeta extends Block {
	/**
	 * Trigger
	 *
	 * @return void
	 */
	public function run() {
		$el = sprintf( '<div id="%s">' . render_block( $this->block ) . '</div>', $this->block['id'] );
		$this->html->add( $el );
		$this->buial_style();
	}

	/**
	 * Loop through attributes and build the style.
	 *
	 * @return void
	 */
	protected function buial_style() {
		foreach ( $this->block['attrs'] as $key => $value ) {
			$val = Cast::to_string( $value );

			switch ( $key ) {
				case 'font':
					if (
						isset( $attrs['useFont'] )
						&& true === $attrs['useFont']
					) {
						$this->style->add( $this->block['id'], 'font-family', "'$val'" );
					}
					break;
				case 'fontSize':
					if (
						filter_var( $val, FILTER_VALIDATE_INT )
						|| filter_var( $val, FILTER_VALIDATE_FLOAT )
					) {
						$this->style->add( $this->block['id'], 'font-size', "{$val}px" );
					} else {
						$this->style->add( $this->block['id'], 'font-size', "{$val}" );
					}

					break;
				case 'textColor':
					$this->style->add( $this->block['id'], 'color', "{$val}" );
					break;
				case 'backgroundColor':
					$this->style->add( $this->block['id'], 'background-color', "{$val}" );
					break;
				default:
					$key = strtolower( Cast::to_string( preg_replace( '/(?<!^)[A-Z]/', '-$0', $key ) ) );
					$this->style->add( $this->block['id'], $key, $val );
					break;
			}
		}
		if (
			isset( $this->block['attrs']['useFont'] )
			&& true === $this->block['attrs']['useFont']
		) {
			$this->style->add( $this->block['id'], 'font-family', Cast::to_string( $this->block['attrs']['font'] ) );
		}
		if ( ! isset( $this->block['attrs']['fontSize'] ) ) {
			$this->style->add( $this->block['id'], 'font-size', '20px' );
		}
	}
}
