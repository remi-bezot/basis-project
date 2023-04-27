<?php
$prefix = PREFIX;

$createMessages = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'members`
    (
    `members_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `members_last connection` datetime(6) NOT NULL,
    `members_username` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `members_password` varchar(300) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `members_password_new` varchar(300) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `members_last_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `members_first_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `members_email` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `members_confirm_key` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `members_status_member` int DEFAULT "1",
    `members_status_email` int DEFAULT "1",
    `members_type` int NOT NULL,
    `members_rights` int DEFAULT "2",
    PRIMARY KEY (`members_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');