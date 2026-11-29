<?php

declare(strict_types=1);

namespace Masilia\IbexaAiCraft\Tests\Bundle\DependencyInjection;

use Masilia\Bundle\IbexaAiCraft\DependencyInjection\BlocksConventions;
use Masilia\Contracts\IbexaBlocks\SharedConventions;
use PHPUnit\Framework\TestCase;

final class BlocksConventionsTest extends TestCase
{
    /** @param array<string, mixed> $values what the site says; the rest is what blocks says by default */
    private function blocks(array $values): SharedConventions
    {
        return new readonly class($values) implements SharedConventions {
            /** @param array<string, mixed> $values */
            public function __construct(private array $values)
            {
            }

            public function sharedConventions(): array
            {
                return array_replace([
                    'page_type' => 'page', 'blocks_field' => 'blocks', 'items_field' => 'items', 'items_field_by_type' => [],
                    'block_group' => 'Blocks', 'content_groups' => ['Content'], 'blocks_folder_suffix' => 'Blocks',
                ], $this->values);
            }
        };
    }

    public function testTheConventionsOfTheFrontOfficeAreTheOnesOfTheAssistant(): void
    {
        $c = (new BlocksConventions(['page_type' => 'page', 'layout_type' => 'my_layout'], $this->blocks([
            'page_type' => 'landing', 'items_field_by_type' => ['info_cards' => 'cards'],
        ])))->conventions();

        self::assertSame('landing', $c->pageType);
        self::assertSame('cards', $c->itemsFieldFor('info_cards'));
        self::assertSame('my_layout', $c->layoutType, 'what the front office does not know stays the assistant\'s own');
    }

    public function testTheSiteOfTheRequestDecidesAtEachCall(): void
    {
        $source = new BlocksConventions([], $this->blocks(['blocks_field' => 'sections']));

        self::assertSame('sections', $source->conventions()->blocksField);
    }

    public function testWithoutTheFrontOfficePackageTheOwnSettingsStand(): void
    {
        $c = (new BlocksConventions(['page_type' => 'article']))->conventions();

        self::assertSame('article', $c->pageType);
    }
}
