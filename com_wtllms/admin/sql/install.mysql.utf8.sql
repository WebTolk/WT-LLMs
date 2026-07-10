CREATE TABLE IF NOT EXISTS `#__wtllms_llmstxt` (
    `id` int NOT NULL AUTO_INCREMENT,
    `asset_id` int unsigned NOT NULL DEFAULT 0,
    `title` varchar(255) NOT NULL DEFAULT 'llms.txt',
    `llms_txt` mediumtext,
    `last_generated_at` datetime DEFAULT NULL,
    `created` datetime NOT NULL,
    `created_by` int unsigned NOT NULL DEFAULT 0,
    `modified` datetime DEFAULT NULL,
    `modified_by` int unsigned NOT NULL DEFAULT 0,
    `checked_out` int unsigned DEFAULT NULL,
    `checked_out_time` datetime DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_asset_id` (`asset_id`),
    KEY `idx_created_by` (`created_by`),
    KEY `idx_checked_out` (`checked_out`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__wtllms_profiles` (
    `id` int NOT NULL AUTO_INCREMENT,
    `language` char(7) NOT NULL DEFAULT '*',
    `site` varchar(255) NOT NULL DEFAULT '',
    `profile_name` varchar(255) NOT NULL DEFAULT '',
    `profile_description` text,
    `profile_type` varchar(64) NOT NULL DEFAULT '',
    `audience` varchar(255) NOT NULL DEFAULT '',
    `same_as` text,
    `use_schema_org` tinyint NOT NULL DEFAULT 0,
    `country` varchar(255) NOT NULL DEFAULT '',
    `regions` varchar(255) NOT NULL DEFAULT '',
    `cities` varchar(255) NOT NULL DEFAULT '',
    `service_area` varchar(255) NOT NULL DEFAULT '',
    `is_location_bound` tinyint NOT NULL DEFAULT 0,
    `contacts_use_menu_item` tinyint NOT NULL DEFAULT 0,
    `contacts_menu_item` int unsigned NOT NULL DEFAULT 0,
    `contacts_primary_url` varchar(1024) NOT NULL DEFAULT '',
    `offices_json` mediumtext,
    `ai_usage_guidelines` text,
    `do_not_claim` text,
    `preferred_sources` text,
    `fallback_behavior` text,
    `extensions_json` mediumtext,
    `raw_json_override` tinyint NOT NULL DEFAULT 0,
    `raw_json` mediumtext,
    `created` datetime NOT NULL,
    `created_by` int unsigned NOT NULL DEFAULT 0,
    `modified` datetime DEFAULT NULL,
    `modified_by` int unsigned NOT NULL DEFAULT 0,
    `checked_out` int unsigned DEFAULT NULL,
    `checked_out_time` datetime DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_language` (`language`),
    KEY `idx_checked_out` (`checked_out`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__wtllms_intents` (
    `id` int NOT NULL AUTO_INCREMENT,
    `intent_key` varchar(191) NOT NULL DEFAULT '',
    `title` varchar(255) NOT NULL DEFAULT '',
    `category` varchar(64) NOT NULL DEFAULT '',
    `user_questions` mediumtext,
    `priority` varchar(16) NOT NULL DEFAULT 'medium',
    `notes` text,
    `state` tinyint NOT NULL DEFAULT 1,
    `ordering` int NOT NULL DEFAULT 0,
    `created` datetime NOT NULL,
    `created_by` int unsigned NOT NULL DEFAULT 0,
    `modified` datetime DEFAULT NULL,
    `modified_by` int unsigned NOT NULL DEFAULT 0,
    `checked_out` int unsigned DEFAULT NULL,
    `checked_out_time` datetime DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `idx_intent_key` (`intent_key`),
    KEY `idx_state` (`state`),
    KEY `idx_ordering` (`ordering`),
    KEY `idx_checked_out` (`checked_out`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__wtllms_pages` (
    `id` int NOT NULL AUTO_INCREMENT,
    `page_key` varchar(191) NOT NULL DEFAULT '',
    `title` varchar(255) NOT NULL DEFAULT '',
    `use_menu_item` tinyint NOT NULL DEFAULT 1,
    `menu_item_id` int unsigned NOT NULL DEFAULT 0,
    `url` varchar(1024) NOT NULL DEFAULT '',
    `summary` text,
    `page_type` varchar(64) NOT NULL DEFAULT '',
    `intent_ids` mediumtext,
    `priority` varchar(16) NOT NULL DEFAULT 'medium',
    `is_primary` tinyint NOT NULL DEFAULT 0,
    `state` tinyint NOT NULL DEFAULT 1,
    `ordering` int NOT NULL DEFAULT 0,
    `created` datetime NOT NULL,
    `created_by` int unsigned NOT NULL DEFAULT 0,
    `modified` datetime DEFAULT NULL,
    `modified_by` int unsigned NOT NULL DEFAULT 0,
    `checked_out` int unsigned DEFAULT NULL,
    `checked_out_time` datetime DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `idx_page_key` (`page_key`),
    KEY `idx_menu_item_id` (`menu_item_id`),
    KEY `idx_state` (`state`),
    KEY `idx_ordering` (`ordering`),
    KEY `idx_checked_out` (`checked_out`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `#__wtllms_llmstxt`
    (`id`, `title`, `llms_txt`, `created`, `created_by`, `modified`, `modified_by`)
VALUES
    (1, 'llms.txt', '# WT LLMs\n\n> Paste ready llms.txt Markdown content here.\n', CURRENT_TIMESTAMP(), 0, CURRENT_TIMESTAMP(), 0)
ON DUPLICATE KEY UPDATE `id` = VALUES(`id`);

INSERT INTO `#__wtllms_profiles`
    (`id`, `language`, `site`, `profile_name`, `profile_description`, `offices_json`, `extensions_json`, `created`, `created_by`, `modified`, `modified_by`)
VALUES
    (1, '*', '', '', '', '[]', '{}', CURRENT_TIMESTAMP(), 0, CURRENT_TIMESTAMP(), 0)
ON DUPLICATE KEY UPDATE `id` = VALUES(`id`);

INSERT INTO `#__content_types`
    (`type_title`, `type_alias`, `table`, `rules`, `field_mappings`, `router`, `content_history_options`)
VALUES
    ('COM_WTLLMS_CONTENT_TYPE_LLMSTXT', 'com_wtllms.llmstxt', '{"special":{"dbtable":"#__wtllms_llmstxt","key":"id","type":"LlmstxtTable","prefix":"Webtolk\\\\Component\\\\Wtllms\\\\Administrator\\\\Table\\\\","config":"array()"}}', '', '{"common":{"core_content_item_id":"id","core_title":"title","core_alias":"title","core_created_time":"created","core_modified_time":"modified","core_body":"llms_txt","core_created_user_id":"created_by","core_modified_user_id":"modified_by","asset_id":"asset_id"},"special":{"llms_txt":"llms_txt","last_generated_at":"last_generated_at"}}', '', '{"formFile":"administrator/components/com_wtllms/forms/llmstxt.xml","hideFields":["asset_id","checked_out","checked_out_time"],"ignoreChanges":["modified","modified_by","checked_out","checked_out_time","last_generated_at"],"convertToInt":["id","asset_id","created_by","modified_by"],"displayLookup":[{"sourceColumn":"created_by","targetTable":"#__users","targetColumn":"id","displayColumn":"name"},{"sourceColumn":"modified_by","targetTable":"#__users","targetColumn":"id","displayColumn":"name"}]}')
ON DUPLICATE KEY UPDATE
    `type_title` = VALUES(`type_title`),
    `table` = VALUES(`table`),
    `field_mappings` = VALUES(`field_mappings`),
    `content_history_options` = VALUES(`content_history_options`);

UPDATE `#__extensions`
SET `params` = '{"save_history":"1","history_limit":"10"}'
WHERE `type` = 'component'
  AND `element` = 'com_wtllms'
  AND (`params` = '' OR `params` = '{}');
