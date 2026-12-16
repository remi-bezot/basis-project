<?php

namespace Core\model\modelSendDatasController\interfaces;

interface UserRightsInterface
{
    public function isAdmin($loggedUser);
    public function isUser($loggedUser);
}