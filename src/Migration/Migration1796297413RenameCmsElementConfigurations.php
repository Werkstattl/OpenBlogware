<?php declare(strict_types=1);

namespace Werkl\OpenBlogware\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;
use Shopware\Core\Framework\Uuid\Uuid;

class Migration1796297413RenameCmsElementConfigurations extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1796297413;
    }

    public function update(Connection $connection): void
    {
        $renameMapping = [
            'blog' => ['showType' => 'showCategories'],
            'blog-detail' => ['showCategory' => 'showCategories'],
            'blog-newest-listing' => ['showType' => 'showCategories'],
        ];
        $slotConfigTables = [
            'category_translation',
            'product_translation',
            'landing_page_translation',
        ];
        $slotIds = [];

        foreach ($renameMapping as $elementType => $configMapping) {
            /** @var list<string> $elementSlotIds */
            $elementSlotIds = $connection->fetchFirstColumn('
                SELECT id
                FROM cms_slot
                WHERE type = :elementType
            ', [
                'elementType' => $elementType,
            ]);
            $slotIds[$elementType] = $elementSlotIds;

            foreach ($configMapping as $oldKey => $newKey) {
                $connection->executeStatement('
                    UPDATE cms_slot_translation
                    INNER JOIN cms_slot ON cms_slot_translation.cms_slot_id = cms_slot.id
                    SET config = JSON_REMOVE(
                        JSON_SET(
                            cms_slot_translation.config,
                            :newKey,
                            JSON_EXTRACT(cms_slot_translation.config, :oldKey)),
                        :oldKey
                    )
                    WHERE cms_slot.type = :elementType
                    AND cms_slot_translation.config IS NOT NULL
                    AND JSON_CONTAINS_PATH(cms_slot_translation.config, "one", :oldKey)
                    AND JSON_CONTAINS_PATH(cms_slot_translation.config, "one", :newKey) = 0
                ', [
                    'oldKey' => sprintf('$."%s"', $oldKey),
                    'newKey' => sprintf('$."%s"', $newKey),
                    'elementType' => $elementType,
                ]);
            }
        }

        foreach ($slotConfigTables as $table) {
            foreach ($slotIds as $elementType => $ids) {
                foreach ($renameMapping[$elementType] as $oldKey => $newKey) {
                    foreach ($ids as $slotId) {
                        $slotId = Uuid::fromBytesToHex($slotId);

                        $connection->executeStatement('
                            UPDATE `' . $table . '`
                            SET slot_config = JSON_REMOVE(
                                JSON_SET(slot_config, :newKey, JSON_EXTRACT(slot_config, :oldKey)),
                                :oldKey
                            )
                            WHERE slot_config IS NOT NULL
                            AND JSON_CONTAINS_PATH(slot_config, "one", :oldKey)
                            AND JSON_CONTAINS_PATH(slot_config, "one", :newKey) = 0
                        ', [
                            'oldKey' => sprintf('$."%s"."%s"', $slotId, $oldKey),
                            'newKey' => sprintf('$."%s"."%s"', $slotId, $newKey),
                        ]);
                    }
                }
            }
        }
    }
}
