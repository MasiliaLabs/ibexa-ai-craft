<?php

declare(strict_types=1);

namespace Masilia\IbexaAiCraft\Mining;

use Ibexa\Contracts\Core\Repository\Repository;
use Ibexa\Contracts\Core\Repository\Values\Content\Query;
use Ibexa\Contracts\Core\Repository\Values\Content\Query\Criterion;
use Ibexa\Core\FieldType\RelationList\Value as RelationListValue;
use Masilia\IbexaAiCraft\Support\Conventions;
use Masilia\IbexaAiCraft\Support\ConventionsSource;
use Throwable;

/**
 * Reads the pages of a site and says how they are built: the blocks they use, in which order, and what is filled in.
 * It is what lets the assistant build a new page like the existing ones instead of from a general idea of a page.
 */
final readonly class ConventionMiner
{
    private const MAX_BLOCKS_PER_PAGE = 40;

    public function __construct(
        private Repository $repository,
        private ConventionsSource $conventionsSource,
    ) {
    }

    /**
     * @return array<string, mixed> See {@see PagePatterns::summarize()}, plus "page_type", "root_location_id" and the block types the page accepts but the sample never uses
     */
    public function mine(int $rootLocationId, int $maxPages = 60): array
    {
        $pages = $this->describePages($rootLocationId, $maxPages);
        $summary = PagePatterns::summarize($pages);
        $used = array_column($summary['block_types'], 'type');

        return $summary + [
            'page_type' => $this->conventionsSource->conventions()->pageType,
            'root_location_id' => $rootLocationId,
            'accepted_but_unused' => array_values(array_diff($this->acceptedBlockTypes(), $used)),
        ];
    }

    /**
     * @return list<array{title: string, blocks: list<array{type: string, children?: int, filled?: array<string, bool>}>}>
     */
    private function describePages(int $rootLocationId, int $maxPages): array
    {
        $root = $this->repository->getLocationService()->loadLocation($rootLocationId);
        $query = new Query([
            'filter' => new Criterion\LogicalAnd([
                new Criterion\ContentTypeIdentifier($this->conventionsSource->conventions()->pageType),
                new Criterion\Subtree($root->pathString),
            ]),
            'sortClauses' => [new Query\SortClause\DatePublished(Query::SORT_DESC)],
            'limit' => max(1, min($maxPages, 200)),
        ]);

        $contents = $this->repository->getContentService();
        $fieldTypes = $this->repository->getFieldTypeService();
        $pages = [];
        foreach ($this->repository->getSearchService()->findContentInfo($query)->searchHits as $hit) {
            $info = $hit->valueObject;
            try {
                $page = $contents->loadContent($info->id);
                $blocksValue = $page->getFieldValue($this->conventionsSource->conventions()->blocksField);
                $ids = $blocksValue instanceof RelationListValue ? $blocksValue->destinationContentIds : [];
            } catch (Throwable) {
                continue;
            }

            $blocks = [];
            foreach (array_slice(array_map('intval', $ids), 0, self::MAX_BLOCKS_PER_PAGE) as $blockId) {
                try {
                    $block = $contents->loadContent($blockId);
                } catch (Throwable) {
                    continue; // a block the user may not read, or one that is gone
                }
                $type = $block->getContentType();
                $filled = [];
                foreach ($type->getFieldDefinitions() as $definition) {
                    $value = $block->getFieldValue($definition->identifier);
                    $filled[$definition->identifier] = $value !== null && !$fieldTypes->getFieldType($definition->fieldTypeIdentifier)->isEmptyValue($value);
                }
                $entry = ['type' => $type->identifier, 'filled' => $filled];
                $itemsValue = $block->getFieldValue($this->conventionsSource->conventions()->itemsFieldFor($type->identifier));
                if ($itemsValue instanceof RelationListValue) {
                    $entry['children'] = count($itemsValue->destinationContentIds);
                }
                $blocks[] = $entry;
            }
            $pages[] = ['title' => $info->name, 'blocks' => $blocks];
        }

        return $pages;
    }

    /**
     * @return list<string> The block types the blocks field of a page accepts
     */
    private function acceptedBlockTypes(): array
    {
        try {
            $page = $this->repository->getContentTypeService()->loadContentTypeByIdentifier($this->conventionsSource->conventions()->pageType);

            return array_values((array) ($page->getFieldDefinition($this->conventionsSource->conventions()->blocksField)?->getFieldSettings()['selectionContentTypes'] ?? []));
        } catch (Throwable) {
            return [];
        }
    }
}
