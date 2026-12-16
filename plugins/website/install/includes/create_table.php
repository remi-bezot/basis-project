<?php
$createWebsite = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'website_pages`
    (
    `website_pages_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `website_pages_url` varchar(250) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `website_pages_structural_data` int NOT NULL,
    PRIMARY KEY (`website_pages_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createWebsite);