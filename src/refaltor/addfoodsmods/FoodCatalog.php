<?php

declare(strict_types=1);

namespace refaltor\addfoodsmods;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\ItemComponents;
use AxolotlBucketLabs\Customies\ItemDefinition;
use AxolotlBucketLabs\Customies\ItemUseAnimation;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Food;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use refaltor\addfoodsmods\items\AddFood;

final class FoodCatalog{
	private const FOOD_USE_DURATION_SECONDS = 1.6;

	public static function register(ItemRegistry $items) : void{
		foreach(self::entries() as $food){
			$items->register(new ItemDefinition(
				identifier: $food->identifier,
				factory: static fn(int $typeId) : Food => new AddFood(new ItemIdentifier($typeId), $food->name, $food->properties),
				components: ItemComponents::create()
					->icon($food->identifier)
					->food(nutrition: $food->properties->nutrition, saturationModifier: $food->properties->getSaturationModifier())
					->useModifiers(duration: self::FOOD_USE_DURATION_SECONDS)
					->useAnimation(ItemUseAnimation::EAT),
				creativeInfo: new CreativeInventoryInfo(
					category: CreativeCategory::ITEMS,
					groupName: "itemGroup.name.miscFood"
				)
			));
		}
	}

	/** @return list<FoodCatalogEntry> */
	private static function entries() : array{
		return [
			new FoodCatalogEntry(
				identifier: "addfoods:beef_steak",
				name: "Beef Steak",
				properties: new FoodProperties(nutrition: 10, saturation: 20.0)
			),
			new FoodCatalogEntry(
				identifier: "addfoods:chesse",
				name: "Cheese",
				properties: new FoodProperties(nutrition: 5, saturation: 15.0)
			),
			new FoodCatalogEntry(
				identifier: "addfoods:pizza",
				name: "Pizza",
				properties: new FoodProperties(nutrition: 7, saturation: 15.0)
			),
			new FoodCatalogEntry(
				identifier: "addfoods:sandwich",
				name: "Sandwich",
				properties: new FoodProperties(nutrition: 12, saturation: 20.0)
			),
			new FoodCatalogEntry(
				identifier: "addfoods:tacos",
				name: "Tacos",
				properties: new FoodProperties(nutrition: 15, saturation: 20.0)
			),
			new FoodCatalogEntry(
				identifier: "addfoods:cheesecake",
				name: "Cheesecake",
				properties: new FoodProperties(nutrition: 14, saturation: 13.0)
			),
			new FoodCatalogEntry(
				identifier: "addfoods:donut",
				name: "Donut",
				properties: new FoodProperties(nutrition: 16, saturation: 16.0)
			),
			new FoodCatalogEntry(
				identifier: "addfoods:kinder",
				name: "Kinder",
				properties: new FoodProperties(nutrition: 15, saturation: 15.0)
			),
			new FoodCatalogEntry(
				identifier: "addfoods:pepperoni",
				name: "Pepperoni",
				properties: new FoodProperties(nutrition: 20, saturation: 20.0)
			)
		];
	}
}
