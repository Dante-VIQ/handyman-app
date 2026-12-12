<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Small, dependency-free HTML to Markdown converter for the public pages,
 * used to answer "Accept: text/markdown" requests from AI agents.
 */
class HtmlToMarkdown
{
    private const SKIP = ['script', 'style', 'nav', 'svg', 'form', 'iframe', 'noscript', 'button', 'select', 'textarea', 'input', 'head', 'footer', 'template'];

    public static function convert(string $html): string
    {
        $dom = new DOMDocument();
        $prev = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">' . $html);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $dom->getElementsByTagName('main')->item(0) ?? $dom->getElementsByTagName('body')->item(0);
        if (! $root) {
            return '';
        }

        $md = (new self())->node($root);
        $md = preg_replace("/[ \t]+\n/", "\n", $md);
        $md = preg_replace("/\n{3,}/", "\n\n", $md);

        return trim($md) . "\n";
    }

    private function children(DOMNode $n): string
    {
        $out = '';
        foreach ($n->childNodes as $c) {
            $out .= $this->node($c);
        }

        return $out;
    }

    private function inline(DOMNode $n): string
    {
        return trim(preg_replace('/\s+/', ' ', $this->children($n)));
    }

    private function node(DOMNode $n): string
    {
        if ($n->nodeType === XML_TEXT_NODE) {
            return preg_replace('/\s+/', ' ', $n->textContent);
        }
        if (! $n instanceof DOMElement) {
            return '';
        }

        $tag = strtolower($n->tagName);
        if (in_array($tag, self::SKIP, true) || $n->getAttribute('aria-hidden') === 'true' || $n->hasAttribute('hidden')) {
            return '';
        }

        switch ($tag) {
            case 'h1': case 'h2': case 'h3': case 'h4': case 'h5': case 'h6':
                $t = $this->inline($n);

                return $t === '' ? '' : "\n\n" . str_repeat('#', (int) $tag[1]) . ' ' . $t . "\n\n";
            case 'p':
                $t = $this->inline($n);

                return $t === '' ? '' : "\n\n" . $t . "\n\n";
            case 'br':
                return "\n";
            case 'strong': case 'b':
                $t = $this->inline($n);

                return $t === '' ? '' : '**' . $t . '**';
            case 'em': case 'i':
                $t = $this->inline($n);

                return ($t === '' || $n->getAttribute('class') && str_contains($n->getAttribute('class'), 'fa')) ? '' : '*' . $t . '*';
            case 'a':
                $t = $this->inline($n);
                $href = $n->getAttribute('href');
                if ($t === '' || $href === '' || str_starts_with($href, '#') || str_starts_with($href, 'javascript:')) {
                    return $t;
                }

                return '[' . $t . '](' . $href . ')';
            case 'ul': case 'ol':
                $i = 0;
                $out = "\n\n";
                foreach ($n->childNodes as $li) {
                    if ($li instanceof DOMElement && strtolower($li->tagName) === 'li') {
                        $t = $this->inline($li);
                        if ($t !== '') {
                            $out .= ($tag === 'ol' ? (++$i) . '. ' : '- ') . $t . "\n";
                        }
                    }
                }

                return $out . "\n";
            case 'dt':
                return "\n\n**" . $this->inline($n) . "**\n";
            case 'dd':
                return $this->inline($n) . "\n";
            case 'img':
                return '';
            default:
                $block = in_array($tag, ['div', 'section', 'article', 'header', 'main', 'li', 'tr', 'dl'], true);
                $t = $this->children($n);

                return $block ? "\n" . $t . "\n" : $t;
        }
    }
}
