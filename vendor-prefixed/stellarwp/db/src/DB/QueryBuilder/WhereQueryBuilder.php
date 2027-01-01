<?php

namespace StellarWP\AmrLms\StellarWP\DB\QueryBuilder;

use StellarWP\AmrLms\StellarWP\DB\QueryBuilder\Concerns\WhereClause;

/**
 * @since 1.0.0
 */
class WhereQueryBuilder {
	use WhereClause;

	/**
	 * @return string[]
	 */
	public function getSQL() {
		return $this->getWhereSQL();
	}
}
