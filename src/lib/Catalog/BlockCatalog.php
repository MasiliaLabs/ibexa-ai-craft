<?php

declare(strict_types=1);

namespace Masilia\IbexaAiCraft\Catalog;

use Ibexa\Contracts\Core\Repository\ContentTypeService;
use Ibexa\Contracts\Core\Repository\Exceptions\NotFoundException;
use Ibexa\Contracts\Core\Repository\Values\ContentType\ContentType;
use Masilia\Contracts\IbexaAi\Content\ContentTypeSchemas;
use Masilia\IbexaAiCraft\Support\Conventions;
use Masilia\IbexaAiCraft\Support\ConventionsSource;
use Psr\Cache\CacheItemPoolInterface;

/** @internal */
final class BlockCatalog
{
    private const string MATRIX = 'ibexa_matrix';
    private const string RELATION_LIST = 'ibexa_object_relation_list';
    private const string CACHE_KEY = 'masilia_ai_craft.block_catalog.available_blocks.v1';
    private const int CACHE_TTL = 3600; // 1 hour; invalidated by AI cache warmer too

    /**
     * Request-scoped memoization on top of the PSR-6 pool.
     *
     * @var array<string, array{identifier: string, name: string, fields: array<string, array<string, mixed>>}>|null
     */
    private ?array $memo = null;

    public function __construct(
        private readonly ContentTypeService $contentTypeService,
        private readonly CacheItemPoolInterface $cache,
        private readonly ContentTypeSchemas $schemas,
        private readonly ConventionsSource $conventionsSource = new Conventions(),
    ) {
    }

    /**
     * Get all available block content types with detailed per-field schemas.
     *
     * Each block entry is shaped as:
     *   {
     *     identifier: 'info_cards',
     *     name: 'Info Cards',
     *     fields: {
     *       cards: {type: 'ezmatrix', required: true, columns: [{identifier: 'icon', name: 'Icon'}, ...]},
     *       items: {type: 'ezobjectrelationlist', required: false, allowedTypes: ['card_item']},
     *       title: {type: 'ezstring', required: false}
     *     }
     *   }
     *
     * @return array<string, array{identifier: string, name: string, fields: array<string, array<string, mixed>>}>
     */
    public function getAvailableBlocks(): array
    {
        if ($this->memo !== null) {
            return $this->memo;
        }

        $item = $this->cache->getItem(self::CACHE_KEY.'.'.md5($this->conventionsSource->conventions()->blockGroup));
        if ($item->isHit()) {
            return $this->memo = $item->get();
        }

        $blocks = [];
        foreach ($this->loadBlockTypes() as $type) {
            $blocks[$type->getIdentifier()] = [
                'identifier' => $type->getIdentifier(),
                'name' => $type->getName() ?? $type->getIdentifier(),
                'fields' => $this->schemas->fields($type),
            ];
        }

        $item->set($blocks)->expiresAfter(self::CACHE_TTL);
        $this->cache->save($item);

        return $this->memo = $blocks;
    }

    /**
     * Get the full schema for a single block type (or null if unknown).
     *
     * @return array{identifier: string, name: string, fields: array<string, array<string, mixed>>}|null
     */
    public function getBlockSchema(string $blockTypeId): ?array
    {
        return $this->getAvailableBlocks()[$blockTypeId] ?? null;
    }

    /**
     * Render a flat list of installed block types with their field schemas.
     *
     * Lists only blocks that are actually installed in Ibexa — the LLM
     * derives semantic grouping (hero / text / cards / etc.) at planning
     * time. Matrix column identifiers and relation-list allowed types
     * are inlined so the LLM can produce correct plan arguments.
     *
     * Example output:
     *   Available block types:
     *     - hero_banner (title:ezstring, subtitle:ezstring, image:ezimage)
     *     - info_cards (cards:ezmatrix[icon,title,body], items:ezobjectrelationlist<card_item>)
     */
    public function renderBlockSummary(): string
    {
        $blocks = $this->getAvailableBlocks();
        if ($blocks === []) {
            return '';
        }

        $lines = ['Available block types:'];
        foreach ($blocks as $info) {
            $identifier = $info['identifier'];
            if ($identifier === '') {
                continue;
            }
            $lines[] = sprintf('  - %s (%s)', $identifier, $this->formatFields($info['fields']));
        }

        return implode("\n", $lines);
    }

    /**
     * @param array<string, array<string, mixed>> $fields
     */
    private function formatFields(array $fields): string
    {
        $parts = [];
        foreach ($fields as $fieldId => $fieldInfo) {
            $typeStr = (string) ($fieldInfo['type'] ?? '');
            $suffix = $this->fieldSuffix($fieldInfo);
            $parts[] = $fieldId.':'.$typeStr.$suffix;
        }

        return implode(', ', $parts);
    }

    /**
     * @param array<string, mixed> $fieldInfo
     */
    private function fieldSuffix(array $fieldInfo): string
    {
        $type = (string) ($fieldInfo['type'] ?? '');
        $columns = $fieldInfo['columns'] ?? null;
        if ($type === self::MATRIX && is_array($columns) && $columns !== []) {
            $cols = array_column($columns, 'identifier');

            return '['.implode(',', $cols).']';
        }
        $allowedTypes = $fieldInfo['allowedTypes'] ?? null;
        if ($type === self::RELATION_LIST && is_array($allowedTypes) && $allowedTypes !== []) {
            return '<'.implode('|', $allowedTypes).'>';
        }

        return '';
    }

    /**
     * @return ContentType[]
     */
    private function loadBlockTypes(): array
    {
        try {
            $group = $this->contentTypeService->loadContentTypeGroupByIdentifier($this->conventionsSource->conventions()->blockGroup);
        } catch (NotFoundException) {
            return [];
        }

        $types = $this->contentTypeService->loadContentTypes($group);

        return is_array($types) ? array_values($types) : iterator_to_array($types, false);
    }
}
