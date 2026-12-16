<?php
$createBlogPages = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'blog_pages`
    (
    `blog_pages_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `blog_pages_url` varchar(250) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `blog_pages_created` datetime(6) NOT NULL,
    `blog_pages_updated` datetime(6) DEFAULT NULL,
    `blog_pages_featured`int DEFAULT NULL,
    `blog_pages_structural_data` int NOT NULL,
    PRIMARY KEY (`blog_pages_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createBlogPages);

$createBlogSetup = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'blog_setup`
    (
    `blog_setup_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `blog_setup_key_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `blog_setup_value` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`blog_setup_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createBlogSetup);

    $createBlogCategory = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'blog_category`
    (
    `blog_category_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `blog_category_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `blog_category_country_language` int NOT NULL,
    `blog_category_order` int NOT NULL,
    `blog_category_status` int NOT NULL,
    `blog_category_subgroup` int NOT NULL,
    `blog_category_level` int NOT NULL,
    `blog_category_left` int NOT NULL,
    `blog_category_right` int NOT NULL,
    PRIMARY KEY (`blog_category_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createBlogCategory);

$createBlogCategoryMessages = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'blog_category_messages`
    (
    `blog_category_messages_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `blog_category_messages_pages` int NOT NULL,
    `blog_category_messages_category` int NOT NULL,
    PRIMARY KEY (`blog_category_messages_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createBlogCategoryMessages);

$createBlogMessagesComments = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'blog_messages_comments`
    (
    `blog_messages_comments_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `blog_messages_comments_username` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `blog_messages_comments_coutry_language` int NOT NULL,
    `blog_messages_comments_comment` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `blog_messages_comments_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `blog_messages_comments_pages` int NOT NULL,
    `blog_messages_comments_status` int NOT NULL DEFAULT "0",
    PRIMARY KEY (`blog_messages_comments_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createBlogMessagesComments);

    $createBlogStaticTranslation = $db->query('CREATE TABLE IF NOT EXISTS `'.$prefix.'blog_static_translation`
    (
    `blog_static_translation_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `blog_static_translation_key_word` int NOT NULL,
    `blog_static_translation_translation` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `blog_static_translation_section` int NOT NULL,
    `blog_static_translation_country_language` int NOT NULL,
    PRIMARY KEY (`blog_static_translation_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createBlogStaticTranslation);