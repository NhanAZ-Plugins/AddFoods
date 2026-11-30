<?php

declare(strict_types=1);

namespace refaltor\addfoodsmods\Tests\Integration;

use AxolotlBucketLabs\Customies\registry\BlockRegistry;
use AxolotlBucketLabs\Customies\registry\EntityRegistry;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use AxolotlBucketLabs\Customies\Tests\Integration\ConsumerIntegrationFixture;
use pocketmine\item\Food;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\convert\TypeConverter;
use refaltor\addfoodsmods\FoodCatalog;
use refaltor\addfoodsmods\items\AddFood;
use RuntimeException;
use function abs;

final class CustomiesFixture implements ConsumerIntegrationFixture{
	public function register(ItemRegistry $items, BlockRegistry $blocks, EntityRegistry $entities) : array{
		FoodCatalog::register($items);
		$expected = [
			"addfoods:beef_steak" => [10, 20.0],
			"addfoods:chesse" => [5, 15.0],
			"addfoods:pizza" => [7, 15.0],
			"addfoods:sandwich" => [12, 20.0],
			"addfoods:tacos" => [15, 20.0],
			"addfoods:cheesecake" => [14, 13.0],
			"addfoods:donut" => [16, 16.0],
			"addfoods:kinder" => [15, 15.0],
			"addfoods:pepperoni" => [20, 20.0]
		];
		$entries = [];
		foreach(TypeConverter::getInstance()->getItemTypeDictionary()->getEntries() as $entry){
			if(isset($expected[$entry->getStringId()])){
				$entries[$entry->getStringId()] = $entry;
			}
		}
		foreach($expected as $identifier => [$nutrition, $saturation]){
			$item = $items->get($identifier);
			if(!$item instanceof AddFood || $item->getFoodRestore() !== $nutrition || abs($item->getSaturationRestore() - $saturation) > 0.000001){
				throw new RuntimeException("The registered food values do not match the consumer contract for $identifier");
			}
			$entry = $entries[$identifier] ?? null;
			$root = $entry?->getComponentNbt()->getRoot();
			$components = $root instanceof CompoundTag ? $root->getCompoundTag("components") : null;
			$itemProperties = $components?->getCompoundTag("item_properties");
			$food = $components?->getCompoundTag("minecraft:food");
			$icon = $itemProperties?->getCompoundTag("minecraft:icon");
			$iconTextures = $icon?->getCompoundTag("textures");
			if($food === null || $itemProperties === null || $components->getCompoundTag("minecraft:icon") !== null || $iconTextures === null || $food->getInt("nutrition", -1) !== $nutrition || abs($food->getFloat("saturation_modifier", -1.0) - $saturation / ($nutrition * 2)) > 0.000001 || $iconTextures->getString("default", "") !== $identifier){
				throw new RuntimeException("The item registry components do not match Bedrock food and icon data for $identifier");
			}
			$saved = \pocketmine\world\format\io\GlobalItemDataHandlers::getSerializer()->serializeType($item);
			$restored = \pocketmine\world\format\io\GlobalItemDataHandlers::getDeserializer()->deserializeType($saved);
			if(!$restored instanceof AddFood || $restored->getName() !== $item->getName()){
				throw new RuntimeException("The custom food must persist and restore through its registered identifier");
			}
		}
		return [];
	}
}

return new CustomiesFixture();
