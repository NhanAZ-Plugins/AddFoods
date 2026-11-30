# AddFoodsMods

AddFoodsMods registers nine custom food items through the Customies item registry. It sends its resource pack to connecting clients. The plugin does not register crafting recipes.

## Requirements

- Axolotl-MP with Customies installed.
- PHP 8.4 or 8.5.

## Install

1. Build or download `AddFoodsMods.phar`.
2. Place it in the server `plugins/` directory.
3. Restart the server and accept the AddFoodsMods resource pack.

Customies must load before AddFoodsMods. The plugin metadata declares this dependency.

## Items

The pack provides icons for beef steak, cheese, pizza, sandwich, tacos, cheesecake, donut, Kinder, and pepperoni. Food nutrition and saturation values match between the server item classes and the Bedrock item components.

The registered cheese identifier remains `addfoods:chesse` to preserve existing item data. Its texture key is `cheese`.

## Development

Install Composer dependencies, set `CUSTOMIES_ROOT` and `AXOLOTL_POCKETMINE_ROOT` to compatible source checkouts, then run `composer run check`. The repository's GitHub Actions workflow also builds and inspects the PHAR with AxolotlBucketLabs/DevTools.

The resource pack source is in `resources/pack_foods`. Build it with `composer run build:pack`.

## License

The plugin source and included pack are distributed under GPL-3.0-only. See [LICENSE](LICENSE) and [asset attribution](ASSET_ATTRIBUTION.md).
