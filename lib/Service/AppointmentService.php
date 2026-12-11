<?php

declare(strict_types=1);

namespace OCA\Vitalog\Service;

use InvalidArgumentException;
use OCA\Vitalog\Db\Appointment;
use OCA\Vitalog\Db\AppointmentLabelMapper;
use OCA\Vitalog\Db\AppointmentMapper;
use OCA\Vitalog\Db\AttachmentMapper;
use OCA\Vitalog\Db\LabelMapper;
use OCA\Vitalog\Db\PlaceMapper;
use OCA\Vitalog\Db\PractitionerMapper;
use OCP\AppFramework\Db\DoesNotExistException;

class AppointmentService {
	public function __construct(
		private AppointmentMapper $mapper,
		private PractitionerMapper $practitionerMapper,
		private PlaceMapper $placeMapper,
		private AttachmentMapper $attachmentMapper,
		private LabelMapper $labelMapper,
		private AppointmentLabelMapper $labelLinks,
	) {
	}

	/** @return list<Appointment> */
	public function findAll(string $userId): array {
		return $this->mapper->findAll($userId);
	}

	public function find(int $id, string $userId): Appointment {
		try {
			return $this->mapper->find($id, $userId);
		} catch (DoesNotExistException) {
			throw new NotFoundException();
		}
	}

	/**
	 * @param ?string $calendarUid UID de l'événement d'origine (fichier .ics importé) : un même événement n'est importé qu'une fois
	 */
	public function create(string $userId, int $startsAt, int $duration, ?int $practitionerId, ?int $placeId, ?string $reason, ?string $notes, array $labelIds = [], ?int $price = null, ?string $calendarUid = null, ?string $manageUrl = null): Appointment {
		$appointment = new Appointment();
		$appointment->setUserId($userId);
		$this->fill($appointment, $userId, $startsAt, $duration, $practitionerId, $placeId, $reason, $notes, $price, $manageUrl);
		$calendarUid = Validator::optionalText($calendarUid, Validator::NAME_MAX, 'calendarUid');
		if ($calendarUid !== null && $this->mapper->findByCalendarUid($calendarUid, $userId) !== null) {
			throw new InvalidArgumentException('Already imported');
		}
		$appointment->setCalendarUid($calendarUid);
		$labelIds = $this->validLabelIds($userId, $labelIds);
		$appointment = $this->mapper->insert($appointment);
		$this->labelLinks->replace($appointment->getId(), $labelIds);

		return $appointment;
	}

	public function update(int $id, string $userId, int $startsAt, int $duration, ?int $practitionerId, ?int $placeId, ?string $reason, ?string $notes, array $labelIds = [], ?int $price = null, ?string $manageUrl = null): Appointment {
		$appointment = $this->find($id, $userId);
		$this->fill($appointment, $userId, $startsAt, $duration, $practitionerId, $placeId, $reason, $notes, $price, $manageUrl);
		$labelIds = $this->validLabelIds($userId, $labelIds);
		$appointment = $this->mapper->update($appointment);
		$this->labelLinks->replace($id, $labelIds);

		return $appointment;
	}

	public function delete(int $id, string $userId): Appointment {
		$appointment = $this->find($id, $userId);
		$this->attachmentMapper->deleteByAppointment($id);
		$this->labelLinks->deleteByAppointment($id);

		return $this->mapper->delete($appointment);
	}

	/**
	 * @param list<int> $appointmentIds
	 * @return array<int, list<int>> identifiants de libellés, indexés par rendez-vous
	 */
	public function labelIdsFor(array $appointmentIds): array {
		return $this->labelLinks->idsByAppointments($appointmentIds);
	}

	/**
	 * Les libellés doivent appartenir à l'utilisateur.
	 *
	 * @param list<int> $labelIds
	 * @return list<int>
	 */
	private function validLabelIds(string $userId, array $labelIds): array {
		$labelIds = array_values(array_unique(array_map(intval(...), $labelIds)));
		if ($labelIds === []) {
			return [];
		}
		$known = array_map(static fn ($label): int => $label->getId(), $this->labelMapper->findAll($userId));
		if (array_diff($labelIds, $known) !== []) {
			throw new InvalidArgumentException('Unknown label');
		}
		sort($labelIds);

		return $labelIds;
	}

	private function fill(Appointment $appointment, string $userId, int $startsAt, int $duration, ?int $practitionerId, ?int $placeId, ?string $reason, ?string $notes, ?int $price = null, ?string $manageUrl = null): void {
		if ($duration <= 0 || $duration > Validator::DURATION_MAX) {
			throw new InvalidArgumentException('Invalid duration');
		}
		if ($price !== null && ($price < 0 || $price > Validator::PRICE_MAX)) {
			throw new InvalidArgumentException('Invalid price');
		}
		if ($startsAt < 0) {
			throw new InvalidArgumentException('Invalid date');
		}
		// Les références doivent appartenir à l'utilisateur (lève DoesNotExistException sinon).
		try {
			if ($practitionerId !== null) {
				$this->practitionerMapper->find($practitionerId, $userId);
			}
			if ($placeId !== null) {
				$this->placeMapper->find($placeId, $userId);
			}
		} catch (DoesNotExistException) {
			throw new InvalidArgumentException('Unknown practitioner or place');
		}
		$appointment->setStartsAt($startsAt);
		$appointment->setDuration($duration);
		$appointment->setPractitionerId($practitionerId);
		$appointment->setPlaceId($placeId);
		$appointment->setReason(Validator::optionalText($reason, Validator::NAME_MAX, 'reason'));
		$appointment->setPrice($price);
		$appointment->setNotes(Validator::optionalText($notes, Validator::NOTES_MAX, 'notes'));
		$appointment->setManageUrl(Validator::optionalUrl($manageUrl, 'manageUrl'));
	}
}
