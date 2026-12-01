<?php

declare(strict_types=1);

namespace refaltor\addfoodsmods\items;

use pocketmine\item\Food;
use pocketmine\item\ItemIdentifier;
use refaltor\addfoodsmods\FoodProperties;

final class AddFood extends Food{
	public function __construct(ItemIdentifier $identifier, string $name, private readonly FoodProperties $properties){
		parent::__construct($identifier, $name);
	}

	public function getFoodRestore() : int{
		return $this->properties->nutrition;
	}

	public function requiresHunger() : bool{
		return true;
	}

	public function getSaturationRestore() : float{
		return $this->properties->saturation;
	}

	public function getFoodProperties() : FoodProperties{
		return $this->properties;
	}
}
