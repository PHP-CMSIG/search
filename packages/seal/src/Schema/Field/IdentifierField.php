<?php

declare(strict_types=1);

/*
 * This file is part of the CMS-IG SEAL project.
 *
 * (c) Alexander Schranz <alexander@sulu.io>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace CmsIg\Seal\Schema\Field;

/**
 * Type to store the identifier this field type only exist once per index.
 *
 * The document value of the identifier field should not contain spaces or special characters.
 * For example Meilisearch supports only characters (``a-z A-Z 0-9``), hyphens (``-``) and underscores (``_``).
 * Algolia does not support leading dash (``-``) or an apostrophe (``'``) characters.
 * To make switching search engines easier it is recommended to avoid any other special characters.
 *
 * @property false $multiple
 * @property false $searchable
 * @property true $filterable
 * @property bool $sortable
 * @property false $distinct
 * @property false $facet
 *
 * @readonly
 */
final class IdentifierField extends AbstractField
{
    /**
     * @param bool|null $sortable Not passing it is deprecated since 0.12.20, the default changes from true to false in 0.13
     * @param array<string, mixed> $options
     */
    public function __construct(string $name, bool|null $sortable = null, array $options = [])
    {
        if (null === $sortable) {
            @\trigger_error(\sprintf('Not passing $sortable to "%s" is deprecated since 0.12.20, the default changes from true to false in 0.13.', self::class), \E_USER_DEPRECATED);
            $sortable = true;
        }

        parent::__construct(
            $name,
            multiple: false,
            searchable: false,
            filterable: true,
            sortable: $sortable,
            distinct: false,
            facet: false,
            options: $options,
        );
    }
}
