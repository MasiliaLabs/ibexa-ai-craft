<?php

declare(strict_types=1);

namespace Masilia\Bundle\IbexaAiCraft\DependencyInjection;

use Masilia\Contracts\IbexaBlocks\SharedConventions;
use Masilia\IbexaAiCraft\Support\Conventions;
use Masilia\IbexaAiCraft\Support\ConventionsSource;

/**
 * How a site is built is defined once: when masilia/ibexa-blocks is installed, its conventions for the site of the request
 * are the ones the assistant follows, so that it builds pages the way the front office renders them. Without it, the settings
 * of this bundle are used. Asked each time: the site is that of the request.
 *
 * @internal
 */
final readonly class BlocksConventions implements ConventionsSource
{
    private const array SHARED = ['page_type', 'blocks_field', 'items_field', 'items_field_by_type', 'block_group', 'content_groups', 'blocks_folder_suffix'];

    /**
     * @param array<string, mixed> $own The "conventions" node of this bundle
     */
    public function __construct(private array $own, private ?SharedConventions $blocks = null)
    {
    }

    public function conventions(): Conventions
    {
        if ($this->blocks === null) {
            return Conventions::fromSettings($this->own);
        }

        $shared = $this->blocks->sharedConventions();

        return Conventions::fromSettings(array_replace($this->own, array_intersect_key($shared, array_flip(self::SHARED))));
    }
}
