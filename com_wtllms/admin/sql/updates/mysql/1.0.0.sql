ALTER TABLE `#__wtllms_profiles`
    ADD COLUMN IF NOT EXISTS `raw_json_override` tinyint NOT NULL DEFAULT 0 AFTER `extensions_json`,
    ADD COLUMN IF NOT EXISTS `raw_json` mediumtext AFTER `raw_json_override`;