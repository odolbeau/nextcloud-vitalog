<?php

declare(strict_types=1);

namespace OCA\Vitalog\Calendar;

/**
 * Découpe la description d'un événement de plateforme de rendez-vous (Doctolib…) en trois : le lien pour annuler ou déplacer
 * le rendez-vous, les informations pratiques du lieu (étage, ascenseur, code d'accès…) et le reste, qui reste dans les notes.
 *
 * Doctolib écrit par exemple « Informations pratiques :\n* Au Rez-de-chaussée\n* Code : 58B64\n\nAutres informations :\n*
 * Fond de cour.\n\nPour annuler ou déplacer votre RDV, cliquez sur le lien ci-dessous :\nhttps://…\n\nVia Doctolib ».
 */
final class BookingDescription {
	/** Titres des listes d'informations sur le lieu. */
	private const PLACE_HEADINGS = '/^(?:informations? pratiques?|autres? informations?|practical information|other information)\s*:\s*$/iu';
	private const BULLET = '/^\s*[*•-]\s+(\S.*)$/u';
	private const URL = '~https?://[^\s<>"]+~i';
	/** Signature de la plateforme, sans intérêt dans les notes. */
	private const FOOTER = '/^via\s+doctolib\s*$/iu';

	/** @return array{manageUrl: ?string, practicalInfo: ?string, notes: ?string} */
	public static function split(?string $description): array {
		if ($description === null || trim($description) === '') {
			return ['manageUrl' => null, 'practicalInfo' => null, 'notes' => null];
		}
		$lines = preg_split('/\R/u', $description) ?: [];

		[$lines, $info] = self::takePlaceInfo($lines);
		[$lines, $url] = self::takeUrl($lines);
		$lines = array_values(array_filter($lines, static fn (string $line): bool => preg_match(self::FOOTER, trim($line)) !== 1));
		$notes = trim((string)preg_replace('/\n{3,}/', "\n\n", implode("\n", $lines)));

		return [
			'manageUrl' => $url,
			'practicalInfo' => $info === [] ? null : implode("\n", $info),
			'notes' => $notes === '' ? null : $notes,
		];
	}

	/**
	 * @param list<string> $lines
	 * @return array{list<string>, list<string>} les lignes restantes, puis les informations (une par puce, sans la puce)
	 */
	private static function takePlaceInfo(array $lines): array {
		$kept = [];
		$info = [];
		for ($i = 0, $count = count($lines); $i < $count; $i++) {
			if (preg_match(self::PLACE_HEADINGS, trim($lines[$i])) !== 1) {
				$kept[] = $lines[$i];
				continue;
			}
			$bullets = [];
			while ($i + 1 < $count && preg_match(self::BULLET, $lines[$i + 1], $match) === 1) {
				$bullets[] = trim($match[1]);
				$i++;
			}
			if ($bullets === []) {
				$kept[] = $lines[$i];
			} else {
				$info = [...$info, ...$bullets];
			}
		}

		return [$kept, $info];
	}

	/**
	 * Le premier lien du texte ; sa ligne disparaît quand elle ne contient que lui, avec la phrase qui l'introduit (« … ci-dessous : »).
	 *
	 * @param list<string> $lines
	 * @return array{list<string>, ?string}
	 */
	private static function takeUrl(array $lines): array {
		foreach ($lines as $index => $line) {
			if (preg_match(self::URL, $line, $match) !== 1) {
				continue;
			}
			$url = rtrim($match[0], '.,;)');
			if (trim($line) === $match[0]) {
				if ($index > 0 && str_ends_with(rtrim($lines[$index - 1]), ':')) {
					unset($lines[$index - 1]);
				}
				unset($lines[$index]);
			}

			return [array_values($lines), $url];
		}

		return [$lines, null];
	}
}
