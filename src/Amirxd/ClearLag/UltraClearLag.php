<?php

declare(strict_types=1);

namespace Amirxd\ClearLag;

use Amirxd\ClearLag\Manage\ClearManager;
use Amirxd\ClearLag\Utils\Settings;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\Config;
use pocketmine\utils\SingletonTrait;
use RuntimeException;

class UltraClearLag extends PluginBase {

    use SingletonTrait;

    private ClearManager $clearManager;
    private Settings $settingManager;
    private Config $settingConfig;

    public function onLoad(): void {
        self::setInstance($this);
    }

    public function onEnable(): void {
        $this->getLogger()->info("§aEnabling UltraClearLag...");

        $this->initializeConfigs();
        $this->initializeManagers();
        $this->startTasks();

        $this->getLogger()->info("§aUltraClearLag enabled!");
    }

    private function initializeConfigs(): void {
        $dataFolder = $this->getDataFolder();

        if (!is_dir($dataFolder) && !mkdir($dataFolder, 0777, true) && !is_dir($dataFolder)) {
            throw new RuntimeException("Unable to create plugin data folder: " . $dataFolder);
        }

        $this->saveResource("settings.yml");
        $this->settingConfig = new Config($dataFolder . "settings.yml", Config::YAML);
    }

    private function initializeManagers(): void {
        $this->settingManager = new Settings($this->settingConfig);
        $this->clearManager = new ClearManager($this);
    }

    private function startTasks(): void {
        $this->clearManager->startClearTasks();
    }

    public function getClearManager(): ClearManager {
        return $this->clearManager;
    }

    public function getSettingManager(): Settings {
        return $this->settingManager;
    }

    public function onDisable(): void {
        $this->getLogger()->info("§cUltraClearLag disabled!");
    }
}
