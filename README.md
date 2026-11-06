# UltraClearLag

A configurable entity cleanup plugin for PocketMine-MP 5.

## Features

- Automatic cleanup on a configurable interval.
- Countdown warning before each cleanup.
- Exempt worlds that are never cleared.
- Selective cleanup for dropped items, arrows, snowballs, eggs, ender pearls and experience orbs.
- Separate counts for dropped items and other entities.

## Installation

1. Place the plugin PHAR in the server's `plugins/` directory.
2. Start the server once to generate the configuration.
3. Edit `plugin_data/UltraClearLag/settings.yml`.
4. Restart the server or reload the plugin using your normal server maintenance procedure.

## Configuration

```yaml
# Time between automatic clear cycles, in seconds.
clear-item-timer: 300

# Warning seconds before clearing. Set to 0 to disable.
warning-time: 30

# Entity types to remove.
clearable-entities:
  - "item"
  # - "arrow"
  # - "snowball"
  # - "egg"
  # - "ender_pearl"
  # - "xp_orb"

# World folder names excluded from cleanup.
exempt-worlds:
  - "spawn"
```

Supported entity values are `item`, `arrow`, `snowball`, `egg`, `ender_pearl` and `xp_orb`.

The timer runs once per second. The clear interval is measured in seconds, not in scheduler executions. Exempt worlds are excluded from both clearing and item-count reporting.

## Requirements

- PocketMine-MP 5.x
- PHP version supported by your PocketMine-MP build

## License

MIT
