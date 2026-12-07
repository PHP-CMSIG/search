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

namespace CmsIg\Seal\Tests\Reindex;

use CmsIg\Seal\Reindex\ReindexConfig;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ReindexConfig::class)]
class ReindexConfigTest extends TestCase
{
    public function testGetIndexName(): void
    {
        $this->assertNull(ReindexConfig::create()->getIndexName());
        $this->assertSame('blog', ReindexConfig::create()->withIndex('blog')->getIndexName());
    }

    public function testGetIndexIsDeprecated(): void
    {
        $deprecations = [];
        \set_error_handler(static function (int $level, string $message) use (&$deprecations): bool {
            $deprecations[] = $message;

            return true;
        }, \E_USER_DEPRECATED);

        try {
            $index = ReindexConfig::create()->withIndex('blog')->getIndex();
        } finally {
            \restore_error_handler();
        }

        $this->assertSame('blog', $index);
        $this->assertCount(1, $deprecations);
    }
}
