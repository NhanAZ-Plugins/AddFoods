<?php

declare(strict_types=1);

$repositoryRoot = dirname(__DIR__);
$customiesRoot = getenv("CUSTOMIES_ROOT");
if($customiesRoot === false || trim($customiesRoot) === ""){
	$customiesRoot = dirname($repositoryRoot, 2) . DIRECTORY_SEPARATOR . "Customies";
}
$serverRoot = getenv("AXOLOTL_POCKETMINE_ROOT");
if($serverRoot === false || trim($serverRoot) === ""){
	throw new RuntimeException("Set AXOLOTL_POCKETMINE_ROOT to an unmodified official Axolotl-MP checkout with Composer dependencies installed");
}
if(!is_file($customiesRoot . DIRECTORY_SEPARATOR . "tools" . DIRECTORY_SEPARATOR . "axolotl-server-bootstrap.php") || !is_file($customiesRoot . DIRECTORY_SEPARATOR . "vendor" . DIRECTORY_SEPARATOR . "autoload.php")){
	throw new RuntimeException("Set CUSTOMIES_ROOT to a Customies checkout with Composer dependencies installed");
}
$resourcePackManagerSource = $repositoryRoot . DIRECTORY_SEPARATOR . "virions" . DIRECTORY_SEPARATOR . "ResourcePackManager" . DIRECTORY_SEPARATOR . "src" . DIRECTORY_SEPARATOR . "AxolotlBucketLabs" . DIRECTORY_SEPARATOR . "ResourcePackManager" . DIRECTORY_SEPARATOR . "ResourcePackManager.php";
if(!is_file($resourcePackManagerSource)){
	throw new RuntimeException("Check out ResourcePackManager under virions/ResourcePackManager");
}
putenv("AXOLOTL_POCKETMINE_ROOT=$serverRoot");
require_once $customiesRoot . DIRECTORY_SEPARATOR . "tools" . DIRECTORY_SEPARATOR . "axolotl-server-bootstrap.php";
require_once $customiesRoot . DIRECTORY_SEPARATOR . "vendor" . DIRECTORY_SEPARATOR . "autoload.php";
require_once $customiesRoot . DIRECTORY_SEPARATOR . "tests" . DIRECTORY_SEPARATOR . "integration" . DIRECTORY_SEPARATOR . "ConsumerIntegrationFixture.php";
require_once $resourcePackManagerSource;
require_once $repositoryRoot . DIRECTORY_SEPARATOR . "vendor" . DIRECTORY_SEPARATOR . "autoload.php";
customiesPrioritizeAxolotlAutoloaders();
