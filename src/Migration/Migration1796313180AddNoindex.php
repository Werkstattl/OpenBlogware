<?php declare(strict_types=1);

namespace Werkl\OpenBlogware\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

class Migration1796313180AddNoindex extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1796313180;
    }

    public function update(Connection $connection): void
    {
        $connection->executeStatement('
            ALTER TABLE werkl_blog_entry
            ADD COLUMN noindex TINYINT(1) NOT NULL DEFAULT 0 AFTER detail_teaser_image
        ');
    }
}
