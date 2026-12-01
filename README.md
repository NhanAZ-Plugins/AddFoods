# AddFoodsMods

AddFoodsMods registers nine custom food items through the Customies item registry. It sends its resource pack to connecting clients. The plugin does not register crafting recipes.

## Requirements

- Axolotl-MP with Customies installed.
- PHP 8.4.

## Install

1. Build or download `AddFoodsMods.phar`.
2. Place it in the server `plugins/` directory.
3. Restart the server and accept the AddFoodsMods resource pack.

Customies must load before AddFoodsMods. The plugin metadata declares this dependency.

## Items

The pack provides icons for beef steak, cheese, pizza, sandwich, tacos, cheesecake, donut, Kinder, and pepperoni. Food nutrition and saturation values match between the server item classes and the Bedrock item components.

The foods appear in the vanilla Miscellaneous Foods group under Items.

The registered cheese identifier remains `addfoods:chesse` to preserve existing item data. Its texture key is `cheese`.

## Development

Install Composer dependencies and check out ResourcePackManager commit [`b8e0657`](https://github.com/AxolotlBucketLabs/ResourcePackManager/tree/b8e065754b92e6a98c2db7ce9a3d3182e6fce7c0) into `virions/ResourcePackManager`. Set `CUSTOMIES_ROOT` and `AXOLOTL_POCKETMINE_ROOT` to compatible source checkouts, then run `composer run check`. GitHub Actions also builds the PHAR with AxolotlBucketLabs/DevTools. At startup, ResourcePackManager compiles and registers the pack from `resources/AddFoodsMods/`, which matches the plugin name in `plugin.yml`.

The resource pack source uses standard Bedrock paths under `resources/AddFoodsMods/`.

## License

The plugin source and included pack are distributed under GPL-3.0-only. See [LICENSE](LICENSE) and [asset attribution](ASSET_ATTRIBUTION.md).
