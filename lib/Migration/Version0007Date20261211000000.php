<?php

declare(strict_types=1);

namespace OCA\Vitalog\Migration;

use Closure;
use OCP\DB\ISchemaWrapper;
use OCP\DB\Types;
use OCP\Migration\IOutput;
use OCP\Migration\SimpleMigrationStep;

class Version0007Date20261211000000 extends SimpleMigrationStep {
	public function changeSchema(IOutput $output, Closure $schemaClosure, array $options): ?ISchemaWrapper {
		/** @var ISchemaWrapper $schema */
		$schema = $schemaClosure();
		$table = $schema->getTable('vitalog_appointments');
		if ($table->hasColumn('manage_url')) {
			return null;
		}
		// lien pour annuler ou déplacer le rendez-vous sur la plateforme de réservation
		$table->addColumn('manage_url', Types::STRING, ['notnull' => false, 'length' => 2048]);

		return $schema;
	}
}
