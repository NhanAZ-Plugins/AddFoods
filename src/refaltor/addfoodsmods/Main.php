<?php

declare(strict_types=1);

namespace refaltor\addfoodsmods;

use AxolotlBucketLabs\Customies\Customies;
use AxolotlBucketLabs\ResourcePackManager\ResourcePackManager;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;
use pocketmine\resourcepacks\ZippedResourcePack;
use function hash_equals;
use function unlink;
use function strtolower;

final class Main extends PluginBase{
	private ?ZippedResourcePack $resourcePack = null;
	private ?string $resourcePackPath = null;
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
		if($this->resourcePackPath === null){
			return;
		}
		if($this->ownsResourcePack){
			ResourcePackManager::unregister($this, $this->resourcePackPath);
			if($this->resourcePack !== null){
				$this->getServer()->getResourcePackManager()->setPackEncryptionKey($this->resourcePack->getPackId(), null);
			}
		}else{
			unlink($this->resourcePackPath);
		}
	}

	private function registerResourcePack() : void{
		$packPath = ResourcePackManager::compile($this, "pack_foods");
		if($packPath === null){
			throw new PluginException("Could not compile the AddFoods resource pack");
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
			$this->resourcePackPath = $packPath;
			return;
		}
		ResourcePackManager::register($this, $packPath, $manager->resourcePacksRequired());
		$manager->setPackEncryptionKey($pack->getPackId(), null);
		$this->resourcePack = $pack;
		$this->resourcePackPath = $packPath;
		$this->ownsResourcePack = true;
	}
}
