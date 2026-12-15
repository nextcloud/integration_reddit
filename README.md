<!--
  - SPDX-FileCopyrightText: 2020 Nextcloud GmbH and Nextcloud contributors
  - SPDX-License-Identifier: CC0-1.0
-->
# Reddit integration into Nextcloud

**This app is deprecated and no longer maintained.**
Reddit is closing its public API. Reddit stopped accepting new requests for API access on 31 October 2026. From 12 January 2027, Reddit starts closing access for apps and users that have not registered. Reddit plans to close public access for all remaining apps and users in March 2027. We cannot get API access to test or fix this app. The default Nextcloud Reddit OAuth app no longer works, so users can only connect if an admin already has a Reddit OAuth app of their own and enters its client ID, and its secret if it has one, in the admin settings. Admins who do this should register that Reddit OAuth app at <https://developers.reddit.com/app-registration>, but even then this app will most likely stop working in March 2027. Version 2.4.1 is the last release. This app will not be updated, and the app store will not offer it for Nextcloud 37 or later.

🛸 Reddit integration provides a dashboard widget displaying your recent subscribed news.

## 🔧 Configuration

### User settings

The account configuration happens in the "Connected accounts" user settings section.

A link to the "Connected accounts" user settings section will be displayed in the widget for users who didn't configure a Reddit account.

### Admin settings

There also is a "Connected accounts" **admin** settings section, where an admin can enter the client ID of a Reddit OAuth app of their own, and its secret if it has one. The default Nextcloud Reddit OAuth app no longer works, so users can only connect through a Reddit OAuth app whose client ID the admin enters there.

## Audit log

With the Auditing / Logging app (`admin_audit`) enabled, these actions are written to the audit log:

| Operation | Logged when |
| --- | --- |
| `integration_reddit.oauth_client.updated` | An admin changes the Reddit OAuth client ID or secret (setting names are logged, not their values) |
| `integration_reddit.account.connected` | A user connects their Reddit account (the Reddit user ID is logged, not the tokens) |
| `integration_reddit.account.disconnected` | A user disconnects their Reddit account |

## 🛠️ State of maintenance

This app is deprecated and no longer maintained. See the notice at the top.
