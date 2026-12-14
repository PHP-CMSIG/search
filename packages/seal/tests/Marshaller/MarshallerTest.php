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

namespace CmsIg\Seal\Tests\Marshaller;

use CmsIg\Seal\Marshaller\FlattenMarshaller;
use CmsIg\Seal\Marshaller\Marshaller;
use CmsIg\Seal\Schema\Field;
use CmsIg\Seal\Testing\TestingHelper;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Marshaller::class)]
class MarshallerTest extends TestCase
{
    public function testMarshall(): void
    {
        $marshaller = new Marshaller();
        $complexIndex = TestingHelper::createSchema()->indexes[TestingHelper::INDEX_COMPLEX];
        $documents = TestingHelper::createComplexFixtures();

        $rawDocument = $marshaller->marshall($complexIndex->fields, $documents[0]);

        $this->assertSame($this->getRawDocument(), $rawDocument);
    }

    public function testUnmarshall(): void
    {
        $marshaller = new Marshaller();
        $complexIndex = TestingHelper::createSchema()->indexes[TestingHelper::INDEX_COMPLEX];

        $document = $marshaller->unmarshall($complexIndex->fields, $this->getRawDocument());

        $documents = TestingHelper::createComplexFixtures();
        $this->assertSame($documents[0], $document);
    }

    public function testExplicitNullAndEmptyValuesSurviveMarshalling(): void
    {
        $fields = [
            'title' => new Field\TextField('title'),
            'child' => new Field\ObjectField('child', ['name' => new Field\TextField('name')]),
            'children' => new Field\ObjectField('children', ['name' => new Field\TextField('name')], multiple: true),
            'tags' => new Field\TextField('tags', multiple: true),
            'labels' => new Field\TextField('labels', multiple: true),
            'date' => new Field\DateTimeField('date'),
            'dates' => new Field\DateTimeField('dates', multiple: true),
            'metadata' => new Field\JsonObjectField('metadata'),
            'missing' => new Field\TextField('missing'),
        ];
        $document = [
            'title' => null,
            'children' => [],
            'tags' => [],
            'labels' => [],
            'date' => null,
            'dates' => [],
            'metadata' => null,
        ];

        $marshaller = new Marshaller();
        $raw = $marshaller->marshall($fields, $document);
        $expectedRaw = [...$document, 'metadata' => 'null'];
        self::assertSame($expectedRaw, $raw);
        self::assertSame($document, $marshaller->unmarshall($fields, $raw));
        self::assertSame(
            ['child' => null, 'children' => null, 'labels' => [], 'dates' => [], 'metadata' => null],
            $marshaller->unmarshall($fields, ['child' => null, 'children' => null, 'labels' => null, 'dates' => null, 'metadata' => null]),
        );

        $flattenMarshaller = new FlattenMarshaller();
        $flattened = $flattenMarshaller->marshall($fields, $document);
        self::assertSame($expectedRaw, $flattened);
        self::assertSame(
            ['children' => [], 'tags' => [], 'labels' => [], 'dates' => [], 'metadata' => null],
            $flattenMarshaller->unmarshall($fields, $flattened),
        );
    }

    public function testMarshallRejectsNullForObjectFields(): void
    {
        $marshaller = new Marshaller();

        $this->expectException(\TypeError::class);
        $marshaller->marshall(['child' => new Field\ObjectField('child', ['name' => new Field\TextField('name')])], ['child' => null]);
    }

    public function testMarshallRejectsNullForMultipleFields(): void
    {
        $marshaller = new Marshaller();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Field "tags" is multiple but value is not an array.');
        $marshaller->marshall(['tags' => new Field\TextField('tags', multiple: true)], ['tags' => null]);
    }

    public function testUnmarshallNullTypedAndGeoPointFields(): void
    {
        $fields = [
            'block' => new Field\TypedField('block', 'type', ['text' => ['title' => new Field\TextField('title')]]),
            'location' => new Field\GeoPointField('location'),
        ];
        $marshaller = new Marshaller(geoPointFieldConfig: ['name' => 'geo']);

        self::assertSame(['location' => null], $marshaller->unmarshall($fields, ['block' => null, 'geo' => null]));
        self::assertSame([], $marshaller->unmarshall($fields, []));
    }

    public function testMarshallDateAsInt(): void
    {
        $marshaller = new Marshaller(dateFormat: 'U');
        $complexIndex = TestingHelper::createSchema()->indexes[TestingHelper::INDEX_COMPLEX];
        $documents = TestingHelper::createComplexFixtures();

        $rawDocument = $marshaller->marshall($complexIndex->fields, $documents[0]);

        $this->assertSame($this->getRawDocument(dateFormat: 'U'), $rawDocument);
    }

    public function testUnmarshallDateAsInt(): void
    {
        $marshaller = new Marshaller(dateFormat: 'U');
        $complexIndex = TestingHelper::createSchema()->indexes[TestingHelper::INDEX_COMPLEX];

        $document = $marshaller->unmarshall($complexIndex->fields, $this->getRawDocument(dateFormat: 'U'));

        $documents = TestingHelper::createComplexFixtures();
        $this->assertSame($documents[0], $document);
    }

    /**
     * @return array<string, mixed>
     */
    private function getRawDocument(string $dateFormat = 'c'): array
    {
        return [
            'uuid' => '23b30f01-d8fd-4dca-b36a-4710e360a965',
            'title' => 'New Blog',
            'locale' => 'en_GB',
            'header' => [
                'image' => [
                    'media' => 1,
                ],
            ],
            'article' => '<article><h2>New Subtitle</h2><p>A html field with some content</p></article>',
            'code' => 'FARA25008/B',
            'blocks' => [
                'text' => [
                    [
                        '_originalIndex' => 0,
                        'title' => 'Title',
                        'description' => '<p>Description</p>',
                        'media' => [3, 4],
                    ],
                    [
                        '_originalIndex' => 1,
                        'title' => 'Title 2',
                    ],
                    [
                        '_originalIndex' => 3,
                        'title' => 'Title 4',
                        'description' => '<p>Description 4</p>',
                        'media' => [3, 4],
                    ],
                ],
                'embed' => [
                    [
                        '_originalIndex' => 2,
                        'title' => 'Video',
                        'media' => 'https://www.youtube.com/watch?v=iYM2zFP3Zn0',
                    ],
                ],
            ],
            'footer' => [
                'title' => 'New Footer',
            ],
            'created' => 'U' === $dateFormat ? 1_643_022_000 : '2022-01-24T12:00:00+01:00',
            'commentsCount' => 2,
            'rating' => 3.5,
            'isSpecial' => true,
            'comments' => [
                [
                    'email' => 'admin.nonesearchablefield@localhost',
                    'text' => 'Awesome blog!',
                ],
                [
                    'email' => 'example.nonesearchablefield@localhost',
                    'text' => 'Like this blog!',
                ],
            ],
            'tags' => ['Tech', 'UI'],
            'categoryIds' => [1, 2],
            'metadata' => '{"routeAttributes":{"site":"example"}}',
            'location' => [
                'latitude' => 40.7128,
                'longitude' => -74.006,
            ],
        ];
    }
}
