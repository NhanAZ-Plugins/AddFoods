<?php

declare(strict_types=1);

require dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . "tools" . DIRECTORY_SEPARATOR . "bootstrap.php";

$artifactPath = getenv("ADDFOODS_PHAR");
if($artifactPath === false || trim($artifactPath) === ""){
	$artifactPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . "build" . DIRECTORY_SEPARATOR . "AddFoodsMods.phar";
}
if(!is_file($artifactPath)){
	throw new RuntimeException("Set ADDFOODS_PHAR to a built AddFoodsMods PHAR");
}
$classLoader = new pocketmine\thread\ThreadSafeClassLoader();
if(!$classLoader->register(true)){
	throw new RuntimeException("Could not register Axolotl-MP's plugin class loader");
}
$loader = new pocketmine\plugin\PharPluginLoader($classLoader);
$description = $loader->getPluginDescription($artifactPath);
if($description === null || $description->getName() !== "AddFoodsMods"){
	throw new RuntimeException("The PHAR does not contain AddFoodsMods metadata");
}
$loader->loadPlugin($loader->getAccessProtocol() . $artifactPath);
$mainClass = $description->getMain();
if(!class_exists($mainClass) || !str_starts_with((string) (new ReflectionClass($mainClass))->getFileName(), "phar://")){
	throw new RuntimeException("Axolotl-MP did not load the plugin main class from the PHAR");
}
$phar = new Phar($artifactPath);
if(!$phar->offsetExists("resources/pack_foods/manifest.json") || !$phar->offsetExists("src/refaltor/addfoodsmods/FoodCatalog.php") || !$phar->offsetExists("src/refaltor/addfoodsmods/FoodCatalogEntry.php")){
	throw new RuntimeException("The plugin PHAR is missing the item registry source or resource pack");
}
fwrite(STDOUT, "Axolotl-MP loaded the AddFoods plugin class from the PHAR with its resource pack source.\n");
