UPDATE `#__extensions`
SET `enabled` = 1
WHERE `type` = 'plugin'
  AND `folder` = 'webservices'
  AND `element` = 'wtllms';
