<?php

declare(strict_types=1);

namespace Amirxd\ClearLag\Tasks;

use Amirxd\ClearLag\Manage\ClearManager;
use Amirxd\ClearLag\UltraClearLag;
use pocketmine\scheduler\Task;

class ClearItemTask extends Task {

    private UltraClearLag $plugin;
    private ClearManager $clearManager;
    private int $secondsLeft;
    private int $warningTime;

    public function __construct(UltraClearLag $plugin, ClearManager $clearManager) {
        $this->plugin = $plugin;
        $this->clearManager = $clearManager;
        $this->secondsLeft = $plugin->getSettingManager()->getClearItemsTimer();
        $this->warningTime = $plugin->getSettingManager()->getWarningTime();
    }

    public function onRun(): void {
        // This task is scheduled every 20 ticks, so one invocation equals one second.
        $this->secondsLeft = max(0, $this->secondsLeft - 1);

        if ($this->warningTime > 0 && $this->secondsLeft === $this->warningTime) {
            $this->broadcastWarning($this->warningTime);
        }

        if ($this->secondsLeft > 0) {
            return;
        }

        $result = $this->clearManager->DoClear();
        $this->broadcastCleared($result["items"], $result["entities"]);

        // Read the latest setting so runtime config edits take effect next cycle.
        $this->secondsLeft = $this->plugin->getSettingManager()->getClearItemsTimer();
        $this->warningTime = $this->plugin->getSettingManager()->getWarningTime();
    }

    private function broadcastWarning(int $time): void {
        $message = "§c[§6ClearLag§c] §fClearing configured entities in §e{$time}§f seconds!";
        $this->plugin->getServer()->broadcastMessage($message);
    }

    private function broadcastCleared(int $items, int $entities): void {
        $total = $items + $entities;

        $message = "§a[§6ClearLag§a] §fCleared §e{$items} §fitems and "
            . "§e{$entities} §fentities (§e{$total} §ftotal)!";

        $this->plugin->getServer()->broadcastMessage($message);
    }
}
