CREATE TABLE IF NOT EXISTS `#__wtllms_documents` (
  `id` int NOT NULL AUTO_INCREMENT,
  `asset_id` int unsigned NOT NULL DEFAULT 0,
  `title` varchar(255) NOT NULL DEFAULT '',
  `alias` varchar(400) NOT NULL DEFAULT '',
  `llms_txt` mediumtext,
  `llms_full_txt` mediumtext,
  `last_generated_at` datetime,
  `state` tinyint NOT NULL DEFAULT 1,
  `ordering` int NOT NULL DEFAULT 0,
  `access` int unsigned NOT NULL DEFAULT 1,
  `created` datetime NOT NULL,
  `created_by` int unsigned NOT NULL DEFAULT 0,
  `modified` datetime,
  `modified_by` int unsigned NOT NULL DEFAULT 0,
  `checked_out` int unsigned,
  `checked_out_time` datetime,
  `language` char(7) NOT NULL DEFAULT '*',
  `note` varchar(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `idx_state` (`state`),
  KEY `idx_created_by` (`created_by`),
  KEY `idx_access` (`access`),
  KEY `idx_checked_out` (`checked_out`),
  KEY `idx_language` (`language`),
  KEY `idx_alias` (`alias`(191))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `#__wtllms_documents`
(`id`, `title`, `alias`, `llms_txt`, `llms_full_txt`, `state`, `access`, `created`, `created_by`, `modified`, `modified_by`, `language`, `note`)
VALUES
(1, 'WT LLMs', 'wt-llms', '# WT LLMs\n\n> Paste ready llms.txt Markdown content here.\n', '# WT LLMs Full\n\n> Paste ready llms-full.txt Markdown content here.\n', 1, 1, CURRENT_TIMESTAMP(), 0, CURRENT_TIMESTAMP(), 0, '*', '')
ON DUPLICATE KEY UPDATE `id` = `id`;

CREATE TABLE IF NOT EXISTS `#__wtllms_profiles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `language` char(7) NOT NULL DEFAULT '*',
  `site` varchar(2048) NOT NULL DEFAULT '',
  `profile_name` varchar(255) NOT NULL DEFAULT '',
  `profile_description` text,
  `profile_type` varchar(100) NOT NULL DEFAULT '',
  `audience` text,
  `same_as` text,
  `use_schema_org` tinyint NOT NULL DEFAULT 0,
  `country` varchar(255) NOT NULL DEFAULT '',
  `regions` text,
  `cities` text,
  `service_area` text,
  `is_location_bound` tinyint NOT NULL DEFAULT 0,
  `contacts_use_menu_item` tinyint NOT NULL DEFAULT 0,
  `contacts_menu_item` int unsigned NOT NULL DEFAULT 0,
  `contacts_primary_url` varchar(2048) NOT NULL DEFAULT '',
  `offices_json` mediumtext,
  `ai_usage_guidelines` mediumtext,
  `do_not_claim` mediumtext,
  `preferred_sources` mediumtext,
  `fallback_behavior` text,
  `extensions_json` mediumtext,
  `raw_json_override` tinyint NOT NULL DEFAULT 0,
  `raw_json` mediumtext,
  `created` datetime NOT NULL,
  `created_by` int unsigned NOT NULL DEFAULT 0,
  `modified` datetime,
  `modified_by` int unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `#__wtllms_profiles`
(`id`, `language`, `site`, `profile_name`, `profile_description`, `profile_type`, `created`, `created_by`, `modified`, `modified_by`)
VALUES
(1, '*', '', '', '', '', CURRENT_TIMESTAMP(), 0, CURRENT_TIMESTAMP(), 0)
ON DUPLICATE KEY UPDATE `id` = `id`;

CREATE TABLE IF NOT EXISTS `#__wtllms_intents` (
  `id` int NOT NULL AUTO_INCREMENT,
  `intent_key` varchar(191) NOT NULL DEFAULT '',
  `title` varchar(255) NOT NULL DEFAULT '',
  `category` varchar(100) NOT NULL DEFAULT '',
  `user_questions` mediumtext,
  `priority` varchar(20) NOT NULL DEFAULT 'medium',
  `notes` text,
  `state` tinyint NOT NULL DEFAULT 1,
  `ordering` int NOT NULL DEFAULT 0,
  `created` datetime NOT NULL,
  `created_by` int unsigned NOT NULL DEFAULT 0,
  `modified` datetime,
  `modified_by` int unsigned NOT NULL DEFAULT 0,
  `checked_out` int unsigned,
  `checked_out_time` datetime,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_intent_key` (`intent_key`),
  KEY `idx_state` (`state`),
  KEY `idx_ordering` (`ordering`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `#__wtllms_pages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `page_key` varchar(191) NOT NULL DEFAULT '',
  `title` varchar(255) NOT NULL DEFAULT '',
  `use_menu_item` tinyint NOT NULL DEFAULT 1,
  `menu_item_id` int unsigned NOT NULL DEFAULT 0,
  `url` varchar(2048) NOT NULL DEFAULT '',
  `summary` text,
  `page_type` varchar(100) NOT NULL DEFAULT '',
  `intent_ids` text,
  `priority` varchar(20) NOT NULL DEFAULT 'medium',
  `is_primary` tinyint NOT NULL DEFAULT 0,
  `state` tinyint NOT NULL DEFAULT 1,
  `ordering` int NOT NULL DEFAULT 0,
  `created` datetime NOT NULL,
  `created_by` int unsigned NOT NULL DEFAULT 0,
  `modified` datetime,
  `modified_by` int unsigned NOT NULL DEFAULT 0,
  `checked_out` int unsigned,
  `checked_out_time` datetime,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_page_key` (`page_key`),
  KEY `idx_state` (`state`),
  KEY `idx_ordering` (`ordering`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
