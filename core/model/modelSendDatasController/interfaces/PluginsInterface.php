<?php

namespace Core\model\modelSendDatasController\interfaces;

interface PluginsInterface
{
    public function pluginIdArray(): array;
    public function pluginsId(): string;
    public function pluginsNumber();
}