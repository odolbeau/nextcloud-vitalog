<?php

declare(strict_types=1);

namespace OCA\Vitalog\Db;

use JsonSerializable;
use OCP\AppFramework\Db\Entity;

/**
 * @method string getUserId()
 * @method void setUserId(string $userId)
 * @method int|null getPractitionerId()
 * @method void setPractitionerId(?int $practitionerId)
 * @method int|null getPlaceId()
 * @method void setPlaceId(?int $placeId)
 * @method int getStartsAt()
 * @method void setStartsAt(int $startsAt)
 * @method int getDuration()
 * @method void setDuration(int $duration)
 * @method string|null getReason()
 * @method void setReason(?string $reason)
 * @method string|null getNotes()
 * @method void setNotes(?string $notes)
 * @method int|null getPrice()
 * @method void setPrice(?int $price)
 * @method string|null getManageUrl()
 * @method void setManageUrl(?string $manageUrl)
 * Import ponctuel : UID et calendrier de l'événement d'origine (pour ne pas l'importer deux fois).
 *
 * @method string|null getCalendarUid()
 * @method void setCalendarUid(?string $calendarUid)
 * @method string|null getCalendarUri()
 * @method void setCalendarUri(?string $calendarUri)
 */
class Appointment extends Entity implements JsonSerializable {
	protected ?string $userId = null;
	protected ?int $practitionerId = null;
	protected ?int $placeId = null;
	protected ?int $startsAt = null;
	protected ?int $duration = null;
	protected ?string $reason = null;
	protected ?string $notes = null;
	protected ?int $price = null;
	protected ?string $manageUrl = null;
	protected ?string $calendarUid = null;
	protected ?string $calendarUri = null;

	public function __construct() {
		$this->addType('practitionerId', 'integer');
		$this->addType('placeId', 'integer');
		$this->addType('startsAt', 'integer');
		$this->addType('duration', 'integer');
		$this->addType('price', 'integer');
	}

	public function jsonSerialize(): array {
		return [
			'id' => $this->getId(),
			'practitionerId' => $this->practitionerId,
			'placeId' => $this->placeId,
			'startsAt' => $this->startsAt,
			'duration' => $this->duration,
			'reason' => $this->reason,
			'notes' => $this->notes,
			'price' => $this->price,
			'manageUrl' => $this->manageUrl,
		];
	}
}
