# Yggdrasil Connect for Blessing Skin

This plugin implements the [Yggdrasil Server Technical Specifications](https://github.com/yushijinhun/authlib-injector/wiki/Yggdrasil%20%E6%9C%8D%E5%8A%A1%E7%AB%AF%E6%8A%80%E6%9C%AF%E8%A7%84%E8%8C%83) and can be used in conjunction with [authlib-injector](https://github.com/yushijinhun/authlib-injector) and supported launchers to implement external login authentication for Minecraft . It can also work with the [Janus](https://github.com/bs-community/janus) project to implement OAuth authentication based on the [Yggdrasil Connect Protocol](https://github.com/yushijinhun/authlib-injector/issues/268).For more information about Yggdrasil Connect and Janus, please read the [About Yggdrasil Connect](# About-Yggdrasil-Connect) section below.

This plugin is a refactor of the original Yggdrasil API plugin. It uses Laravel Passport's Personal Access Token as the access token and binds the access token to the role by adding the role UUID to the JWT payload and resigning it.When enabling this plugin for the first time, be sure to follow the instructions in the [How to Use the Plugin](# How to Use the Plugin) section below. Otherwise, the plugin may not function properly.

This plugin does not need to be, and cannot be, enabled at the same time as the original Yggdrasil API plugin, but the plugin data is compatible with the original Yggdrasil Connect plugin.If you need to migrate from the original Yggdrasil API plugin to this plugin, be sure to follow step 3 in the [How to Use the Plugin](# How to Use the Plugin) section below to process the `uuid` table, otherwise this plugin will not work properly.

This plugin fixes several bugs in the original Yggdrasil API plugin to some extent. For more details, please read the [About Bug Fixes](# About-Bug-Fixes) section below.

## How to Use the Plugin

1. Install and enable this plugin through the Blessing Skin Plugin Marketplace.
2. Open the terminal and execute the command `php artisan yggc:create-personal-access-client` in the root directory of the Blessing Skin Server to create a Personal Access Client.

- After creation, please create a new configuration `PASSPORT_PERSONAL_ACCESS_CLIENT_ID` in .env and set its value to the Client ID of the Personal Access Client returned by the command.

3.  If you are migrating from the original Yggdrasil API plugin, please execute the `php artisan yggc:fix-uuid-table` command in the terminal to clear any anomalous data that may exist in the UUID table of the original Yggdrasil API plugin and to modify the structure of the data table.

- ** This command will directly delete some records in the `uuid` table, so be sure to back up the original `uuid` table before executing this command!!! **
- To understand what this command does to your `uuid` table, please read the [About Bug Fixes](# About-Bug-Fixes) section below .
- If you have not installed the original Yggdrasil API and have installed this plugin directly, you do not need to execute this command.

4.  To enable Yggdrasil Connect, after deploying Janus, enter the OpenID provider identifier of your Janus instance on the configuration page of this plugin.

- To learn what Yggdrasil Connect and Janus are, please read the[About Yggdrasil Connect](# About-Yggdrasil-Connect) section below .
- To learn how to deploy Janus, see the [Janus project's code repository](https://github.com/bs-community/janus).

## Known Issues-

In some cases, users may encounter an HTTP 500 error when logging in through a traditional Auth Server; or when requesting OAuth authorization, they may still encounter an `invalid_scopes` error even after requesting the correct scope .

- To understand the cause of this issue, please refer to [bs-community/blessing-skin-server#661 (comment)](https://github.com/bs-community/blessing-skin-server/pull/661#issuecomment-3008486580).
- This issue can be resolved by restarting (disabling and then re-enabling) this plugin in the plugin management section, or by upgrading Blessing Skin Server to the latest development version.

## About Yggdrasil Connect

Yggdrasil Connect is a Minecraft external login authentication protocol based on the OAuth 2.0 and OpenID Connect protocols. Its core objective is to replace the Auth Server component of the Yggdrasil API, thereby improving the security and user experience of the authlib-injector external login solution.

In the Auth Server part of the Yggdrasil API, users need to directly expose their usernames and passwords to third-party applications in order to access the Yggdrasil API through third-party applications, which increases the risk of leakage of key information from user accounts. Furthermore, the design of this part of the API hardly takes two-factor authentication into consideration, and it cannot adequately protect the security of user accounts.Furthermore, due to differences in how various third-party applications implement this part, users experience a highly fragmented login experience across different applications. Issues often arise where incomplete application implementations prevent users from logging in properly.

Yggdrasil Connect was created to address these issues.Through the OAuth 2.0 and OpenID Connect protocols, Yggdrasil Connect can unify the login experience for users across different applications, while also making it easier for each authentication server to design its own user authentication method to ensure the security of user accounts.

For Blessing Skin Server, Yggdrasil Connect also solves the problem of "users who register via social media OAuth do not have a password by default and cannot log in to the launcher": With Yggdrasil Connect, users can log in to the skin site via their social media accounts and grant permission to the launcher without having to enter a password.

For more information about the Yggdrasil Connect protocol, please read the [Yggdrasil Connect Protocol Specification](https://github.com/yushijinhun/authlib-injector/issues/268).

### Enable Yggdrasil Connect for Blessing Skin Server

To enable Yggdrasil Connect for Blessing Skin Server, Janus must be deployed.

Janus is a Yggdrasil Connect server that runs independently of the Blessing Skin Server but uses the same database as the Blessing Skin Server .Since the Laravel framework lacks a suitable OpenID Connect server-side extension package, Yggdrasil Connect is implemented using this external OpenID Connect server-side approach.

To learn how to deploy Janus, please see the [Janus project's code repository](https://github.com/bs-community/janus).

## About Bug Fixes

To some extent, this plugin fixes several bugs in the original Yggdrasil API plugin that affect the user experience and even prevent users from logging into Minecraft game servers normally:

- ** When logging in with a profile name, the profile is not automatically selected ** ([#123](https://github.com/bs-community/blessing-skin-plugins/issues/123)):
- When a user logs in using a profile name, this plugin automatically binds the Access Token to the profile corresponding to the profile name and adds the `selectedProfile` field to the API response.
- At the same time, for scenarios where the profile to which the Access Token is bound can be determined when issuing the Access Token (logging in with a profile name, token refresh), the `availableProfiles` field in the API response will only contain information about the profile to which the Access Token is bound, to avoid abnormal behavior on the client side.
- ** Inconsistent data in the uuid table **([#151](https://github.com/bs-community/blessing-skin-plugins/issues/151)):
- This plugin has redesigned the `uuid` table, changing the field that associates UUID records with the character model from the character name (`name`) to the PID (`pid`).At the same time, this plugin adds UNIQUE constraints to the `pid`, `name` , and `uuid` fields in the `uuid` table to ensure that there are no two records with the same PID, profile name, or UUID.Therefore, when migrating from the original Yggdrasil API plugin to this plugin, you must execute the `php artisan yggc:fix-uuid-table` command in the terminal to clear abnormal data in the `uuid` table and add the `pid` field and related constraints to the `uuid` table.
- However, this change will also cause the "Update UUID" function of the "Mojang Verification" (`mojang-verification`) plugin to malfunction. Specifically, this function may insert an invalid record with a `pid` of `null` into the `uuid` table, which may cause subsequent attempts to insert a correct UUID record with the same role name to fail and return an error.Considering that this feature may cause even greater data corruption even when used in conjunction with the original Yggdrasil API plugin, it is recommended to disable this feature directly.
- To ensure compatibility with the original Yggdrasil API plugin, the character name field (`name`) in the UUID table is still retained, and the `player.renamed` event is monitored, so that the character name recorded in the UUID table can be updated together when the character is renamed.
- ** Changing a player's name (where the new and old names differ only in case) will result in the loss of the UUID ** ([#152](https://github.com/bs-community/blessing-skin-plugins/issues/152)):
- When the UUID algorithm is v3, this is expected behavior and does not need to be fixed.
- When the UUID algorithm is v4, this plugin uses the PID instead of the character name as the field linking the UUID record to the character model. The PID is globally unique and cannot be changed, so this issue will not occur.
- ** Deleting a character does not delete the corresponding record in the uuid table ** ([#202](https://github.com/bs-community/blessing-skin-plugins/issues/202)):
- In the `uuid` table, this plugin defines the `pid` field as a foreign key, links it to the `pid` field in the `players` table, and adds a cascading delete rule to ensure that the UUID record in the `uuid` table is deleted together when the user deletes the character.
- Even if an unexpected situation occurs, causing the records in the `uuid` table not to be deleted when the user deletes the character, considering that this plugin uses the character PID as the associated field and that the PID is globally unique, these isolated records will not be incorrectly associated with other characters, thereby avoiding the data corruption issue caused by this bug .
- ** The accessToken obtained by refreshing cannot pass verification if the user's email address contains uppercase letters ** ([#212](https://github.com/bs-community/blessing-skin-plugins/issues/212)):
- This plugin uses Laravel Passport's Personal Access Token as the Access Token, which uses the user's UID as the identity identifier of the Access Token owner, so similar issues will not occur.
- However, this change also requires the site administrator to execute the `php artisan yggc:create-personal-access-client` command in the terminal to create a Personal Access Client and configure the value of `PERSONAL_ACCESS_CLIENT_ID` in .env to the Client ID of the Personal Access Client. Only then can the traditional Auth Server function normally.
- **The Access Token remains valid after the character is renamed ** ([#231](https://github.com/bs-community/blessing-skin-plugins/issues/231)):
- This plugin listens for the `player.renamed` event. After a character is renamed, the plugin records the time of the character's renaming in the cache.
- When verifying the Access Token, this plugin checks the issuance time of the Access Token. If it is earlier than the character rename time recorded in the cache, the Access Token is considered temporarily invalid, and an error is returned.
- To ensure that the UserInfo Endpoint and the token validation results in the server access request are consistent (i.e., to avoid situations where the UserInfo Endpoint validates the token as valid, but the server access request validates the token as invalid), this plugin also performs this check for the UserInfo Endpoint .This may result in an increased frequency of refreshing Access Tokens issued through Yggdrasil Connect (because the UserInfo Endpoint already contains the latest character information, and the launcher could directly request the UserInfo Endpoint to obtain the latest character information without needing to update the character information by refreshing the token. However, since the Access Token is considered expired, the UserInfo Endpoint will return an `invalid_token` error). Nevertheless, as long as the launcher correctly handles this situation according to the normal token expiration refresh process, it will not cause any issues that affect the user experience.
- **The capitalization of the character name returned when querying character attributes does not match the actual character name **([#232](https://github.com/bs-community/blessing-skin-plugins/issues/232))
- When returning character information, this plugin returns the character name recorded in the database, not the character name in the request.

## Copyright

(c) 2025–present LittleSkin. All rights reserved. Open source under the MIT license.

_Disclaimer: The principle of your site's product manager writing code himself is that as long as either the code or the person can function, it's fine. Naturally, some code is rough, unsightly, and inefficient.If you're unhappy with any part of the code, feel free to refactor it and submit a PR._
