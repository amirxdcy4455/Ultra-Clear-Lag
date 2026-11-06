<?php

declare(strict_types=1);

namespace Amirxd\ClearLag\Manage;

use Amirxd\ClearLag\Tasks\ClearItemTask;
use Amirxd\ClearLag\UltraClearLag;
use pocketmine\entity\Entity;
use pocketmine\entity\object\ExperienceOrb;
use pocketmine\entity\object\ItemEntity;
use pocketmine\entity\projectile\Arrow;
use pocketmine\entity\projectile\Egg;
use pocketmine\entity\projectile\EnderPearl;
use pocketmine\entity\projectile\Snowball;
use pocketmine\world\World;

class ClearManager {

    private UltraClearLag $plugin;

    public function __construct(UltraClearLag $plugin) {
        $this->plugin = $plugin;
    }

    public function startClearTasks(): void {
        $interval = $this->plugin->getSettingManager()->getClearItemsTimer();

        // The countdown task measures seconds, so it must run every 20 ticks.
        $this->plugin->getScheduler()->scheduleRepeatingTask(
            new ClearItemTask($this->plugin, $this),
            20
        );

        $this->plugin->getLogger()->info(
            "§7Clear task started (§e" . $interval . "s§7 interval)"
        );
    }

    /**
     * Clears each configured entity once and returns separate item/entity counts.
     *
     * @return array{items: int, entities: int, total: int}
     */
    public function DoClear(): array {
        $itemsCleared = 0;
        $entitiesCleared = 0;
        $clearableTypes = $this->plugin->getSettingManager()->getClearableEntities();

        foreach ($this->getAllWorlds() as $world) {
            if ($this->isSafeWorld($world)) {
                continue;
            }

            foreach ($world->getEntities() as $entity) {
                if (!$this->shouldClearEntity($entity, $clearableTypes)) {
                    continue;
                }

                if ($entity instanceof ItemEntity) {
                    $itemsCleared++;
                } else {
                    $entitiesCleared++;
                }

                $entity->close();
            }
        }

        return [
            "items" => $itemsCleared,
            "entities" => $entitiesCleared,
            "total" => $itemsCleared + $entitiesCleared
        ];
    }

    public function clearAllItems(): int {
        $count = 0;

        foreach ($this->getAllWorlds() as $world) {
            if ($this->isSafeWorld($world)) {
                continue;
            }

            foreach ($world->getEntities() as $entity) {
                if (!$entity instanceof ItemEntity) {
                    continue;
                }

                $entity->close();
                $count++;
            }
        }

        return $count;
    }

    /**
     * Clears configured non-item entities. Dropped items are handled separately
     * by clearAllItems() and are not counted twice.
     */
    public function clearAllEntities(): int {
        $count = 0;
        $clearableTypes = $this->plugin->getSettingManager()->getClearableEntities();

        foreach ($this->getAllWorlds() as $world) {
            if ($this->isSafeWorld($world)) {
                continue;
            }

            foreach ($world->getEntities() as $entity) {
                if (
                    $entity instanceof ItemEntity
                    || !$this->shouldClearEntity($entity, $clearableTypes)
                ) {
                    continue;
                }

                $entity->close();
                $count++;
            }
        }

        return $count;
    }

    private function shouldClearEntity(Entity $entity, array $clearableTypes): bool {
        foreach ($clearableTypes as $type) {
            switch ($type) {
                case "item":
                    if ($entity instanceof ItemEntity) {
                        return true;
                    }
                    break;

                case "arrow":
                    if ($entity instanceof Arrow) {
                        return true;
                    }
                    break;

                case "snowball":
                    if ($entity instanceof Snowball) {
                        return true;
                    }
                    break;

                case "egg":
                    if ($entity instanceof Egg) {
                        return true;
                    }
                    break;

                case "ender_pearl":
                    if ($entity instanceof EnderPearl) {
                        return true;
                    }
                    break;

                case "xp_orb":
                    if ($entity instanceof ExperienceOrb) {
                        return true;
                    }
                    break;
            }
        }

        return false;
    }

    private function isSafeWorld(World $world): bool {
        return in_array(
            $world->getFolderName(),
            $this->plugin->getSettingManager()->getExemptWorlds(),
            true
        );
    }

    /**
     * @return World[]
     */
    private function getAllWorlds(): array {
        return $this->plugin->getServer()->getWorldManager()->getWorlds();
    }

    public function getItemCount(): int {
        $count = 0;

        foreach ($this->getAllWorlds() as $world) {
            if ($this->isSafeWorld($world)) {
                continue;
            }

            foreach ($world->getEntities() as $entity) {
                if ($entity instanceof ItemEntity) {
                    $count++;
                }
            }
        }

        return $count;
    }
}
