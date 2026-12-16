<?php

if ($userRights->isUser() OR $userRights->isAdmin()) {
    echo'<div id="emailLeftMenu">
    <div class="emailStatic"></div>
    <div class="emailFolder"></div>
    </div>
    <div id="emailShow"></div>';
} else {
    echo'interdit d\'accès';
}