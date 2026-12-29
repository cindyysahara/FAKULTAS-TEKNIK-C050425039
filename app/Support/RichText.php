<?php

namespace App\Support;

use DOMDocument;
use DOMDocumentFragment;
use DOMElement;
use DOMNode;
use Illuminate\Support\Str;

class RichText
{
    /**
     * Tag HTML yang diizinkan tampil di halaman publik. Semua atribut selalu dibuang.
     *
     * @var array<int, string>
     */
    private const ALLOWED_TAGS = [
        'p', 'br', 'ul', 'ol', 'li', 'strong', 'em', 'b', 'i', 'u', 'h2', 'h3', 'h4', 'blockquote',
    ];

    /**
     * Tag yang seluruh isinya harus dibuang, bukan hanya tag pembungkusnya.
     *
     * @var array<int, string>
     */
    private const DROP_TAGS = [
        'script', 'style', 'noscript', 'iframe', 'object', 'embed', 'svg', 'math', 'template',
    ];

    public static function excerpt(?string $text, int $limit = 150): string
    {
        $plain = html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = preg_replace('/\s+/u', ' ', trim($plain)) ?? '';

        return Str::limit($plain, $limit, '...');
    }

    /**
     * Mengubah isi kolom body (teks biasa per baris atau HTML sederhana dari seeder/admin)
     * menjadi HTML yang aman untuk ditampilkan.
     */
    public static function toHtml(?string $body): string
    {
        if (! is_string($body) || trim($body) === '') {
            return '';
        }

        $trimmed = trim($body);

        if (preg_match('/<\s*\/?\s*[a-zA-Z]/', $trimmed) !== 1) {
            $lines = preg_split('/\R/u', $trimmed) ?: [];
            $paragraphs = [];

            foreach ($lines as $line) {
                $line = trim($line);
                if ($line !== '') {
                    $paragraphs[] = '<p>'.e($line).'</p>';
                }
            }

            return implode('', $paragraphs);
        }

        $source = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $source->loadHTML(
            '<!DOCTYPE html><html><head><meta charset="utf-8"></head><body><div id="rich-text-root">'.$trimmed.'</div></body></html>',
            LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $source->getElementById('rich-text-root');
        if (! $root instanceof DOMElement) {
            $roots = $source->getElementsByTagName('div');
            $root = $roots->length > 0 ? $roots->item(0) : null;
        }

        if (! $root instanceof DOMElement) {
            return '<p>'.e(strip_tags($trimmed)).'</p>';
        }

        $target = new DOMDocument('1.0', 'UTF-8');
        $wrapper = $target->createElement('div');
        $target->appendChild($wrapper);

        foreach ($root->childNodes as $child) {
            $cleanNode = self::cleanNode($child, $target);
            if ($cleanNode !== null) {
                $wrapper->appendChild($cleanNode);
            }
        }

        $html = '';
        foreach ($wrapper->childNodes as $child) {
            $html .= $target->saveHTML($child);
        }

        return trim($html);
    }

    private static function cleanNode(DOMNode $node, DOMDocument $target): ?DOMNode
    {
        if ($node->nodeType === XML_TEXT_NODE) {
            return $target->createTextNode($node->nodeValue ?? '');
        }

        if ($node->nodeType !== XML_ELEMENT_NODE) {
            return null;
        }

        $tag = strtolower($node->nodeName);

        if (in_array($tag, self::DROP_TAGS, true)) {
            return null;
        }

        $clean = in_array($tag, self::ALLOWED_TAGS, true)
            ? $target->createElement($tag)
            : $target->createDocumentFragment();

        foreach ($node->childNodes as $child) {
            $cleanChild = self::cleanNode($child, $target);
            if ($cleanChild !== null) {
                $clean->appendChild($cleanChild);
            }
        }

        if ($clean instanceof DOMDocumentFragment && ! $clean->hasChildNodes()) {
            return null;
        }

        return $clean;
    }
}
