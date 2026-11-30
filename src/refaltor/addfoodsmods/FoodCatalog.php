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
	/** @var array<string, array{name: string, texture: string, nutrition: int, saturation: float}> */
	private const FOODS = [
		"addfoods:beef_steak" => ["name" => "Beef Steak", "texture" => "beef_steak", "nutrition" => 10, "saturation" => 20.0],
		"addfoods:chesse" => ["name" => "Cheese", "texture" => "cheese", "nutrition" => 5, "saturation" => 15.0],
		"addfoods:pizza" => ["name" => "Pizza", "texture" => "pizza", "nutrition" => 7, "saturation" => 15.0],
		"addfoods:sandwich" => ["name" => "Sandwich", "texture" => "sandwich", "nutrition" => 12, "saturation" => 20.0],
		"addfoods:tacos" => ["name" => "Tacos", "texture" => "tacos", "nutrition" => 15, "saturation" => 20.0],
		"addfoods:cheesecake" => ["name" => "Cheesecake", "texture" => "cheesecake", "nutrition" => 14, "saturation" => 13.0],
		"addfoods:donut" => ["name" => "Donut", "texture" => "donut", "nutrition" => 16, "saturation" => 16.0],
		"addfoods:kinder" => ["name" => "Kinder", "texture" => "kinder", "nutrition" => 15, "saturation" => 15.0],
		"addfoods:pepperoni" => ["name" => "Pepperoni", "texture" => "pepperoni", "nutrition" => 20, "saturation" => 20.0]
	];

	public static function register(ItemRegistry $items) : void{
		foreach(self::FOODS as $identifier => $definition){
			$properties = new FoodProperties($definition["nutrition"], $definition["saturation"]);
			$name = $definition["name"];
			$texture = $definition["texture"];
			$items->register(
				$identifier,
				static fn(int $typeId) : Food => new AddFood(new ItemIdentifier($typeId), $name, $properties),
				static fn(int $typeId, Item $item) : CompoundTag => self::createComponentData($typeId, $identifier, $texture, $properties, $item),
				new CreativeInventoryInfo(CreativeCategory::NATURE)
			);
		}
	}

	private static function createComponentData(int $typeId, string $identifier, string $texture, FoodProperties $properties, Item $item) : CompoundTag{
		if(!$item instanceof AddFood || $item->getFoodRestore() !== $properties->nutrition || $item->getSaturationRestore() !== $properties->saturation){
			throw new InvalidArgumentException("Invalid food definition for $identifier");
		}
		return CompoundTag::create()
			->setTag("components", CompoundTag::create()
				->setTag("minecraft:icon", CompoundTag::create()->setString("texture", $texture))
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
