<?php

namespace Core\hybrid\src\model\interfaces;

interface UserRightsInterface
{
    public function isAdmin($loggedUser);
    public function isUser($loggedUser);
}