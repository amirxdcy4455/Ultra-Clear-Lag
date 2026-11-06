<?php

declare(strict_types=1);

namespace Amirxd\ClearLag\Utils;

use pocketmine\utils\Config;

class Settings {

    private const DEFAULT_CLEARABLE_ENTITIES = ["item"];
    private const SUPPORTED_ENTITY_TYPES = [
        "item",
        "arrow",
        "snowball",
        "egg",
        "ender_pearl",
        "xp_orb"
    ];

    private Config $config;
    private array $data;

    public function __construct(Config $config) {
        $this->config = $config;
        $this->data = $config->getAll();
    }

    public function getClearItemsTimer(): int {
        $timer = $this->data["clear-item-timer"] ?? 300;

        if (!is_numeric($timer)) {
            return 300;
        }

        return max(1, min(86400, (int) $timer));
    }

    public function getWarningTime(): int {
        $warningTime = $this->data["warning-time"] ?? 30;

        if (!is_numeric($warningTime)) {
            return min(30, $this->getClearItemsTimer() - 1);
        }

        $warningTime = max(0, (int) $warningTime);

        // A warning at or beyond the interval would never be reached.
        return min($warningTime, $this->getClearItemsTimer() - 1);
    }

    public function getClearableEntities(): array {
        $configured = $this->data["clearable-entities"] ?? self::DEFAULT_CLEARABLE_ENTITIES;

        if (!is_array($configured)) {
            return self::DEFAULT_CLEARABLE_ENTITIES;
        }

        $normalized = [];

        foreach ($configured as $type) {
            if (!is_string($type)) {
                continue;
            }

            $type = strtolower(trim($type));

            if (in_array($type, self::SUPPORTED_ENTITY_TYPES, true)) {
                $normalized[$type] = $type;
            }
        }

        return array_values($normalized);
    }

    public function getExemptWorlds(): array {
        $configured = $this->data["exempt-worlds"] ?? [];

        if (!is_array($configured)) {
            return [];
        }

        $worlds = [];

        foreach ($configured as $worldName) {
            if (is_string($worldName) && trim($worldName) !== "") {
                $worlds[] = trim($worldName);
            }
        }

        return array_values(array_unique($worlds));
    }

    public function save(): void {
        $this->config->setAll($this->data);
        $this->config->save();
    }
}
