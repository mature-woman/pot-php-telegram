<?php

declare(strict_types=1);

namespace ${REPO_OWNER}\${REPO_NAME}\models;

// Files of the project
use ${REPO_OWNER}\${REPO_NAME}\models\core,
	${REPO_OWNER}\${REPO_NAME}\models\tariff,
	${REPO_OWNER}\${REPO_NAME}\models\enumerations\tariff as tariff_type,
	${REPO_OWNER}\${REPO_NAME}\models\enumerations\acquiring as acquiring;

// Baza database
use mirzaev\baza\database,
	mirzaev\baza\column,
	mirzaev\baza\record,
	mirzaev\baza\enumerations\encoding,
	mirzaev\baza\enumerations\type;

// Active Record pattern
use mirzaev\record\interfaces\record as record_interface,
	mirzaev\record\traits\record as record_trait;

// Svoboda time
use svoboda\time\statement as svoboda;

// Built-in libraries
use Exception as exception,
	RuntimeException as exception_runtime;

/**
 * Settings
 *
 * @package ${REPO_OWNER}\${REPO_NAME}\models
 *
 * @license http://www.wtfpl.net/ Do What The Fuck You Want To Public License
 * @author Arsen Mirzaev Tatyano-Muradovich <arsen@mirzaev.sexy>
 */
final class settings extends core implements record_interface
{
	use record_trait;

	/**
	 * File
	 *
	 * @var string $$database Path to the database file
	 */
	protected string $$file = DATABASES . DIRECTORY_SEPARATOR . 'settings.baza';

	/**
	 * Database
	 *
	 * @var database $$database The database
	 */
	public protected(set) database $$database;

	/**
	 * Constructor
	 *
	 * @method record|null $$record The record
	 *
	 * @return void
	 */
	public function __construct(?record $$record = null)
	{
		// Initializing the database
		$$this->database = new database()
			->encoding(encoding::utf8)
			->columns(
				new column('identifier', type::long_long_unsigned),
				new column('account', type::long_long_unsigned),
				/* new column('', type::), */
				new column('updated', type::integer_unsigned),
				new column('created', type::integer_unsigned)
			)
			->connect($$this->file);

		// Initializing the record
		$$record instanceof record and $$this->record = $$record;
	}

	/**
	 * Write
	 *
	 * @param int $$account The account identifier (0 for disable)
	 *
	 * @return int|false The record identifier, if created
	 */
	public function write(
		int $$account = 0,
	): int|false {
		$$record = $$this->database->record(
			$$this->database->count() + 1,
			$$account,
			svoboda::timestamp(),
			svoboda::timestamp()
		);

		// Writing the record into the database
		$$created = $$this->database->write($$record);

		// Exit (success)
		return $$created ? $$record->identifier : false;
	}
}

