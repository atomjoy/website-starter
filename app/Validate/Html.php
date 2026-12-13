<?php

namespace App\Validate;

use DOMDocument;
use DOMElement;
use DOMXPath;
use DOMAttr;

class Html
{
	/**
	 * Automatycznie domyka tagi HTML i naprawia strukturę dokumentu.
	 *
	 * @param string|null $html Kod HTML do sformatowania.
	 * @param array $tagsToRemove Lista tagów do całkowitego usunięcia (np. ['script', 'code']).
	 * @param bool $onEvents Usuwa onclick, onload, on... events.
	 * @param bool $jsEvents Usuwa javascript:, vbscript: i data: z atrybutów.
	 * @return string Sformatowany i bezpieczny kod HTML.
	 */
	static public function format(?string $html, array $tagsToRemove = ['script'], bool $onEvents = true, bool $jsEvents = true): string
	{
		if (empty($html)) {
			return '';
		}

		$dom = new DOMDocument();

		// Ignorujemy błędy składniowe niepoprawnego HTML
		libxml_use_internal_errors(true);

		// Wczytujemy HTML z wymuszeniem UTF-8
		$dom->loadHTML(
			'<?xml encoding="UTF-8">' . $html,
			LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NOERROR | LIBXML_NOWARNING
		);

		$xpath = new DOMXPath($dom);

		if (!empty($tagsToRemove)) {
			$xpathExpression = '//' . implode(' | //', $tagsToRemove);
			$elementsToRemove = $xpath->query($xpathExpression);

			if ($elementsToRemove) {
				for ($i = $elementsToRemove->length - 1; $i >= 0; $i--) {
					$node = $elementsToRemove->item($i);
					if ($node && $node->parentNode) {
						$node->parentNode->removeChild($node);
					}
				}
			}
		}

		// Atrybuty inline JS (np. onerror, onclick)
		if ($onEvents) {
			$attributesToRemove = $xpath->query('//@*[starts-with(name(), "on")]');
			if ($attributesToRemove) {
				$queue = [];

				foreach ($attributesToRemove as $attribute) {
					if ($attribute instanceof DOMAttr && $attribute->ownerElement) {
						$queue[] = [
							'element' => $attribute->ownerElement,
							'name'    => $attribute->name
						];
					}
				}

				foreach ($queue as $item) {
					$item['element']->removeAttribute($item['name']);
				}
			}
		}

		// Blokowanie linków i zasobów typu "javascript:...", "vbscript:..." oraz "data:..."
		if ($jsEvents) {
			$urlElements = $xpath->query('
				//a[@href] | //area[@href] |
				//img[@src or @srcset] | //video[@src or @poster] | //audio[@src] | //source[@src or @srcset] |
				//iframe[@src or @srcdoc] | //frame[@src] |
				//object[@data] | //embed[@src]
			');

			if ($urlElements) {
				foreach ($urlElements as $element) {
					if (!$element instanceof DOMElement) {
						continue;
					}

					$attributesToCheck = ['href', 'src', 'srcset', 'poster', 'data', 'srcdoc'];

					foreach ($attributesToCheck as $attr) {
						if (!$element->hasAttribute($attr)) {
							continue;
						}

						$value = $element->getAttribute($attr);

						// Dekodujemy encje HTML (zabezpieczenie przed np. &#x6A;avascript:)
						$decodedValue = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');

						// Usuwamy absolutnie wszystkie białe znaki (\t, \n, \r, spacje)
						$cleanedValue = preg_replace('/\s+/u', '', $decodedValue);
						$cleanedValue = strtolower($cleanedValue);

						// Wykrywanie niebezpiecznych protokołów
						if (
							str_starts_with($cleanedValue, 'javascript:') ||
							str_starts_with($cleanedValue, 'data:') ||
							str_starts_with($cleanedValue, 'vbscript:')
						) {
							if ($attr === 'href') {
								$element->setAttribute('href', '#');
							} else {
								$element->removeAttribute($attr);
							}
						}
					}
				}
			}
		}

		libxml_clear_errors();

		$outputHtml = $dom->saveHTML();
		$outputHtml = str_replace('<?xml encoding="UTF-8">', '', $outputHtml);

		return trim($outputHtml);
	}
}
