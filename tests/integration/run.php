<?php

declare(strict_types=1);

$repositoryRoot = dirname(__DIR__, 2);
$customiesRoot = getenv("CUSTOMIES_ROOT");
if($customiesRoot === false || trim($customiesRoot) === ""){
	$customiesRoot = dirname($repositoryRoot, 2) . DIRECTORY_SEPARATOR . "Customies";
}
$serverRoot = getenv("AXOLOTL_POCKETMINE_ROOT");
if($serverRoot === false || trim($serverRoot) === ""){
	throw new RuntimeException("Set AXOLOTL_POCKETMINE_ROOT to an unmodified official Axolotl-MP checkout with Composer dependencies installed");
}
putenv("AXOLOTL_POCKETMINE_ROOT=$serverRoot");

$customiesTests = $customiesRoot . DIRECTORY_SEPARATOR . "tests" . DIRECTORY_SEPARATOR . "integration" . DIRECTORY_SEPARATOR . "run.php";
$fixtureContract = $customiesRoot . DIRECTORY_SEPARATOR . "tests" . DIRECTORY_SEPARATOR . "integration" . DIRECTORY_SEPARATOR . "ConsumerIntegrationFixture.php";
if(!is_file($customiesTests) || !is_file($fixtureContract)){
	throw new RuntimeException("CUSTOMIES_ROOT must point to a Customies checkout with consumer integration fixture support");
}

require_once $fixtureContract;
putenv("CUSTOMIES_CONSUMER_AUTOLOAD=" . $repositoryRoot . DIRECTORY_SEPARATOR . "vendor" . DIRECTORY_SEPARATOR . "autoload.php");
putenv("CUSTOMIES_CONSUMER_FIXTURE=" . __DIR__ . DIRECTORY_SEPARATOR . "CustomiesFixture.php");
require $customiesTests;
