<?php

$createMessages = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'members`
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

unset($createMessages);

$createCssSize = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'css_size`
    (
    `css_size_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `css_size_mini` int NOT NULL,
    `css_size_maxi` int NOT NULL,
    `css_variable_size` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`css_size_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createCssSize);

$createMedia = $db->query('CREATE TABLE IF NOT EXISTS `' . prefix . 'media`
    (
    `media_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `media_name` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`media_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createMedia);

$createRights = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'rights`
    (
    `rights_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `rights_name` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`rights_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createRights);

$createStatus = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'status`
    (
    `status_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `status_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`status_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createStatus);

$createTypeExtension = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'type_extension`
    (
    `type_extension_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `type_extension_name` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`type_extension_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createTypeExtension);

$createCountry = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'country`
    (
    `country_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `country_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `country_abbreviated` varchar(5) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `country_status` int NOT NULL,
    PRIMARY KEY (`country_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createCountry);

$createLanguage = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'language`
    (
    `language_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `language_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `language_abbreviated` varchar(5) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `language_status` int NOT NULL,
    PRIMARY KEY (`language_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createLanguage);

$createCountryLangage = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'country_language`
    (
    `country_language_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `country_language_language` int NOT NULL,
    `country_language_country` int NOT NULL,
    `country_language_abbreviated` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `country_language_status` int NOT NULL,
    `country_language_default` int NOT NULL,
    PRIMARY KEY (`country_language_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createCountryLangage);

$createStructuralPart = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'structural_part`
    (
    `structural_part_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `structural_part_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_part_value` int NOT NULL,
    PRIMARY KEY (`structural_part_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createStructuralPart);

$createStructuralCutting = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'structural_division`
    (
    `structural_division_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `structural_division_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`structural_division_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createStructuralCutting);

$createSubstructuralCutting = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'substructural_division`
    (
    `substructural_division_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `subtructural_cutting_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `subtructural_cutting_principal` int NOT NULL,
    `subtructural_cutting_order` int NOT NULL DEFAULT '0',
    PRIMARY KEY (`substructural_division_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");

unset($createSubstructuralCutting);

$createStructuralSection = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'structural_section`
    (
    `structural_section_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `structural_section_key_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`structural_section_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");

unset($createStructuralSection);

$createStructuralSectionTranslation = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'structural_section_translation`
    (
    `structural_section_translation_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `structural_section_translation_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_section_translation_coutry_language` int NOT NULL,
    `structural_section_translation_key` int NOT NULL,
    PRIMARY KEY (`substructural_division_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");

unset($createStructuralSectionTranslation);

$createPlugins = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'plugins`
    (
    `plugins_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `plugins_folder` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_path` varchar(150) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_status` int NOT NULL DEFAULT '1',
    `plugins_default` int NOT NULL DEFAULT '0',
    `plugins_type` int NOT NULL,
    PRIMARY KEY (`plugins_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");

unset($createPlugins);

$createPluginsTranslation = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'plugins_translation`
    (
    `plugins_translation_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `plugins_translation_plugin` int NOT NULL,
    `plugins_translation_country_langage` int NOT NULL,
    `plugins_translation_url` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_translation_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`plugins_translation_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createPluginsTranslation);

$createPluginsElements = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'plugins_elements`
    (
    `plugins_elements_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `plugins_elements_url` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_elements_path` varchar(150) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_elements_plugin` int NOT NULL,
    `plugins_elements_part` int NOT NULL,
    `plugins_elements_structural_division` int NOT NULL,
    `plugins_elements_under_cutting` int NOT NULL,
    `plugins_elements_type_extension` int NOT NULL,
    `plugins_elements_subextension` int NOT NULL,
    `plugins_elements_status` int NOT NULL DEFAULT '1',
    `plugins_elements_order` int NOT NULL,
    `plugins_elements_feature` int NOT NULL DEFAULT '0',
    `plugins_elements_display` int NOT NULL DEFAULT '0',
    `plugins_elements_load` int NOT NULL DEFAULT '0',
    PRIMARY KEY (`plugins_elements_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");

unset($createPluginsElements);

$createPluginsElementsCss = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'plugins_elements_css`
    (
    `plugins_elements_css_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `plugins_elements_css_url` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_elements_css_path` varchar(150) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `plugins_elements_css_plugin` int NOT NULL,
    `plugins_elements_css_part` int NOT NULL,
    `plugins_elements_css_structural_division` int NOT NULL,
    `plugins_elements_css_under_cutting` int NOT NULL,
    `plugins_elements_css_type_extension` int NOT NULL,
    `plugins_elements_css_subextension` int NOT NULL,
    `plugins_elements_css_status` int NOT NULL,
    `plugins_elements_css_order` int NOT NULL,
    `plugins_elements_css_feature` int NOT NULL,
    `plugins_elements_css_display` int NOT NULL,
    `plugins_elements_css_load` int NOT NULL,
    PRIMARY KEY (`plugins_elements_css_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createPluginsElementsCss);

$createMenuLayout = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'menu_layout`
    (
    `menu_layout_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `menu_layout_key_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `menu_layout_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`menu_layout_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");

unset($createMenuLayout);

$createMenu = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'menu`
    (
    `menu_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `menu_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `menu_order` int NOT NULL,
    `menu_level` int NOT NULL,
    `menu_parent` int NOT NULL,
    `menu_plugins` int NOT NULL,
    `menu_pages` int NOT NULL,
    `menu_disposition` int NOT NULL,
    `menu_country_langages` int NOT NULL,
    `menu_group` int NOT NULL,
    `menu_url` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `menu_rights` int NOT NULL,
    `menu_status` int NOT NULL,
    PRIMARY KEY (`menu_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");

unset($createMenu);

$createStructuralData = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'structural_data`
    (
    `structural_data_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `structural_data_file` varchar(200) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_url` varchar(250) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_meta_title` varchar(70) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_meta_description` varchar(300) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_page_title` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_message` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_country_langage` int NOT NULL,
    `structural_data_canonical` int NOT NULL,
    `structural_data_group` int NOT NULL,
    `structural_data_status` int NOT NULL DEFAULT '2',
    `structural_data_home` int NOT NULL,
    `structural_data_indexation_status` int NOT NULL DEFAULT '1',
    `structural_data_plugin_id` int NOT NULL,
    PRIMARY KEY (`structural_data_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");

unset($createStructuralData);

$createStructuralDataConfiguration = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'structural_data_configuration`
    (
    `structural_data_configuration_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `structural_data_configuration_key_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    PRIMARY KEY (`structural_data_configuration_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createStructuralDataConfiguration);

$createStructuralDataConfigurationTranslate = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'structural_data_configuration_translate`
    (
    `structural_data_configuration_translate_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `structural_data_configuration_translate_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_configuration_translate_country_langage` int NOT NULL,
    `structural_data_configuration_translate_key` int NOT NULL,
    PRIMARY KEY (`structural_data_configuration_translate_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createStructuralDataConfigurationTranslate);

$createStructuralDataDrafts = $db->query("CREATE TABLE IF NOT EXISTS `'.$prefix.'structural_data_drafts`
    (
    `structural_data_drafts_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `structural_data_drafts_file` varchar(200) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_drafts_url` varchar(250) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_drafts_meta_title` varchar(70) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_drafts_meta_description` varchar(300) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_drafts_page_title` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_drafts_message` mediumtext CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `structural_data_drafts_country_langage` int NOT NULL,
    `structural_data_drafts_canonical` int NOT NULL,
    `structural_data_drafts_group` int NOT NULL,
    `structural_data_drafts_status` int NOT NULL DEFAULT '2',
    `structural_data_drafts_home` int NOT NULL,
    `structural_data_drafts_indexation_status` int NOT NULL DEFAULT '1',
    `structural_data_drafts_plugin_id` int NOT NULL,
    PRIMARY KEY (`structural_data_drafts_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci");

unset($createStructuralDataDrafts);

$createStaticTranslation = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'static_translation`
    (
    `static_translation_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `static_translation_key` int NOT NULL,
    `static_translation_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `static_translation_section` int NOT NULL,
    `static_translation_country_langage` int NOT NULL,
    PRIMARY KEY (`static_translation_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createStaticTranslation);

$createAdminTranslation = $db->query('CREATE TABLE IF NOT EXISTS `' . $prefix . 'admin_translation`
    (
    `admin_translation_id` int NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `admin_translation_key` int NOT NULL,
    `admin_translation_word` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
    `admin_translation_section` int NOT NULL,
    `admin_translation_country_langage` int NOT NULL,
    PRIMARY KEY (`admin_translation_id`)
    )
    ENGINE = InnoDB CHARACTER SET utf8 COLLATE utf8_general_ci');

unset($createStaticTranslation);

//si page uniquement include pages
    
    //si blog uniquement include blog
    
    //si page prio + blog include page+blog
    
    //si blog prio + site include blog+page