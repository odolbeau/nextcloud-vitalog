<?php

declare(strict_types=1);

namespace OCA\Vitalog\Tests\Unit;

use OCA\Vitalog\Calendar\BookingDescription;
use PHPUnit\Framework\TestCase;

class BookingDescriptionTest extends TestCase {
	private const DOCTOLIB = "Informations pratiques :\n* Au Rez-de-chaussée\n* Sans ascenseur\n* Code : 58B64\n\nAutres informations :\n* Fond de cour.\n\n"
		. "Pour annuler ou déplacer votre RDV, cliquez sur le lien ci-dessous :\nhttps://www.doctolib.fr/guest_access/E7AqrPRZ?anonymous_origin=ics_attachment\n\nVia Doctolib";

	public function testSplitsADoctolibDescription(): void {
		self::assertSame([
			'manageUrl' => 'https://www.doctolib.fr/guest_access/E7AqrPRZ?anonymous_origin=ics_attachment',
			'practicalInfo' => "Au Rez-de-chaussée\nSans ascenseur\nCode : 58B64\nFond de cour.",
			'notes' => null,
		], BookingDescription::split(self::DOCTOLIB));
	}

	public function testKeepsWhatItDoesNotRecognise(): void {
		$split = BookingDescription::split("Apporter la carte vitale\r\n\r\nInformations pratiques :\r\n* 2e étage\r\n\r\nVia Doctolib");

		self::assertSame(['manageUrl' => null, 'practicalInfo' => '2e étage', 'notes' => 'Apporter la carte vitale'], $split);
	}

	public function testALinkInsideASentenceIsTakenButTheSentenceStays(): void {
		$split = BookingDescription::split('Annulation : voir https://example.org/rdv/12, merci');

		self::assertSame('https://example.org/rdv/12', $split['manageUrl']);
		self::assertSame('Annulation : voir https://example.org/rdv/12, merci', $split['notes']);
	}

	public function testAHeadingWithoutBulletsStaysInTheNotes(): void {
		self::assertSame(
			['manageUrl' => null, 'practicalInfo' => null, 'notes' => "Informations pratiques :\nÀ jeun"],
			BookingDescription::split("Informations pratiques :\nÀ jeun"),
		);
	}

	public function testNothingToSplit(): void {
		self::assertSame(['manageUrl' => null, 'practicalInfo' => null, 'notes' => null], BookingDescription::split(null));
		self::assertSame(['manageUrl' => null, 'practicalInfo' => null, 'notes' => null], BookingDescription::split("  \n "));
	}
}
