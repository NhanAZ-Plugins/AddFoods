<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);
$source = $root . DIRECTORY_SEPARATOR . "resources" . DIRECTORY_SEPARATOR . "pack_foods";
$archivePath = $root . DIRECTORY_SEPARATOR . "build" . DIRECTORY_SEPARATOR . "AddFoods_RP.mcpack";
$manifest = json_decode((string) file_get_contents($source . DIRECTORY_SEPARATOR . "manifest.json"), true, flags: JSON_THROW_ON_ERROR);
$atlas = json_decode((string) file_get_contents($source . DIRECTORY_SEPARATOR . "textures" . DIRECTORY_SEPARATOR . "item_texture.json"), true, flags: JSON_THROW_ON_ERROR);
$languagesPath = $source . DIRECTORY_SEPARATOR . "texts" . DIRECTORY_SEPARATOR . "languages.json";
$languages = json_decode((string) file_get_contents($languagesPath), true, flags: JSON_THROW_ON_ERROR);
$translationsPath = $source . DIRECTORY_SEPARATOR . "texts" . DIRECTORY_SEPARATOR . "en_US.lang";
if(!is_array($manifest) || !is_array($manifest["header"] ?? null) || !is_array($manifest["modules"] ?? null) || count($manifest["modules"]) !== 1 || !is_array($manifest["modules"][0] ?? null)){
	throw new RuntimeException("The AddFoods pack manifest has an invalid structure");
}
$headerUuid = $manifest["header"]["uuid"] ?? null;
$moduleUuid = $manifest["modules"][0]["uuid"] ?? null;
if(!is_string($headerUuid) || !is_string($moduleUuid) || !preg_match('/^[0-9a-f-]{36}$/i', $headerUuid) || !preg_match('/^[0-9a-f-]{36}$/i', $moduleUuid) || strtolower($headerUuid) === strtolower($moduleUuid)){
	throw new RuntimeException("The AddFoods pack must use two distinct valid UUIDs");
}
if(!is_array($atlas) || !is_array($atlas["texture_data"] ?? null)){
	throw new RuntimeException("The item texture atlas has an invalid structure");
}
$expectedTextures = [
	"addfoods:beef_steak" => "beef_steak",
	"addfoods:chesse" => "cheese",
	"addfoods:pizza" => "pizza",
	"addfoods:sandwich" => "sandwich",
	"addfoods:tacos" => "tacos",
	"addfoods:cheesecake" => "cheesecake",
	"addfoods:donut" => "donut",
	"addfoods:kinder" => "kinder",
	"addfoods:pepperoni" => "pepperoni"
];
foreach($expectedTextures as $key => $fileName){
	$entry = $atlas["texture_data"][$key] ?? null;
	$texture = is_array($entry) ? ($entry["textures"] ?? null) : null;
	if(!is_string($texture) || !is_file($source . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $texture) . ".png")){
		throw new RuntimeException("The item texture atlas references a missing $fileName texture under $key");
	}
}
$expectedTranslations = [
	"item.addfoods:beef_steak" => "Beef Steak",
	"item.addfoods:chesse" => "Cheese",
	"item.addfoods:pizza" => "Pizza",
	"item.addfoods:sandwich" => "Sandwich",
	"item.addfoods:tacos" => "Tacos",
	"item.addfoods:cheesecake" => "Cheesecake",
	"item.addfoods:donut" => "Donut",
	"item.addfoods:kinder" => "Kinder",
	"item.addfoods:pepperoni" => "Pepperoni"
];
if(!is_array($languages) || !in_array("en_US", $languages, true)){
	throw new RuntimeException("The resource pack must declare its English (US) language");
}
$translationLines = file($translationsPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
if($translationLines === false){
	throw new RuntimeException("The English translation file is missing or unreadable");
}
$translations = [];
foreach($translationLines as $line){
	$parts = explode("=", $line, 2);
	if(count($parts) !== 2 || $parts[0] === "" || $parts[1] === ""){
		throw new RuntimeException("The English translation file contains an invalid entry");
	}
	$translations[$parts[0]] = $parts[1];
}
foreach($expectedTranslations as $key => $value){
	if(($translations[$key] ?? null) !== $value){
		throw new RuntimeException("The English translation for $key is missing or incorrect");
	}
}
$zip = new ZipArchive();
if($zip->open($archivePath) !== true){
	throw new RuntimeException("Build the AddFoods resource pack before validating it");
}
foreach(["manifest.json", "textures/item_texture.json", "texts/languages.json", "texts/en_US.lang", "LICENSE"] as $entry){
	if($zip->locateName($entry) === false){
		$zip->close();
		throw new RuntimeException("The resource pack archive is missing $entry");
	}
}
foreach([
	"texts/languages.json" => file_get_contents($languagesPath),
	"texts/en_US.lang" => file_get_contents($translationsPath)
] as $entry => $expectedContents){
	if(!is_string($expectedContents) || !is_string($actualContents = $zip->getFromName($entry)) || !hash_equals($expectedContents, $actualContents)){
		$zip->close();
		throw new RuntimeException("The resource pack archive does not contain the current $entry file");
	}
}
$zip->close();
fwrite(STDOUT, "AddFoods resource pack manifest, atlas, textures, and translations are valid.\n");
