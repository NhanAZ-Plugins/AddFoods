<?php

declare(strict_types=1);

namespace refaltor\addfoodsmods;

use InvalidArgumentException;
use function is_finite;

final class FoodProperties{
	public function __construct(
		public readonly int $nutrition,
		public readonly float $saturation
	){
		if($nutrition < 1 || $saturation < 0.0 || !is_finite($saturation)){
			throw new InvalidArgumentException("Food nutrition must be positive and saturation must be finite and non-negative");
		}
	}

	public function getSaturationModifier() : float{
		return $this->saturation / ($this->nutrition * 2);
	}
}