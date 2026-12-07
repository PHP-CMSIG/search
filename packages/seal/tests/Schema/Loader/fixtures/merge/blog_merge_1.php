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

use CmsIg\Seal\Schema\Field;
use CmsIg\Seal\Schema\Index;

return new Index('blog', [
    'id' => new Field\IdentifierField('id', sortable: true),
    'title' => new Field\TextField('title', distinct: true, facet: true),
    'description' => new Field\TextField('description', options: ['option1' => true]),
    'blocks' => new Field\TypedField('blocks', 'type', [
        'text' => [
            'title' => new Field\TextField('title'),
            'description' => new Field\TextField('description'),
            'media' => new Field\IntegerField('media', multiple: true),
        ],
        'embed' => [
            'title' => new Field\TextField('title'),
            'media' => new Field\TextField('media'),
        ],
    ], multiple: true),
    'rating' => new Field\IntegerField('rating'),
    'price' => new Field\FloatField('price'),
    'created' => new Field\DateTimeField('created'),
    'published' => new Field\BooleanField('published', options: ['nested' => ['keep' => true, 'replace' => 'old']]),
    'archived' => new Field\BooleanField('archived', multiple: true, filterable: true, sortable: true, distinct: true, facet: true),
], [
    'keepOption' => 'keepValue',
    'simpleOption' => 'simpleValue',
    'nestedOption' => [
        'key1' => 'value1',
        'key2' => 'value2',
    ],
]);
