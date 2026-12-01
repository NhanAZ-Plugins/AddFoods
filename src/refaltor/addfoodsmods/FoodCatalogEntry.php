<?php

declare(strict_types=1);

namespace refaltor\addfoodsmods;

final readonly class FoodCatalogEntry{
	public function __construct(
		public string $identifier,
		public string $name,
		public FoodProperties $properties
	){}
}
