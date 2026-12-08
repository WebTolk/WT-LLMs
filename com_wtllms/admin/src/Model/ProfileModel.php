<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Model;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Uri\Uri;
use Joomla\Database\ParameterType;
use Webtolk\Component\Wtllms\Administrator\Service\ComponentLogService;
use Webtolk\Component\Wtllms\Administrator\Trait\DebugErrorAwareTrait;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Profile model.
 *
 * @since  1.0.0
 */
class ProfileModel extends AdminModel
{
    use DebugErrorAwareTrait;

    /**
     * The fixed profile singleton identifier.
     *
     * @var    integer
     * @since  1.0.0
     */
    private const PROFILE_SINGLETON_ID = 1;

    /**
     * The fields accepted by the REST API.
     *
     * @var    array
     * @since  1.0.0
     */
    private const API_FIELDS = [
        'language',
        'site',
        'profile_name',
        'profile_description',
        'profile_type',
        'audience',
        'same_as',
        'use_schema_org',
        'country',
        'regions',
        'cities',
        'service_area',
        'is_location_bound',
        'contacts_use_menu_item',
        'contacts_menu_item',
        'contacts_primary_url',
        'offices_json',
        'ai_usage_guidelines',
        'do_not_claim',
        'preferred_sources',
        'fallback_behavior',
        'extensions_json',
    ];

    /**
     * The language string prefix.
     *
     * @var    string
     * @since  1.0.0
     */
    protected $text_prefix = 'COM_WTLLMS_PROFILE';

    /**
     * Populate State.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    protected function populateState(): void
    {
        $this->setState('profile.id', 1);
        $this->setState($this->getName() . '.id', 1);

        parent::populateState();
    }

    /**
     * Get the form.
     *
     * @param   mixed  $data              The submitted data.
     * @param   mixed  $loadData          Whether to load form data.
     *
     * @return  Form|bool  The resulting value.
     *
     * @since   1.0.0
     */
    public function getForm($data = [], $loadData = true): Form|bool
    {
        $form = $this->loadForm('com_wtllms.profile', 'profile', ['control' => 'jform', 'load_data' => $loadData]);

        return $form ?: false;
    }

    /**
     * Get the item.
     *
     * @param   mixed  $pk                The pk.
     *
     * @return  mixed  The resulting value.
     *
     * @since   1.0.0
     */
    public function getItem($pk = null): mixed
    {
        $id   = (int) ($pk ?? self::PROFILE_SINGLETON_ID);
        $item = parent::getItem($id);

        if (!$item && $id === self::PROFILE_SINGLETON_ID) {
            $item = (object) $this->getProfileItemDefaults();
        }

        if ($item) {
            $item->offices_json = $this->decodeJsonField($item->offices_json ?? [], []);
        }

        return $item;
    }

    /**
     * Get the api data.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    public function getApiData(): array
    {
        $item       = $this->getItem(self::PROFILE_SINGLETON_ID);
        $extensions = $this->decodeJsonObject($item->extensions_json ?? []);

        return [
            'id'                     => self::PROFILE_SINGLETON_ID,
            'language'               => (string) ($item->language ?? '*'),
            'site'                   => (string) ($item->site ?? ''),
            'profile_name'           => (string) ($item->profile_name ?? ''),
            'profile_description'    => (string) ($item->profile_description ?? ''),
            'profile_type'           => (string) ($item->profile_type ?? ''),
            'audience'               => (string) ($item->audience ?? ''),
            'same_as'                => $this->splitMixedList((string) ($item->same_as ?? '')),
            'use_schema_org'         => (int) ($item->use_schema_org ?? 0),
            'country'                => (string) ($item->country ?? ''),
            'regions'                => (string) ($item->regions ?? ''),
            'cities'                 => (string) ($item->cities ?? ''),
            'service_area'           => (string) ($item->service_area ?? ''),
            'is_location_bound'      => (int) ($item->is_location_bound ?? 0),
            'contacts_use_menu_item' => (int) ($item->contacts_use_menu_item ?? 0),
            'contacts_menu_item'     => (int) ($item->contacts_menu_item ?? 0),
            'contacts_primary_url'   => (string) ($item->contacts_primary_url ?? ''),
            'offices_json'           => is_array($item->offices_json ?? null) ? array_values($item->offices_json) : [],
            'ai_usage_guidelines'    => (string) ($item->ai_usage_guidelines ?? ''),
            'do_not_claim'           => (string) ($item->do_not_claim ?? ''),
            'preferred_sources'      => (string) ($item->preferred_sources ?? ''),
            'fallback_behavior'      => (string) ($item->fallback_behavior ?? ''),
            'extensions_json'        => $extensions,
        ];
    }

    /**
     * Save the api.
     *
     * @param   array  $data              The submitted data.
     *
     * @return  bool  True on success; false otherwise.
     *
     * @since   1.0.0
     */
    public function saveApi(array $data): bool
    {
        $writable = array_intersect_key($data, array_flip(self::API_FIELDS));

        if ($writable === []) {
            $this->setError(Text::_('COM_WTLLMS_ERROR_REST_NO_WRITABLE_FIELDS'));

            return false;
        }

        $payload = $this->getApiStorageData();

        foreach ($writable as $field => $value) {
            $payload[$field] = $this->normalizeApiValue($field, $value);
        }

        return $this->save($payload);
    }

    /**
     * Save the submitted data.
     *
     * @param   mixed  $data              The submitted data.
     *
     * @return  bool  True on success; false otherwise.
     *
     * @since   1.0.0
     */
    public function save($data): bool
    {
        $app       = Factory::getApplication();
        $item      = (array) $this->getItem(self::PROFILE_SINGLETON_ID);
        $payload   = $this->normalizeProfilePayload(array_merge($item, (array) $data));
        $table     = $this->getTable();
        $isMissing = !$table->load(self::PROFILE_SINGLETON_ID);

        if ($isMissing) {
            $singletonId = $this->ensureProfileSingletonId();

            if ($singletonId === null) {
                return false;
            }

            $payload['id'] = $singletonId;
        } else {
            $payload['id'] = self::PROFILE_SINGLETON_ID;
        }

        if (trim((string) ($payload['profile_name'] ?? '')) === '') {
            $payload['profile_name'] = (string) $app->get('sitename');
        }

        if (trim((string) ($payload['profile_description'] ?? '')) === '') {
            $payload['profile_description'] = (string) $app->get('MetaDesc');
        }

        if (trim((string) ($payload['extensions_json'] ?? '')) !== '') {
            json_decode((string) $payload['extensions_json']);

            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->setError(sprintf('%s is not valid JSON: %s', 'extensions_json', json_last_error_msg()));

                return false;
            }
        }

        $payload['offices_json']    = $this->normalizeProfileOfficesStorageValue($payload['offices_json'] ?? []);
        $payload['extensions_json'] = $this->normalizeExtensionsStorageValue($payload['extensions_json'] ?? []);

        $result = parent::save($payload);

        if ($result) {
            $this->setState($this->getName() . '.id', self::PROFILE_SINGLETON_ID);
            (new ComponentLogService())->info(Text::_('COM_WTLLMS_LOG_PROFILE_SAVED'), ['id' => 1]);
        }

        return $result;
    }

    /**
     * Load the form data.
     *
     * @return  mixed  The resulting value.
     *
     * @since   1.0.0
     */
    protected function loadFormData(): mixed
    {
        $data = Factory::getApplication()->getUserState('com_wtllms.edit.profile.data', []);

        if (empty($data)) {
            $data = $this->getItem(self::PROFILE_SINGLETON_ID);
        }

        $this->preprocessData('com_wtllms.profile', $data);

        return $data;
    }

    /**
     * Prepare the table.
     *
     * @param   mixed  $table             The table instance.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    protected function prepareTable($table): void
    {
        $date = Factory::getDate();
        $user = $this->getCurrentUser();

        if (empty($table->created)) {
            $table->created = $date->toSql();
        }

        if (empty($table->created_by)) {
            $table->created_by = $user->id;
        }

        $table->modified    = $date->toSql();
        $table->modified_by = $user->id;
    }

    /**
     * Decode the json field.
     *
     * @param   mixed  $json              The JSON value.
     * @param   array  $default           The default.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    private function decodeJsonField(mixed $json, array $default): array
    {
        if (is_array($json)) {
            return array_values($json);
        }

        if (!is_string($json)) {
            $json = trim((string) $json);
        } else {
            $json = trim($json);
        }

        if ($json === '') {
            return $default;
        }

        $decoded = json_decode($json, true);

        return is_array($decoded) ? $decoded : $default;
    }

    /**
     * Get the api storage data.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    private function getApiStorageData(): array
    {
        $item = $this->getItem(self::PROFILE_SINGLETON_ID);

        $officesJson    = $this->normalizeProfileOfficesStorageValue($item->offices_json ?? []);
        $extensionsJson = $this->normalizeExtensionsStorageValue($item->extensions_json ?? null);

        if ($extensionsJson === '') {
            $extensionsJson = '{}';
        }

        return [
            'id'                     => self::PROFILE_SINGLETON_ID,
            'language'               => (string) ($item->language ?? '*'),
            'site'                   => (string) ($item->site ?? ''),
            'profile_name'           => (string) ($item->profile_name ?? ''),
            'profile_description'    => (string) ($item->profile_description ?? ''),
            'profile_type'           => (string) ($item->profile_type ?? ''),
            'audience'               => (string) ($item->audience ?? ''),
            'same_as'                => (string) ($item->same_as ?? ''),
            'use_schema_org'         => (int) ($item->use_schema_org ?? 0),
            'country'                => (string) ($item->country ?? ''),
            'regions'                => (string) ($item->regions ?? ''),
            'cities'                 => (string) ($item->cities ?? ''),
            'service_area'           => (string) ($item->service_area ?? ''),
            'is_location_bound'      => (int) ($item->is_location_bound ?? 0),
            'contacts_use_menu_item' => (int) ($item->contacts_use_menu_item ?? 0),
            'contacts_menu_item'     => (int) ($item->contacts_menu_item ?? 0),
            'contacts_primary_url'   => (string) ($item->contacts_primary_url ?? ''),
            'offices_json'           => $officesJson,
            'ai_usage_guidelines'    => (string) ($item->ai_usage_guidelines ?? ''),
            'do_not_claim'           => (string) ($item->do_not_claim ?? ''),
            'preferred_sources'      => (string) ($item->preferred_sources ?? ''),
            'fallback_behavior'      => (string) ($item->fallback_behavior ?? ''),
            'extensions_json'        => $extensionsJson,
        ];
    }

    /**
     * Normalize the api value.
     *
     * @param   string  $field             The field name.
     * @param   mixed   $value             The value to process.
     *
     * @return  mixed  The resulting value.
     *
     * @since   1.0.0
     */
    private function normalizeApiValue(string $field, mixed $value): mixed
    {
        return match ($field) {
            'same_as'      => implode("\n", $this->splitMixedList(is_array($value) ? implode("\n", $value) : (string) $value)),
            'offices_json' => is_array($value)
                ? json_encode(array_values($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                : (string) $value,
            'extensions_json' => is_array($value)
                ? json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
                : (string) $value,
            'contacts_use_menu_item', 'contacts_menu_item', 'use_schema_org', 'is_location_bound' => (int) $value,
            default                                                                               => (string) $value,
        };
    }

    /**
     * Split the mixed list.
     *
     * @param   string  $value             The value to process.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    private function splitMixedList(string $value): array
    {
        $parts = preg_split('/[\r\n,]+/', $value) ?: [];
        $parts = array_map(static fn ($item) => trim((string) $item), $parts);

        return array_values(array_filter($parts, static fn ($item) => $item !== ''));
    }

    /**
     * Decode the json object.
     *
     * @param   mixed  $json              The JSON value.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    private function decodeJsonObject(mixed $json): array
    {
        if (is_array($json)) {
            return $json;
        }

        if (!is_string($json)) {
            return [];
        }

        $json = trim($json);

        if ($json === '') {
            return [];
        }

        $decoded = json_decode($json, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Get the profile item defaults.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    private function getProfileItemDefaults(): array
    {
        $app = Factory::getApplication();

        return [
            'id'                     => self::PROFILE_SINGLETON_ID,
            'language'               => '*',
            'site'                   => rtrim(Uri::root(), '/'),
            'profile_name'           => (string) $app->get('sitename'),
            'profile_description'    => (string) $app->get('MetaDesc'),
            'profile_type'           => '',
            'audience'               => '',
            'same_as'                => '',
            'use_schema_org'         => 0,
            'country'                => '',
            'regions'                => '',
            'cities'                 => '',
            'service_area'           => '',
            'is_location_bound'      => 0,
            'contacts_use_menu_item' => 0,
            'contacts_menu_item'     => 0,
            'contacts_primary_url'   => '',
            'offices_json'           => [],
            'ai_usage_guidelines'    => '',
            'do_not_claim'           => '',
            'preferred_sources'      => '',
            'fallback_behavior'      => '',
            'extensions_json'        => '{}',
        ];
    }

    /**
     * Normalize the profile payload.
     *
     * @param   array  $payload           The API payload.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    private function normalizeProfilePayload(array $payload): array
    {
        return [
            'id'                     => (int) ($payload['id'] ?? self::PROFILE_SINGLETON_ID),
            'language'               => '*',
            'site'                   => rtrim(Uri::root(), '/'),
            'profile_name'           => (string) ($payload['profile_name'] ?? ''),
            'profile_description'    => (string) ($payload['profile_description'] ?? ''),
            'profile_type'           => (string) ($payload['profile_type'] ?? ''),
            'audience'               => (string) ($payload['audience'] ?? ''),
            'same_as'                => (string) ($payload['same_as'] ?? ''),
            'use_schema_org'         => (int) ($payload['use_schema_org'] ?? 0),
            'country'                => (string) ($payload['country'] ?? ''),
            'regions'                => (string) ($payload['regions'] ?? ''),
            'cities'                 => (string) ($payload['cities'] ?? ''),
            'service_area'           => (string) ($payload['service_area'] ?? ''),
            'is_location_bound'      => (int) ($payload['is_location_bound'] ?? 0),
            'contacts_use_menu_item' => (int) ($payload['contacts_use_menu_item'] ?? 0),
            'contacts_menu_item'     => (int) ($payload['contacts_menu_item'] ?? 0),
            'contacts_primary_url'   => (string) ($payload['contacts_primary_url'] ?? ''),
            'offices_json'           => $payload['offices_json'] ?? [],
            'ai_usage_guidelines'    => (string) ($payload['ai_usage_guidelines'] ?? ''),
            'do_not_claim'           => (string) ($payload['do_not_claim'] ?? ''),
            'preferred_sources'      => (string) ($payload['preferred_sources'] ?? ''),
            'fallback_behavior'      => (string) ($payload['fallback_behavior'] ?? ''),
            'extensions_json'        => $payload['extensions_json'] ?? '{}',
        ];
    }

    /**
     * Normalize the profile offices storage value.
     *
     * @param   mixed  $value             The value to process.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    private function normalizeProfileOfficesStorageValue(mixed $value): string
    {
        if (is_array($value)) {
            return json_encode(array_values($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '[]';
        }

        return $this->normalizeJsonValue((string) $value, '[]');
    }

    /**
     * Normalize the extensions storage value.
     *
     * @param   mixed  $value             The value to process.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    private function normalizeExtensionsStorageValue(mixed $value): string
    {
        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '{}';
        }

        return $this->normalizeJsonValue((string) $value, '{}');
    }

    /**
     * Normalize the json value.
     *
     * @param   string  $value             The value to process.
     * @param   string  $fallback          The fallback.
     *
     * @return  string  The resulting string.
     *
     * @since   1.0.0
     */
    private function normalizeJsonValue(string $value, string $fallback): string
    {
        $value = trim($value);

        if ($value === '') {
            return $fallback;
        }

        $decoded = json_decode($value, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $fallback;
        }

        return is_array($decoded) ? json_encode($decoded, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: $fallback : $fallback;
    }

    /**
     * Set the saved profile id.
     *
     * @param   integer  $targetId          The record identifier.
     * @param   integer  $actualId          The record identifier.
     *
     * @return  bool  True on success; false otherwise.
     *
     * @since   1.0.0
     */
    private function setSavedProfileId(int $targetId, int $actualId): bool
    {
        if ($actualId <= 0) {
            $this->setError(Text::_('JLIB_DATABASE_ERROR_NO_ROWS_SELECTED'));

            return false;
        }

        $db    = $this->getDatabase();
        $query = $db->getQuery(true)
            ->update($db->quoteName('#__wtllms_profiles'))
            ->set($db->quoteName('id') . ' = :targetId')
            ->where($db->quoteName('id') . ' = :actualId');

        $query->bind(':targetId', $targetId, ParameterType::INTEGER);
        $query->bind(':actualId', $actualId, ParameterType::INTEGER);

        try {
            $db->setQuery($query)->execute();
        } catch (\Exception $e) {
            $this->setError($e->getMessage());

            return false;
        }

        return $db->getAffectedRows() > 0;
    }

    /**
     * Ensure Profile Singleton Id.
     *
     * @return  ?integer  The resulting value.
     *
     * @since   1.0.0
     */
    private function ensureProfileSingletonId(): ?int
    {
        $db = $this->getDatabase();

        $query = $db->getQuery(true)
            ->select($db->quoteName('id'))
            ->from($db->quoteName('#__wtllms_profiles'))
            ->where($db->quoteName('id') . ' = :id');
        $profileId = self::PROFILE_SINGLETON_ID;
        $query->bind(':id', $profileId, ParameterType::INTEGER);

        $db->setQuery($query, 0, 1);
        $existingId = (int) $db->loadResult();

        if ($existingId === self::PROFILE_SINGLETON_ID) {
            return self::PROFILE_SINGLETON_ID;
        }

        $query = $db->getQuery(true)
            ->select($db->quoteName('id'))
            ->from($db->quoteName('#__wtllms_profiles'))
            ->order($db->quoteName('id') . ' ASC');

        $db->setQuery($query, 0, 1);
        $sourceId = (int) $db->loadResult();

        if ($sourceId <= 0 || $sourceId === self::PROFILE_SINGLETON_ID) {
            return self::PROFILE_SINGLETON_ID;
        }

        if ($this->setSavedProfileId(self::PROFILE_SINGLETON_ID, $sourceId)) {
            return self::PROFILE_SINGLETON_ID;
        }

        return null;
    }
}
