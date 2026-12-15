<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Reddit\AuditLog;

/**
 * Operations the Reddit integration writes to the admin audit log, in the form `app.entity.action`
 *
 * The values are matched by log consumers (filters, alert rules, SIEM imports),
 * so changing one is a breaking change for them. Case names may be renamed.
 */
enum Operation: string {
	case OAuthClientUpdated = 'integration_reddit.oauth_client.updated';
	case AccountConnected = 'integration_reddit.account.connected';
	case AccountDisconnected = 'integration_reddit.account.disconnected';

	/**
	 * Short description of when the operation is logged, used for the documentation
	 */
	public function description(): string {
		return match ($this) {
			self::OAuthClientUpdated => 'An admin changed the Reddit OAuth client ID or secret; the setting names are logged, not their values',
			self::AccountConnected => 'A user connected their Reddit account; the Reddit user ID is logged, not the tokens',
			self::AccountDisconnected => 'A user disconnected their Reddit account',
		};
	}
}
