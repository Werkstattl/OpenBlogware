<?php declare(strict_types=1);

namespace Werkl\OpenBlogware\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

class Migration1796310086AddCanonical extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1796310086;
    }

    public function update(Connection $connection): void
    {
        $connection->executeStatement('
            ALTER TABLE werkl_blog_entry_translation
            ADD COLUMN canonical VARCHAR(255) NULL AFTER meta_description
        ');
    }
}
