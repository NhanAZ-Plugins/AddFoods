<?php

declare(strict_types=1);

namespace refaltor\addfoodsmods;

use AxolotlBucketLabs\Customies\Customies;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;
use pocketmine\resourcepacks\ResourcePack;
use pocketmine\resourcepacks\ZippedResourcePack;
use function array_search;
use function array_values;
use function hash_equals;
use function is_file;
use function strtolower;

final class Main extends PluginBase{
	private const RESOURCE_PACK = "AddFoods_RP.mcpack";

	private ?ZippedResourcePack $resourcePack = null;
	private bool $ownsResourcePack = false;

	protected function onEnable() : void{
		$this->registerResourcePack();
		$customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
		if(!$customies instanceof Customies){
			throw new PluginException("AddFoodsMods requires the Customies plugin");
		}
		FoodCatalog::register($customies->getItems());
	}

	protected function onDisable() : void{
		if(!$this->ownsResourcePack || $this->resourcePack === null){
			return;
		}
		$manager = $this->getServer()->getResourcePackManager();
		$stack = $manager->getResourceStack();
		$index = array_search($this->resourcePack, $stack, true);
		if($index !== false){
			unset($stack[$index]);
			$manager->setResourceStack(array_values($stack));
		}
		$manager->setPackEncryptionKey($this->resourcePack->getPackId(), null);
	}

	private function registerResourcePack() : void{
		$packPath = $this->getDataFolder() . self::RESOURCE_PACK;
		if(!is_file($packPath) && !$this->saveResource(self::RESOURCE_PACK)){
			throw new PluginException("The bundled AddFoods resource pack is missing from this build");
		}
		$pack = new ZippedResourcePack($packPath);
		$manager = $this->getServer()->getResourcePackManager();
		foreach($manager->getResourceStack() as $loadedPack){
			if(strtolower($loadedPack->getPackId()) !== strtolower($pack->getPackId())){
				continue;
			}
			if($loadedPack->getPackVersion() !== $pack->getPackVersion() || !hash_equals($loadedPack->getSha256(), $pack->getSha256())){
				throw new PluginException("A different resource pack already uses the AddFoods pack UUID");
			}
			$this->resourcePack = $pack;
			return;
		}
		$stack = $manager->getResourceStack();
		$stack[] = $pack;
		$manager->setResourceStack($stack);
		$manager->setPackEncryptionKey($pack->getPackId(), null);
		$this->resourcePack = $pack;
		$this->ownsResourcePack = true;
	}
}