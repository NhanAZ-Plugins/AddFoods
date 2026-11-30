<?php

declare(strict_types=1);

namespace refaltor\addfoodsmods;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use InvalidArgumentException;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Food;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use refaltor\addfoodsmods\items\AddFood;

final class FoodCatalog{
	/** @var array<string, array{name: string, nutrition: int, saturation: float}> */
	private const FOODS = [
		"addfoods:beef_steak" => ["name" => "Beef Steak", "nutrition" => 10, "saturation" => 20.0],
		"addfoods:chesse" => ["name" => "Cheese", "nutrition" => 5, "saturation" => 15.0],
		"addfoods:pizza" => ["name" => "Pizza", "nutrition" => 7, "saturation" => 15.0],
		"addfoods:sandwich" => ["name" => "Sandwich", "nutrition" => 12, "saturation" => 20.0],
		"addfoods:tacos" => ["name" => "Tacos", "nutrition" => 15, "saturation" => 20.0],
		"addfoods:cheesecake" => ["name" => "Cheesecake", "nutrition" => 14, "saturation" => 13.0],
		"addfoods:donut" => ["name" => "Donut", "nutrition" => 16, "saturation" => 16.0],
		"addfoods:kinder" => ["name" => "Kinder", "nutrition" => 15, "saturation" => 15.0],
		"addfoods:pepperoni" => ["name" => "Pepperoni", "nutrition" => 20, "saturation" => 20.0]
	];

	public static function register(ItemRegistry $items) : void{
		foreach(self::FOODS as $identifier => $definition){
			$properties = new FoodProperties($definition["nutrition"], $definition["saturation"]);
			$name = $definition["name"];
			$items->register(
				$identifier,
				static fn(int $typeId) : Food => new AddFood(new ItemIdentifier($typeId), $name, $properties),
				static fn(int $typeId, Item $item) : CompoundTag => self::createComponentData($typeId, $identifier, $properties, $item),
				new CreativeInventoryInfo(CreativeCategory::NATURE)
			);
		}
	}

	private static function createComponentData(int $typeId, string $identifier, FoodProperties $properties, Item $item) : CompoundTag{
		if(!$item instanceof AddFood || $item->getFoodRestore() !== $properties->nutrition || $item->getSaturationRestore() !== $properties->saturation){
			throw new InvalidArgumentException("Invalid food definition for $identifier");
		}
		return CompoundTag::create()
			->setTag("components", CompoundTag::create()
				->setTag("item_properties", CompoundTag::create()
					->setTag("minecraft:icon", CompoundTag::create()
						->setTag("textures", CompoundTag::create()->setString("default", $identifier))))
				->setTag("minecraft:food", CompoundTag::create()
					->setInt("nutrition", $properties->nutrition)
					->setFloat("saturation_modifier", $properties->getSaturationModifier())
					->setTag("can_always_eat", new ByteTag(0)))
				->setTag("minecraft:use_modifiers", CompoundTag::create()
					->setFloat("use_duration", 1.6)
					->setFloat("movement_modifier", 0.35))
				->setString("minecraft:use_animation", "eat"))
			->setInt("id", $typeId)
			->setString("name", $identifier);
	}
}
