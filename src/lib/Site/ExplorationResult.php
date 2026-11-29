<?php

declare(strict_types=1);

namespace Masilia\IbexaAiCraft\Site;

/**
 * Output of the SiteExplorer worker — unified exploration snapshot.
 *
 * @internal
 */
readonly class ExplorationResult
{
    /**
     * @param list<string>                           $siteaccesses             All configured siteaccesses
     * @param string|null                            $matchedSiteaccess        Fuzzy-matched siteaccess from user input (null = no match)
     * @param int|null                               $rootLocationId           Root location ID of the matched siteaccess
     * @param array<string, mixed>                   $siteStructure            Browse result (children, etc.)
     * @param list<array<string, mixed>>             $parentCandidates         Candidate parent locations
     * @param array<array-key, array<string, mixed>> $blockTypes               Available block types: keyed by identifier, unless the theme of the site left some out (then a list)
     * @param list<string>                           $parentBlocksAllowedTypes Allowed block type identifiers on the parent page's "blocks" field
     * @param list<string>                           $notShownBlockTypes       Block types that exist but that the theme of the site has no template for (left out of blockTypes)
     * @param string|null                            $errorMessage             If exploration failed
     */
    public function __construct(
        public array $siteaccesses,
        public ?string $matchedSiteaccess,
        public ?int $rootLocationId,
        public array $siteStructure,
        public array $parentCandidates,
        public array $blockTypes,
        public array $parentBlocksAllowedTypes = [],
        public ?string $errorMessage = null,
        public array $notShownBlockTypes = [],
    ) {
    }

    public function hasError(): bool
    {
        return $this->errorMessage !== null;
    }

    public function hasMatchedSiteaccess(): bool
    {
        return $this->matchedSiteaccess !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'siteaccesses' => $this->siteaccesses,
            'matchedSiteaccess' => $this->matchedSiteaccess,
            'rootLocationId' => $this->rootLocationId,
            'siteStructure' => $this->siteStructure,
            'parentCandidates' => $this->parentCandidates,
            'blockTypes' => $this->blockTypes,
            'parentBlocksAllowedTypes' => $this->parentBlocksAllowedTypes,
            'notShownBlockTypes' => $this->notShownBlockTypes,
            'errorMessage' => $this->errorMessage,
        ];
    }
}
