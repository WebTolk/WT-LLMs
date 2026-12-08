<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtllms
 *
 * @copyright   Copyright (c) 2026. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Webtolk\Component\Wtllms\Administrator\Service;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Schema Descriptor service.
 *
 * @since  1.0.0
 */
final class SchemaDescriptorService
{
    /**
     * Get the llms json agent schema.
     *
     * @return  array  The resulting data.
     *
     * @since   1.0.0
     */
    public function getLlmsJsonAgentSchema(): array
    {
        return [
            'schema_version'  => '1.0',
            'endpoint'        => '/api/index.php/v1/wtllms/llmsjson/schema',
            'target_document' => '/llms.json',
            'purpose'         => 'A fill-in contract for AI agents that prepare structured site knowledge for /llms.json.',
            'audience'        => [
                'AI agents that collect and normalize site knowledge.',
                'Automation scripts that write WT LLMs profile, intents, and canonical pages through REST API.',
                'Site owners who need to understand why each field exists before exposing it to AI systems.',
            ],
            'authentication' => [
                'required'                                => true,
                'type'                                    => 'joomla_user_api_token',
                'header'                                  => 'X-Joomla-Token',
                'credentials_must_be_supplied_separately' => true,
                'required_permissions'                    => [
                    'core.manage',
                    'core.create',
                    'core.edit',
                    'wtllms.generate',
                ],
            ],
            'workflow' => [
                [
                    'step'     => 'profile',
                    'endpoint' => '/api/index.php/v1/wtllms/profile',
                    'method'   => 'PATCH',
                    'why'      => 'Defines the site or organization identity, geography, contact rules, and AI answer policy.',
                ],
                [
                    'step'     => 'llmstxt',
                    'endpoint' => '/api/index.php/v1/wtllms/llmstxt',
                    'method'   => 'PATCH',
                    'why'      => 'Stores the manual singleton llms.txt content before file generation.',
                ],
                [
                    'step'     => 'import',
                    'endpoint' => '/api/index.php/v1/wtllms/import',
                    'method'   => 'PATCH',
                    'why'      => 'Controls the raw llms.json override state and the full custom JSON payload when generated structured data must be replaced.',
                ],
                [
                    'step'     => 'intents',
                    'endpoint' => '/api/index.php/v1/wtllms/intents',
                    'method'   => 'GET, POST, PATCH, DELETE',
                    'why'      => 'Creates the controlled list of user needs and questions that canonical pages can satisfy.',
                ],
                [
                    'step'     => 'canonical_pages',
                    'endpoint' => '/api/index.php/v1/wtllms/pages',
                    'method'   => 'GET, POST, PATCH, DELETE',
                    'why'      => 'Marks the most important site URLs and connects them to intent IDs.',
                ],
                [
                    'step'     => 'generate',
                    'endpoint' => '/api/index.php/v1/wtllms/generate',
                    'method'   => 'POST',
                    'why'      => 'Writes the generated llms.txt and llms.json root files after profile, manual llms.txt, import state, intents, and canonical pages are saved.',
                ],
            ],
            'generation_rules' => [
                'Optional sections are omitted when all fields inside them are empty.',
                'Relative manual URLs are normalized to absolute public URLs with the Joomla site root during generation; internal index.php routes are resolved through the Joomla site router.',
                'Menu item mode uses the selected Joomla site menu item link resolved by the Joomla site router.',
                'Published intents and pages only are included in the generated JSON.',
                'Page intent_ids are stored as database numeric IDs but generated as stable intent_key values.',
                'The Import surface replaces the generated document completely when raw_json_override is enabled and valid JSON is supplied.',
                'Office contact values may contain Joomla content-plugin placeholders; generated JSON strips HTML tags.',
                'File generation can be performed from the administrator main dashboard or through authenticated POST /api/index.php/v1/wtllms/generate; both paths call the same GenerationService.',
            ],
            'source_endpoints' => [
                'profile'  => '/api/index.php/v1/wtllms/profile',
                'llmstxt'  => '/api/index.php/v1/wtllms/llmstxt',
                'import'   => '/api/index.php/v1/wtllms/import',
                'intents'  => '/api/index.php/v1/wtllms/intents',
                'pages'    => '/api/index.php/v1/wtllms/pages',
                'generate' => '/api/index.php/v1/wtllms/generate',
            ],
            'profile_fields' => [
                'language' => [
                    'type'        => 'string',
                    'required'    => false,
                    'output_path' => 'language',
                    'why_fill'    => 'Sets the language tag for the generated llms.json document.',
                    'guidance'    => 'Use * to omit the language from generated JSON and keep the site-global language. Use a Joomla language tag such as ru-RU or en-GB when the generated knowledge belongs to a specific language version.',
                    'example'     => 'ru-RU',
                ],
                'site' => [
                    'type'        => 'absolute URL',
                    'required'    => false,
                    'output_path' => 'site',
                    'why_fill'    => 'Sets the canonical public site address used as the document-level site URL.',
                    'guidance'    => 'Use the public base URL of the site language/version being described, without inventing a different host.',
                    'example'     => 'https://example.com',
                ],
                'profile_name' => [
                    'type'        => 'string',
                    'required'    => false,
                    'output_path' => 'profile.name',
                    'why_fill'    => 'Names the site, organization, project, service, or person for AI answers.',
                    'guidance'    => 'Use the public brand or site name. Leave empty only when Joomla site name should be used by the component.',
                    'example'     => 'Demo AI Services',
                ],
                'profile_description' => [
                    'type'        => 'string',
                    'required'    => false,
                    'output_path' => 'profile.description',
                    'why_fill'    => 'Gives AI a short factual summary of what the site represents.',
                    'guidance'    => 'Use one or two factual sentences. Do not add marketing claims that are not present on the site.',
                    'example'     => 'Test profile for WT LLMs REST API verification on the local Joomla stand.',
                ],
                'profile_type' => [
                    'type'             => 'string',
                    'required'         => false,
                    'output_path'      => 'profile.type',
                    'why_fill'         => 'Helps AI classify the entity behind the site.',
                    'suggested_values' => ['commercial', 'services', 'government', 'personal', 'nonprofit', 'education', 'media'],
                    'example'          => 'services',
                ],
                'audience' => [
                    'type'        => 'comma-separated string',
                    'required'    => false,
                    'output_path' => 'profile.audience',
                    'why_fill'    => 'Shows the target audience of the site, store, service, organization, or project.',
                    'guidance'    => 'Describe who the site or store is for. Separate audience groups with commas; do not enter marketing slogans or search keywords.',
                    'example'     => 'retail customers, wholesale buyers, service clients',
                ],
                'same_as' => [
                    'type'        => 'mixed list',
                    'required'    => false,
                    'output_path' => 'profile.same_as',
                    'why_fill'    => 'Links external official profiles for entity disambiguation.',
                    'guidance'    => 'Use official social network, directory, marketplace, or organization-profile URLs. One URL per line or comma-separated.',
                    'example'     => 'https://example.com/company-profile',
                ],
                'use_schema_org' => [
                    'type'            => 'integer boolean',
                    'required'        => false,
                    'output_path'     => 'profile.same_as',
                    'why_fill'        => 'Selects whether Joomla Schema.org integration is reserved as the identity source instead of manual same_as values.',
                    'accepted_values' => [0, 1],
                    'guidance'        => 'Use 0 for manual same_as values. The current component keeps this as a reserved switch and does not import Schema.org data automatically.',
                ],
                'is_location_bound' => [
                    'type'            => 'integer boolean',
                    'required'        => false,
                    'output_path'     => 'geo.is_location_bound',
                    'why_fill'        => 'Tells AI whether answers should consider geography or service area.',
                    'accepted_values' => [0, 1],
                ],
                'country' => [
                    'type'        => 'string',
                    'required'    => false,
                    'output_path' => 'geo.country',
                    'why_fill'    => 'Adds country-level context for local queries.',
                    'example'     => 'RU',
                ],
                'regions' => [
                    'type'        => 'comma-separated string',
                    'required'    => false,
                    'output_path' => 'geo.regions',
                    'why_fill'    => 'Adds region-level coverage or relevance.',
                    'example'     => 'Moscow, Saratov',
                ],
                'cities' => [
                    'type'        => 'comma-separated string',
                    'required'    => false,
                    'output_path' => 'geo.cities',
                    'why_fill'    => 'Adds city-level coverage or relevance.',
                    'example'     => 'Moscow, Saratov',
                ],
                'service_area' => [
                    'type'        => 'comma-separated string',
                    'required'    => false,
                    'output_path' => 'geo.service_area',
                    'why_fill'    => 'Describes where the service is actually available.',
                    'example'     => 'Moscow, Saratov, remote consultations',
                ],
                'contacts_use_menu_item' => [
                    'type'            => 'integer boolean',
                    'required'        => false,
                    'output_path'     => 'contacts.primary_url',
                    'why_fill'        => 'Chooses whether the contact URL is built from a Joomla menu item or from a manual URL.',
                    'accepted_values' => [0, 1],
                    'guidance'        => 'Use 1 when the contact page exists as a published site menu item; use 0 for a manual relative or absolute URL.',
                ],
                'contacts_menu_item' => [
                    'type'        => 'integer',
                    'required'    => false,
                    'output_path' => 'contacts.primary_url',
                    'why_fill'    => 'Identifies the Joomla site menu item used as the contact page.',
                    'guidance'    => 'Only used when contacts_use_menu_item is 1.',
                ],
                'contacts_primary_url' => [
                    'type'        => 'string',
                    'required'    => false,
                    'output_path' => 'contacts.primary_url',
                    'why_fill'    => 'Provides a manual contact URL when no Joomla menu item is used.',
                    'guidance'    => 'Prefer relative paths such as /contacts. Absolute URLs are allowed.',
                    'example'     => '/contacts',
                ],
                'offices_json' => [
                    'type'        => 'array of objects',
                    'required'    => false,
                    'output_path' => 'contacts.offices',
                    'why_fill'    => 'Lists contact points such as central office, regional office, phone, email, address, and working hours.',
                    'item_fields' => ['name', 'phone', 'email', 'address', 'working_hours'],
                ],
                'ai_usage_guidelines' => [
                    'type'        => 'newline-separated string',
                    'required'    => false,
                    'output_path' => 'ai_usage_guidelines',
                    'why_fill'    => 'Positive rules for how AI should answer using this site.',
                    'example'     => 'For prices, send users to the prices page or contacts instead of inventing numbers.',
                ],
                'do_not_claim' => [
                    'type'        => 'newline-separated string',
                    'required'    => false,
                    'output_path' => 'do_not_claim',
                    'why_fill'    => 'Negative rules that prevent AI from making unsupported claims.',
                    'example'     => 'Do not invent prices, deadlines, guarantees, or legal terms.',
                ],
                'preferred_sources' => [
                    'type'        => 'newline-separated string',
                    'required'    => false,
                    'output_path' => 'preferred_sources',
                    'why_fill'    => 'Lists internal site URLs that AI should prefer when checking facts.',
                    'guidance'    => 'Use relative internal paths such as /prices, /contacts, or /services. These are source hints, not generated canonical pages.',
                    'example'     => "/prices\n/contacts\n/services",
                ],
                'fallback_behavior' => [
                    'type'        => 'newline-separated string',
                    'required'    => false,
                    'output_path' => 'fallback_behavior',
                    'why_fill'    => 'Tells AI what to do when the site does not contain enough information.',
                    'guidance'    => 'Use one rule per line when there are multiple fallback instructions. Generated llms.json outputs this field as an array of strings.',
                    'example'     => "If information is missing, say that the site does not provide enough detail.\nSuggest the contacts page.",
                ],
                'extensions_json' => [
                    'type'        => 'JSON object',
                    'required'    => false,
                    'output_path' => 'extensions',
                    'why_fill'    => 'Allows project-specific extension blocks without changing the base schema.',
                    'guidance'    => 'Must be a valid JSON object. Leave empty unless an integration explicitly needs it.',
                ],
            ],
            'llmstxt_fields' => [
                'llms_txt' => [
                    'type'        => 'Markdown string',
                    'required'    => false,
                    'output_path' => '/llms.txt body after the generated profile sections',
                    'why_fill'    => 'Adds manually curated discovery content to the generated llms.txt file.',
                    'guidance'    => 'Provide concise factual Markdown. Do not add a level-one heading or an introductory blockquote: both are generated automatically from the Profile. Do not duplicate the generated Profile sections. Do not mechanically dump or duplicate all structured Intents and Canonical Pages data. Write a concise human-readable summary and include a curated selection of the most important canonical page links. Start manual content directly with a level-two heading (##).',
                ],
            ],
            'import_fields' => [
                'raw_json_override' => [
                    'type'            => 'integer boolean',
                    'required'        => false,
                    'output_path'     => 'entire document',
                    'why_fill'        => 'Switches from generated structured data to a fully custom raw JSON document.',
                    'accepted_values' => [0, 1],
                    'guidance'        => 'Use only when the whole generated document must be replaced from the administrator Import view.',
                ],
                'raw_json' => [
                    'type'        => 'JSON object',
                    'required'    => false,
                    'output_path' => 'entire document',
                    'why_fill'    => 'Stores the full custom JSON document used when raw_json_override is 1.',
                    'guidance'    => 'Must decode to a JSON object or array. If its schema differs from the component schema, WT LLMs does not map or repair it; generation outputs the imported JSON as-is and still enforces the ai_files links block.',
                ],
            ],
            'intent_fields' => [
                'intent_key' => [
                    'type'        => 'string',
                    'required'    => true,
                    'output_path' => 'intents[].id and canonical_pages[].intent_ids[]',
                    'why_fill'    => 'Stable machine-readable ID for a user intent.',
                    'guidance'    => 'Use lowercase ASCII keys with underscores. Do not change after pages reference it.',
                    'example'     => 'compare_services',
                ],
                'title' => [
                    'type'        => 'string',
                    'required'    => true,
                    'output_path' => 'intents[].name',
                    'why_fill'    => 'Human-readable name of the user need.',
                    'example'     => 'Compare demo services',
                ],
                'category' => [
                    'type'             => 'string',
                    'required'         => false,
                    'output_path'      => 'intents[].category',
                    'why_fill'         => 'Groups intents by business or content purpose.',
                    'suggested_values' => ['commercial', 'informational', 'support', 'trust', 'navigation', 'legal', 'government_service', 'personal'],
                ],
                'user_questions' => [
                    'type'        => 'newline-separated string',
                    'required'    => false,
                    'output_path' => 'intents[].user_questions',
                    'why_fill'    => 'Example questions users or AI systems may ask.',
                    'example'     => "Which service is suitable for my project?\nWhere can I find current prices?",
                ],
                'priority' => [
                    'type'            => 'string',
                    'required'        => false,
                    'output_path'     => 'intents[].priority',
                    'why_fill'        => 'Signals relative importance for AI and consuming tools.',
                    'accepted_values' => ['high', 'medium', 'low'],
                ],
                'notes' => [
                    'type'        => 'string',
                    'required'    => false,
                    'output_path' => 'intents[].notes',
                    'why_fill'    => 'Internal clarification that can help AI interpret the intent correctly.',
                ],
                'state' => [
                    'type'            => 'integer',
                    'required'        => false,
                    'output_path'     => 'publish filter',
                    'why_fill'        => 'Only published intents are included in generated llms.json.',
                    'accepted_values' => [1, 0, -2],
                ],
                'ordering' => [
                    'type'        => 'integer',
                    'required'    => false,
                    'output_path' => 'generation order',
                    'why_fill'    => 'Controls the semantic order of published intents in generated llms.json.',
                    'guidance'    => 'Use lower numbers for earlier, more important intent groups. Intents with the same ordering are sorted by title.',
                    'example'     => 10,
                ],
            ],
            'canonical_page_fields' => [
                'page_key' => [
                    'type'        => 'string',
                    'required'    => true,
                    'output_path' => 'canonical_pages[].id',
                    'why_fill'    => 'Stable machine-readable ID for an important page.',
                    'guidance'    => 'Use lowercase ASCII keys with underscores.',
                    'example'     => 'demo_prices',
                ],
                'title' => [
                    'type'        => 'string',
                    'required'    => true,
                    'output_path' => 'canonical_pages[].name',
                    'why_fill'    => 'Human-readable page title for AI references.',
                    'example'     => 'Demo prices',
                ],
                'use_menu_item' => [
                    'type'            => 'integer boolean',
                    'required'        => false,
                    'output_path'     => 'canonical_pages[].url',
                    'why_fill'        => 'Chooses whether the page URL is built from a Joomla menu item or from a manual URL.',
                    'accepted_values' => [0, 1],
                ],
                'menu_item_id' => [
                    'type'        => 'integer',
                    'required'    => false,
                    'output_path' => 'canonical_pages[].url',
                    'why_fill'    => 'Identifies the Joomla site menu item used for this canonical page.',
                    'guidance'    => 'Only used when use_menu_item is 1.',
                ],
                'url' => [
                    'type'        => 'string',
                    'required'    => false,
                    'output_path' => 'canonical_pages[].url',
                    'why_fill'    => 'Manual page URL when no Joomla menu item is used.',
                    'guidance'    => 'Prefer relative paths such as /prices. Relative paths are normalized to absolute URLs.',
                    'example'     => '/prices',
                ],
                'summary' => [
                    'type'        => 'string',
                    'required'    => false,
                    'output_path' => 'canonical_pages[].summary',
                    'why_fill'    => 'Short factual explanation of what users and AI should use this page for.',
                ],
                'page_type' => [
                    'type'             => 'string',
                    'required'         => false,
                    'output_path'      => 'canonical_pages[].type',
                    'why_fill'         => 'Classifies the page purpose.',
                    'suggested_values' => ['home', 'service', 'product', 'catalog', 'about', 'contact', 'document', 'faq', 'article', 'profile', 'portfolio', 'government_service'],
                ],
                'intent_ids' => [
                    'type'        => 'array of integer IDs',
                    'required'    => false,
                    'output_path' => 'canonical_pages[].intent_ids',
                    'why_fill'    => 'Connects the page to one or more published intents.',
                    'guidance'    => 'REST writes numeric intent row IDs; generated JSON outputs the matching intent_key values.',
                ],
                'priority' => [
                    'type'            => 'string',
                    'required'        => false,
                    'output_path'     => 'canonical_pages[].priority',
                    'why_fill'        => 'Signals relative importance of the page.',
                    'accepted_values' => ['high', 'medium', 'low'],
                ],
                'is_primary' => [
                    'type'            => 'integer boolean',
                    'required'        => false,
                    'output_path'     => 'canonical_pages[].is_primary',
                    'why_fill'        => 'Marks a page as a primary page for its topic or intent.',
                    'accepted_values' => [0, 1],
                ],
                'state' => [
                    'type'            => 'integer',
                    'required'        => false,
                    'output_path'     => 'publish filter',
                    'why_fill'        => 'Only published pages are included in generated llms.json.',
                    'accepted_values' => [1, 0, -2],
                ],
                'ordering' => [
                    'type'        => 'integer',
                    'required'    => false,
                    'output_path' => 'generation order',
                    'why_fill'    => 'Controls the semantic order of published canonical pages in generated llms.json.',
                    'guidance'    => 'Use lower numbers for earlier, more important pages. Pages with the same ordering are sorted by title.',
                    'example'     => 10,
                ],
            ],
            'generated_document_shape' => [
                'schema_version'      => 'string',
                'generated_at'        => 'ISO 8601 datetime with timezone offset',
                'language'            => 'string, omitted when global language is used',
                'site'                => 'absolute URL',
                'profile'             => 'object with name, description, type, audience, same_as',
                'geo'                 => 'object with is_location_bound, country, regions, cities, service_area',
                'contacts'            => 'object with primary_url and offices',
                'canonical_pages'     => 'array of important pages',
                'intents'             => 'array of user intent definitions',
                'ai_files'            => 'object with llms_txt and llms_json absolute URLs',
                'ai_usage_guidelines' => 'array of positive AI answer rules',
                'do_not_claim'        => 'array of unsupported claims to avoid',
                'preferred_sources'   => 'array of internal URLs to prefer as factual sources',
                'fallback_behavior'   => 'array of rules for missing information',
                'extensions'          => 'optional project-specific object',
            ],
            'quality_rules_for_agents' => [
                'Do not invent prices, guarantees, legal terms, addresses, service areas, or deadlines.',
                'Prefer internal site URLs in preferred_sources when describing facts.',
                'Use canonical_pages for URLs that should be recommended to users.',
                'Use intents to express user needs, not keyword stuffing.',
                'Leave unknown fields empty instead of filling guesses.',
                'Generate /llms.json through POST /api/index.php/v1/wtllms/generate or the administrator dashboard after writing data, then validate that the output is valid JSON.',
            ],
        ];
    }
}
