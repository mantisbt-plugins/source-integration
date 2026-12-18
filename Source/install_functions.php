<?php
# Copyright (c) 2026 Damien Regad
# Licensed under the MIT license

use Mantis\Exceptions\ClientException;

/**
 * Install UpdateFunction to delete orphaned user records.
 *
 * Plugin versions < 2.9.4 did not delete Source username mapping when the
 * associated user was deleted, resulting in orphaned records in the table (#439).
 *
 * @return int 2 if success
 * @throws ClientException
 */
function install_delete_orphan_source_user() {
	$t_source_user_table = plugin_table( 'user' );
	$t_mantis_user_table = db_get_table( 'user' );

	$t_sql = <<< SQL
		DELETE FROM $t_source_user_table siu
		WHERE NOT EXISTS (
			SELECT 1 FROM $t_mantis_user_table AS u 
			WHERE u.id = siu.user_id
		)
		SQL;

	$t_query = new DbQuery( $t_sql );
	return $t_query->execute() === false ? false : 2;
}
