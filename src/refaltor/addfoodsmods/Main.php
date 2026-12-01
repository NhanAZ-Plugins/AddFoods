<?php

declare(strict_types=1);

namespace refaltor\addfoodsmods;

use AxolotlBucketLabs\Customies\Customies;
use AxolotlBucketLabs\ResourcePackManager\ResourcePackManager;
use pocketmine\plugin\DisablePluginException;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class Main extends PluginBase{
	protected function onEnable() : void{
		$customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
		if(!$customies instanceof Customies){
			throw new PluginException("AddFoodsMods requires the Customies plugin");
		}
		if(!ResourcePackManager::compileAndRegister(
			$this,
			forceRequired: $this->getServer()->getResourcePackManager()->resourcePacksRequired()
		)){
			throw new DisablePluginException();
		}
		FoodCatalog::register($customies->getItems());
	}

	protected function onDisable() : void{
		ResourcePackManager::unregister($this);
	}
}
