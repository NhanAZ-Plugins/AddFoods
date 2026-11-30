<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$source = $root . DIRECTORY_SEPARATOR . "resources" . DIRECTORY_SEPARATOR . "pack_foods";
$outputDirectory = $root . DIRECTORY_SEPARATOR . "build";
$output = $outputDirectory . DIRECTORY_SEPARATOR . "AddFoods_RP.mcpack";
$manifestPath = $source . DIRECTORY_SEPARATOR . "manifest.json";
$manifestBytes = file_get_contents($manifestPath);
if($manifestBytes === false){
	throw new RuntimeException("Could not read the resource pack manifest");
}
$manifest = json_decode($manifestBytes, true, flags: JSON_THROW_ON_ERROR);
if(!is_array($manifest) || !is_array($manifest["header"] ?? null) || !is_string($manifest["header"]["uuid"] ?? null)){
	throw new RuntimeException("The resource pack manifest is missing its header UUID");
}
if(!class_exists(ZipArchive::class)){
	throw new RuntimeException("The PHP zip extension is required to build the resource pack");
}
if(!is_dir($outputDirectory) && !mkdir($outputDirectory, 0755, true) && !is_dir($outputDirectory)){
	throw new RuntimeException("Could not create the AddFoods build directory");
}
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source, RecursiveDirectoryIterator::SKIP_DOTS));
$files = [];
foreach($iterator as $file){
	if($file instanceof SplFileInfo && $file->isFile()){
		$files[] = $file->getPathname();
	}
}
sort($files, SORT_STRING);
if(!in_array($manifestPath, $files, true)){
	throw new RuntimeException("The source pack has no manifest.json");
}
$zip = new ZipArchive();
$result = $zip->open($output, ZipArchive::CREATE | ZipArchive::OVERWRITE);
if($result !== true){
	throw new RuntimeException("Could not open the resource pack archive (ZipArchive error $result)");
}
foreach($files as $file){
	$archivePath = str_replace(DIRECTORY_SEPARATOR, "/", substr($file, strlen($source) + 1));
	if(!$zip->addFile($file, $archivePath) || !$zip->setMtimeName($archivePath, 315532800)){
		$zip->close();
		throw new RuntimeException("Could not add $archivePath to the resource pack");
	}
}
if(!$zip->close()){
	throw new RuntimeException("Could not finalize the resource pack archive");
}
$archive = new ZipArchive();
if($archive->open($output) !== true){
	throw new RuntimeException("The generated resource pack is not a valid ZIP archive");
}
$packedManifest = $archive->getFromName("manifest.json");
$archive->close();
if(!is_string($packedManifest) || !hash_equals($manifestBytes, $packedManifest)){
	throw new RuntimeException("The generated archive does not contain the source manifest");
}
fwrite(STDOUT, "Built " . basename($output) . " (" . count($files) . " files).\n");
