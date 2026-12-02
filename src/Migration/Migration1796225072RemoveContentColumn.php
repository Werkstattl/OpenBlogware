<?php
declare(strict_types=1);

namespace Werkl\OpenBlogware\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

class Migration1796225072RemoveContentColumn extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1796225072;
    }

    public function update(Connection $connection): void
    {
        $connection->executeStatement('
            ALTER TABLE `werkl_blog_entry_translation`
            DROP COLUMN `content`;
        ');
    }
}
