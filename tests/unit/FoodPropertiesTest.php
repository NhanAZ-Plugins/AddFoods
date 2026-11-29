<?php

declare(strict_types=1);

namespace refaltor\addfoodsmods\Tests\Unit;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use refaltor\addfoodsmods\FoodProperties;

final class FoodPropertiesTest extends TestCase{
	public function testSaturationModifierMatchesBedrockFoodFormula() : void{
		$properties = new FoodProperties(7, 15.0);
		self::assertSame(7, $properties->nutrition);
		self::assertSame(15.0, $properties->saturation);
		self::assertEqualsWithDelta(15.0 / 14, $properties->getSaturationModifier(), 0.000001);
	}

	public function testRejectsNonPositiveNutrition() : void{
		$this->expectException(InvalidArgumentException::class);
		new FoodProperties(0, 1.0);
	}

	public function testRejectsNegativeSaturation() : void{
		$this->expectException(InvalidArgumentException::class);
		new FoodProperties(1, -0.1);
	}

	public function testRejectsInfiniteSaturation() : void{
		$this->expectException(InvalidArgumentException::class);
		new FoodProperties(1, INF);
	}

	public function testRejectsNanSaturation() : void{
		$this->expectException(InvalidArgumentException::class);
		new FoodProperties(1, NAN);
	}
}
