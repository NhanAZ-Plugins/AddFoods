<?php

declare(strict_types=1);

namespace refaltor\addfoodsmods\Tests\Golem;

use AxolotlBucketLabs\Customies\Customies;
use Golem\Attribute\FreshWorld;
use Golem\Golem;
use Golem\TestCase;
use pocketmine\network\mcpe\protocol\ItemRegistryPacket;
use pocketmine\network\mcpe\protocol\ResourcePackStackPacket;
use refaltor\addfoodsmods\Main;

final class AddFoodsTest extends TestCase{
	#[FreshWorld]
	public function testFoodItemsReachTheClientDuringLogin() : \Generator{
		if(!$this->plugin("AddFoodsMods") instanceof Main || !$this->plugin("Customies") instanceof Customies){
			$this->fail("AddFoodsMods and Customies must be enabled");
		}

		$player = yield $this->golem("AddFoodsTester");
		if(!$player instanceof Golem){
			$this->fail("The simulated player must complete login");
		}

		$identifiers = [];
		foreach($player->packets(ItemRegistryPacket::class) as $packet){
			foreach($packet->getEntries() as $entry){
				$identifiers[] = $entry->getStringId();
			}
		}
		foreach([
			"addfoods:beef_steak",
			"addfoods:chesse",
			"addfoods:pizza",
			"addfoods:sandwich",
			"addfoods:tacos",
			"addfoods:cheesecake",
			"addfoods:donut",
			"addfoods:kinder",
			"addfoods:pepperoni"
		] as $identifier){
			$this->assertContains($identifier, $identifiers);
		}
		$this->assertNotEmpty($player->packets(ResourcePackStackPacket::class));
	}

	#[FreshWorld]
	public function testFoodConsumptionRestoresNutritionAndSaturation() : \Generator{
		$customies = $this->plugin("Customies");
		if(!$customies instanceof Customies){
			$this->fail("Customies must be enabled");
		}

		$spawnedPlayer = yield $this->golem("FoodTester");
		if(!$spawnedPlayer instanceof Golem){
			$this->fail("The simulated player must complete login");
		}
		$player = $spawnedPlayer;
		$player->gamemode(\pocketmine\player\GameMode::SURVIVAL());
		$hunger = $player->player()->getHungerManager();
		$hunger->setFood(0.0);
		$hunger->setSaturation(0.0);
		$food = $customies->getItems()->get("addfoods:tacos");
		$player->hold($food);

		$this->assertTrue($player->useItem());
		$this->assertTrue($player->player()->consumeHeldItem());
		$this->assertSame(15.0, $hunger->getFood());
		$this->assertSame(20.0, $hunger->getSaturation());
	}
}
