<?php

namespace App\Support;

use League\CommonMark\Environment\EnvironmentBuilderInterface;
use League\CommonMark\Event\DocumentParsedEvent;
use League\CommonMark\Extension\ExtensionInterface;
use League\CommonMark\Node\Block\AbstractBlock;
use League\CommonMark\Node\NodeIterator;

/**
 * Ekstensi markdown: jarak antar paragraf mengikuti jumlah baris kosong yang
 * diketik. Bawaannya, markdown menyamakan satu baris kosong dengan beberapa.
 */
class KeepBlankLines implements ExtensionInterface
{
    public function register(EnvironmentBuilderInterface $environment): void
    {
        $environment->addEventListener(DocumentParsedEvent::class, $this->addSpacing(...));
    }

    private function addSpacing(DocumentParsedEvent $event): void
    {
        foreach ($event->getDocument()->iterator(NodeIterator::FLAG_BLOCKS_ONLY) as $block) {
            $previous = $block->previous();

            if (! $previous instanceof AbstractBlock) {
                continue;
            }

            $blankLines = $block->getStartLine() - $previous->getEndLine() - 1;

            if ($blankLines > 0) {
                // 1lh = tinggi satu baris teks.
                $block->data->set('attributes/style', "margin-top: {$blankLines}lh");
            }
        }
    }
}
