---
title: Privacy policy
description: What TablePro collects, why it is used, who receives it, how long it stays, and your choices and rights.
updatedAt: "2027-01-01"
---

This policy covers TablePro for Mac, Windows, Linux, iPhone and iPad; tablepro.app; docs.tablepro.app; and our account, purchase, support and newsletter services. The [technical inventory](https://docs.tablepro.app/account/privacy) lists app fields, endpoints and controls. The apps' source is in the [public repository]({github}). The TablePro Account is also the account for OSMates, so this policy covers what OSMates sends to it and OSMates purchases. [OSMates' privacy policy](https://osmates.com/privacy) covers its app and website.

## In brief {#summary}

Ordinary database queries and results travel between your device and your database. Usage data contains no SQL, rows or credentials. Content you choose to sync with TablePro Sync or publish to Team Library is different: it is stored on our server, or your organization's if you use one. TablePro Sync content goes there end-to-end encrypted, and we cannot read it; we still see metadata, such as how many items of each kind you sync, their approximate sizes and when they change. Team Library content stays readable to us, except its passwords, which go there end-to-end encrypted. [Shared links](#shared-links) are stored on our server too: we can read them, and anyone with the link can open them, with the password if you set one. Content you send to support or share with AI and external tools reaches those recipients.

Usage data from the Mac, Windows and Linux apps is on by default, with an off switch. Windows versions up to 0.1.1 send none. The shipped iPhone and iPad app sends its usage report only after you opt in. Direct app analytics can link to your account and purchases. Turning it off does not stop account traffic or server analytics.

The website uses page analytics and loads Crisp chat on every page. Google Analytics cookies need your choice. Newsletters measure opens and clicks. Account deletion leaves some records, including data at PostHog and Crisp. Read [retention](#retention) and [your rights](#rights) before choosing. The [controller](#controller) handles privacy requests, including requests without an account.

One TablePro Account serves TablePro and OSMates. Both products' account data sits in one database, server analytics events name their product, and export and deletion cover both. See [one account for both products](#osmates).

<span id="contact"></span>

## Who is responsible {#controller}

{publisherName}, an individual developer in {publisherCountry}, is the controller for the personal data described here. Contact [{email}](mailto:{email}). We have no data protection officer. For teams, we manage account, invitation and service records as controller. We process published Team Library content on the team's instructions; the team decides what to publish and who has access. {publisherName} also makes OSMates and is the controller for its data in the TablePro Account. For reports from an OSMates team's Macs, the team is the controller and we are its processor, as [Mac reports to an OSMates team](#osmates-team-macs) describes.

<span id="lawful-basis"></span>

## What we collect and why {#data-use}

For the EEA and UK, the lawful basis is stated with each purpose: contract (Article 6(1)(b)), legitimate interest (6(1)(f)), consent (6(1)(a)) or legal obligation (6(1)(c)). We make no automated decisions with legal or similarly significant effects.

<span id="mac-account"></span>

### Accounts and devices {#account}

Free local use works without an account. Account services need your email address. We keep your name and language, sign-in methods, licenses, orders, devices, team roles and seats. Mac, Windows and Linux device registration sends a machine identifier, device name, platform and app/OS versions. A device name can contain your name. This is separate from usage data. The purpose and basis are providing your account and plan under contract.

Sign-in uses emailed links and codes, passkeys, or Apple, GitHub or Google. Passkey records include a public key, name, sync status and use dates. Identity providers supply an ID and verified email; Apple can also supply your name. An Apple token is encrypted and revoked when you unlink it or delete the account. We record account changes with the request's IP address and user agent. Our legitimate interest is securing accounts and investigating abuse.

The [account portal]({account}) lets you edit your profile and sign-in methods, manage devices, export account data as JSON, and delete your account. Deletion is unavailable while you own a team with other members. Export and deletion cover TablePro and OSMates: the export tags each license, device and seat with its product, and before deletion the portal names each product the account holds. Deletion cancels every active subscription of either product, without a refund. [Retention](#retention) explains what remains.

### One account for TablePro and OSMates {#osmates}

The TablePro Account is one account for TablePro and OSMates, on the same server. Both products' account data sits in one database. Your profile, sign-in methods and team memberships serve both; licenses, orders, devices and seats each belong to one product, and a seat in one product is not a seat in the other. Team Library, Pro for students and teachers and the newsletter are TablePro's alone.

Signing in to OSMates registers the Mac as described under [accounts](#account), with an identifier derived from its hardware UUID, never the UUID itself. The Mac then receives its OSMates licenses as a signed entitlement. A Mac without internet activates with an activation file made for its identifier, which carries your account ID and its licenses; we keep a record of each file. AWS KMS signs OSMates' entitlements and activation files, so it receives their contents.

Accounts from OSMates' earlier account service at account.osmates.com move into the TablePro Account by these rules. An account whose email address matches a TablePro Account's merges into it when both addresses are verified. An account with no match moves in as its own account. Where only an unverified address or a linked sign-in matches, we merge the account into that account by hand or leave it behind; an account left behind is deleted with the earlier database. We keep the earlier account ID linked to the account to find it for support, including from activation files issued before the move. Passkeys made for osmates.com do not move; add new ones in the portal. Moving and merging accounts rests on our legitimate interest in keeping one account per person, with its licenses and devices; you can object through [your rights](#rights).

### Mac reports to an OSMates team {#osmates-team-macs}

An OSMates team's owners and admins can turn on daily reports from the team's Macs. A Mac reports only when it runs the official OSMates app signed in to an account with a seat in that team, the organization's configuration profile names the team on that Mac, and an owner or admin approved that Mac on the team's Macs page in the portal. Until then the Mac only asks, and the team sees its device name and its member's name or email.

A report holds the app's version, channel and edition; the Mac's model, macOS version, memory, free space and whether its sign-in key is in its Secure Enclave; each managed setting in force, by name with a SHA-256 hash of its value; the day and result of the last daily audit export; a count of temporary machines; and, for up to 256 other machines, an opaque ID, the system and version, what it was made from, its network, folder sharing, clipboard and sandbox settings, and its processors, memory and disk size. It holds no machine names, device name, file paths, content from inside a machine or usage. [OSMates' list](https://osmates.com/privacy/macs) names every field.

For these reports, the team decides what is collected and why, so it is the controller and we are its processor. We store them on our OVH server, show them to the team's owners and admins on the team's instructions and use them for nothing else. They never reach PostHog or Crisp, are never emailed and are left out of the account export, as the team's records. The team's audit events record when a Mac asked, was approved or left, without any report. [How long data is kept](#retention) says when reports are deleted.

### Purchases {#purchases}

{merchant} (Polar Software, Inc.) is the merchant of record and reseller. It collects your name, email, billing address and payment details under its own terms. It handles payment, tax, receipts and disputes. We never receive full card details. {merchant} sells TablePro and OSMates. It keeps one customer record per account, and one per team, for both products, and its customer portal shows the orders of both.

We send the purchase, language, visit source and IP address for checkout, tax and currency. We receive buyer and billing details, amounts, order/subscription IDs, renewals, cancellations and refunds. Orders keep email, billing country, amounts and visit attribution. A guest purchase creates an unverified account for its email if none exists. Cancellation reasons and comments go to {merchant} and stay with the subscription. Processing fulfils the purchase contract; tax and accounting records meet legal obligations. Without the required details, checkout cannot complete. Manage billing in [{merchant}'s portal]({portal}); see [terms](/terms) and [refunds](/refund-policy). OSMates purchases need a signed-in account; [OSMates' terms](https://osmates.com/terms) and [refund policy](https://osmates.com/refund) apply to them.

### Pro for students and teachers {#education}

When you claim Pro for students and teachers, we ask your age group (under 13, 13 to 15, 16 to 17, or 18 or older) and, under 18, whether your parent or guardian agrees. We keep the group and that answer, never a birth date, and refuse anyone under 13. We check your account's email address against a public list of school domains, email a confirmation code to it, and record on the License the school domain that qualified. PostHog receives that domain, never your address.

If your address cannot be checked that way, you can send a school document from the age of 16. We keep your role (student or teacher), your full name, your school's name and website, your student number only as a keyed hash that cannot be read back, the document or a link to your staff page, the country Cloudflare reports for the request, and the time and wording version of your consent. We use them to decide whether you are eligible, at your request, before giving you the License; this is the basis of steps you ask for before a contract (Article 6(1)(b)), and you also give your consent in the form. We compare a document's fingerprint and a student number's hash with other accounts' applications to prevent abuse.

The file waits in a Cloudflare R2 bucket of its own, which is not backed up, until we decide, and is deleted when we do, or after 14 days if nobody reviewed it. It never enters our database, logs, emails or backups. Do not send a national ID card, a passport or a bank card; if one arrives, we reject it and delete it at once. [Retention](#retention) covers the decision record.

### Teams and shared content {#library}

An inviter supplies an email, role and seat choice. Owners and admins see member names and emails, invitations and team changes, including invited addresses, but no audit IP addresses or browsers. Members see the team, plan, seat counts and their own role. We use these records to provide the team service under contract.

On Mac and Windows, publishing to Team Library sends connection settings and saved queries to our server for members with access. Settings include host, port, database, username, SSH/SSL options, startup commands, Tunnel Command and AI settings. Queries include names, SQL text, keywords and folders. We can read these. A connection's password, SSH password and TOTP secret go end-to-end encrypted with the team's key, which reaches a member once an owner or admin confirms them; we store them as ciphertext. They go only while the team syncs passwords, and turning that off removes the team's stored passwords from our server. Key passphrases stay on your computer. Secrets typed into SQL or other free text are not removed and stay readable. The library shows who last changed an item. Members also see when another member's keys changed and who confirmed whom. Leaving a team does not by itself erase its shared content. See [deletion timing](#retention). Team Catalog instead writes files to a shared folder you choose.

### Shared links {#shared-links}

A shared link puts a query or a result on our server. Anyone with the link, and its password if you set one, can open it without an account. We store its title, note, database type, SQL and the end date you choose, and a result's rows and column names. The SQL is stored even when **Hide SQL** is on. Columns are removed or masked on your computer: the values of a removed column never reach us, and those of a masked one only as the mask leaves them. A link's content is not end-to-end encrypted, and we can read it. We store the password as a hash.

We count how often a link is opened and keep the time of the last view, with no record per visitor. Server logs still record the IP address, user agent and page of each request, as on our [websites](#website). The purpose and basis are providing the link you create, under contract.

**Report this link** sends us your reason, with details and a contact email if you give them. We keep them to review the link, with a keyed hash of your IP address instead of the address. The form loads Cloudflare Turnstile. Our legitimate interest is preventing abuse. See [deletion timing](#retention).

### TablePro Sync {#sync}

TablePro Sync is off until you choose it in the Mac or Windows app, and needs Pro, a Team seat or a seat on your organization's server. It sends what you sync to our server, or to your organization's server if you signed in to one. That organization runs its server and decides how long data stays there; this section covers ours.

It syncs connections, groups and tags, projects, SSH and credential profiles, saved queries and their folders, favorites, table folders, settings and query history. Connections you mark Local only stay on the device. Passwords sync unless you turn that off: connection, SSH and credential profile passwords, key passphrases and TOTP secrets.

Everything TablePro Sync syncs is end-to-end encrypted on your device, with keys that your approved devices hold and your recovery key restores: connections with their hosts, usernames and file paths, profiles, saved queries with their SQL, settings, favorites, passwords and other secrets, and query history. We store it as ciphertext under IDs that name nothing, and we cannot read it. Beta versions before 0.89.0-beta.6 sent these items, except passwords and history, in readable form; we deleted those copies from our server, and [backups](#retention) can still hold them. To run the service, we still see the following. Who and when: your account, team memberships and roles; your devices with their names, platforms and app versions; the time and IP address of every sync; device approval requests with their platform and timing, and pending key resets and their cancellations; a key fingerprint that ties each request to a device; and which account and device last changed each record. Keys: your public keys and when they change, such as when you remove a device, recover, replace your recovery key or reset; which devices each version of your keys keeps; and in a team, who confirmed whom and when, and who replaced each team key. The shape of your data: each item's kind, so how many items of each kind you have and when each changed; which items hold which kinds of secret, such as which connections have a password, and which item each secret belongs to; the key version and approximate size of each item, secret and history entry; and how many history entries you have, their sizes and when they were sent. History entry IDs are random and sent in batches, so they do not show when you ran a query. A signed-in session that is not yet approved can read the same key details. Server logs record the IP address and user agent of each request, and actions such as approving a device or resetting keys are recorded with them in your account's audit events.

The purpose and basis are providing the sync service you choose, under contract. Synced data stays until you delete it, reset your keys or delete your account, including after your plan ends; see [retention](#retention). The account export in the portal does not include synced data; your devices hold it.

### Usage and service analytics {#analytics}

Our legitimate interest is understanding use, fixing problems and measuring purchases. The Mac, Windows and Linux apps send the usage data described under [Your apps](#apps). Our server also sends PostHog events about sign-ins, purchases, devices and teams, with account IDs but no names or email addresses. These IDs link app use to service activity. Server events cover TablePro and OSMates: each event about one product names it, and an account that uses both is one person in PostHog. The app switch stops app usage events; it does not stop required account requests or these server events. Use [your rights](#rights) to object or request erasure.

### Newsletter and email {#newsletter}

Amazon SES sends sign-in codes, invitations, account notices and newsletters. Sign-in, account and license mail covers TablePro and OSMates; newsletters are TablePro's alone. Service emails fulfil your requested service. New newsletter subscriptions need confirmation and rely on consent. We keep the address, language, signup and confirmation dates, IP addresses, user agents, signup page and consent wording version.

Every newsletter measures every recipient's opens and clicks through an image and `links.news.tablepro.app`. Amazon SES receives the time, link clicked, IP address and user agent, then sends them to our server for counts. Blocking images stops open measurement, not click measurement. Unsubscribe and email links are not tracked. There is no separate switch for measurement. Unsubscribe in the newsletter or through your mail app's one-click control to stop newsletters; no confirmation email follows. Subscribing again needs confirmation. Permanent bounces and spam reports stop further mail. Request address deletion through [contact](#controller).

The previous server's list carried over every address that had not unsubscribed, confirmed or not, including buyers, license holders and beta signups. Unsubscribed addresses stayed unsubscribed; bounced and complained addresses entered the suppression list. [Retention](#retention) covers these records.

### Support {#support}

Messages, attachments and diagnostics you send reach us and the support service you use. They can contain database content or secrets you include. Crisp receives IP addresses, browser details and pages viewed when chat loads on the website and portal. It keeps the IP if you start a conversation. We supply the page language and, in the signed-in portal, your account email and ID. In the portal, chat also carries the product the page is about, TablePro or OSMates. Loading chat on every page serves our legitimate interest in providing support. Conversations you start rely on consent.

## Your apps {#apps}

| App and version | Usage data | Control |
| --- | --- | --- |
| Mac 0.86.0, starting with 0.86.0-beta.1 | Direct to PostHog; on by default | Settings > General > Privacy |
| Windows up to 0.1.1 | None sent by the app | Not needed |
| Windows after 0.1.1 | Direct to PostHog; on by default | Settings > General > Privacy |
| Linux from 0.1.0-beta.1 | Direct to PostHog; on by default | Preferences > General > Privacy |
| Shipped iPhone and iPad app | Report through our server; off until you opt in | Settings > Privacy |

<span id="mac-local"></span>

### Data on your device {#local-data}

Local logs and open tabs stay on the device. Connection lists and query history stay there too unless you turn on [TablePro Sync](#sync), which sends them end-to-end encrypted, or choose a sharing feature. Database traffic goes to your chosen servers. Passwords use the platform's credential store; TablePro Sync and Team Library also send them, end-to-end encrypted. On Mac, SSH keys are referenced where they are on disk. Usage analytics never includes hostnames, usernames, SQL, rows or credentials. TablePro Sync, Team Library, [shared links](#shared-links), [integrations](#integrations) and support have the exceptions described here.

### Mac {#mac-app}

The following direct analytics and account behavior starts with 0.86.0, including 0.86.0-beta.1. Signing in registers the Mac and fetches your plan. Its account token stays in that Mac's Keychain and never syncs through iCloud Keychain. An existing license key is exchanged for a sign-in and then deleted locally.

#### Mac usage data {#mac-usage-report}

It is on by default, and the app does not ask before sending the first event. Turn off **Share usage data** in **Settings > General > Privacy**. Starting with it off does not start PostHog's library. No automatic crash reports are sent; PostHog's crash reporter is disabled.

Events cover daily use with open connection types/count, your first connection attempt, successful connection and first query by database type, paid-feature gates and their reasons, upgrade clicks, sign-in method/sign-out, and license-ask displays and answers. PostHog adds device, screen, network, session, app and system context. It receives your IP address and derives rough location. Before sign-in, events use a random installation ID without a person profile. After sign-in they use your account ID, with a profile holding app/OS versions, architecture, language and derived location. Sign-out starts a new random ID. See the [field and endpoint inventory](https://docs.tablepro.app/account/usage-data).

#### Updates and plugins {#mac-updates}

The app fetches its update feed and plugin catalog from GitHub through updates.tablepro.app. Downloads and plugin download counts also reach GitHub. Requests carry an IP address and user agent. Turn off **Automatically check for updates** in **Settings > General > Software Update** to stop automatic update checks. The plugin catalog has no off switch. [Technical details](https://docs.tablepro.app/account/usage-data#older-versions) include the old feed used by earlier builds.

#### Older Mac versions {#mac-license}

Before 0.86.0, usage data uses a report to our server under the same default-on switch. It contains a hashed machine ID, system/app details, open connection types/count, license status and first connection attempt/success dates. Update settings are sent but discarded by the server. The current server relays it to PostHog with Cloudflare's country, without an IP address or license key, and without a person profile. The machine ID can link it to account devices. No dedicated heartbeat history is kept now, but processing jobs, logs, backups and the old archive can retain data. See [retention](#retention).

Older builds contact the license service only after you enter a key. Checks send that key, machine ID, Mac name and app/OS versions. Device records belong to the account; activation and deactivation are audited with IP and user agent. [The technical inventory](https://docs.tablepro.app/account/usage-data#older-versions) keeps fields and timing.

### Windows {#windows-app}

Signing in registers the computer as described under [accounts](#account), with an identifier derived from its Windows machine ID, never the ID itself. Passwords and your sign-in stay in Windows Credential Manager. After a crash, the app saves a report on your computer and offers to show it. It never sends the report.

When you use AI, the app fetches a list of AI models from updates.tablepro.app. Version 0.1.0 also asks that address for an update file when it starts and once a day. These requests carry your IP address.

The app and its updates come from the Microsoft Store, under [Microsoft's privacy statement](https://privacy.microsoft.com/privacystatement). Microsoft gives us, as the publisher, reports on installs, with country, age group and gender where it has them, and the campaign code of the link that led to our Store page; on use, such as active devices, sessions and uninstalls; and on crashes, with the device model and Windows build, and sometimes a stack trace or diagnostic file. Your device's privacy settings can limit crash data. Reading these reports serves our legitimate interest in understanding use and fixing problems. Microsoft decides how long it keeps them.

#### Windows usage data {#windows-usage-data}

It is on by default in versions after 0.1.1; versions up to 0.1.1 send none. The first launch of a version that sends it shows a bar that says so, until you close it. Turn off **Share usage data** in **Settings > General > Privacy**. Your organization can also turn it off.

Events go directly to PostHog EU. They cover daily use with open connection types/count, your first connection attempt, successful connection and first query by database type, paid-feature gates and their reasons, upgrade clicks, sign-in method/sign-out, and license-ask displays and answers. They carry an installation or account ID and the app and Windows versions. PostHog receives your IP address and derives rough location. Before sign-in, events use a random installation ID without a person profile. After sign-in they use your account ID, with a profile holding app/Windows versions, architecture, display language and derived location; the profile links use to purchases. Sign-out starts a new random ID. An account on a company server is never sent. No hostname, SQL, row or credential enters these events. See the [field and endpoint inventory](https://docs.tablepro.app/account/usage-data).

Turning it off stops new usage sends. A request already in flight can finish. It does not erase earlier events or stop account requests and server analytics. See [retention](#retention) and [rights](#rights).

### iPhone and iPad {#ios-app}

The shipped app sends no usage report until you enable **Share Usage Data** at first launch or in **Settings > Privacy**. Consent is the basis. A daily report goes through our server, which relays it without its IP to PostHog, with Cloudflare's country and no person profile. It contains a hashed Apple device identifier, platform, app/iOS versions, architecture, language, open connection types/count and first attempt, successful connection and first query dates. It always reports no license; it has no update settings. It checks neither accounts nor licenses, updates or plugins.

Database and SSH connections, optional iCloud sync and Microsoft Entra sign-in for SQL Server send data to those services. Passwords and pasted SSH keys stay in Keychain; certificates and query history stay on the device. Connections enter its local Spotlight index. A running query's Live Activity can show SQL on the Lock Screen unless Hide Query is enabled. Separately, Apple's Share With App Developers setting can send us crash reports and usage statistics through App Store Connect. The app itself has no crash reporter or third-party analytics library. See [iOS details](https://docs.tablepro.app/ios/security).

### Linux {#linux-app}

From 0.1.0-beta.1, signing in registers the device as described under [accounts](#account). Secrets use the desktop keyring. Package-manager updates follow your chosen distributor's settings. The app sends no automatic crash reports.

#### Linux usage data {#linux-usage-data}

Usage data is on by default from 0.1.0-beta.1. Turn off Share usage data in Preferences > General > Privacy. Events go directly to PostHog EU: daily use with open connection types/count, first connection attempt/success and first query by type, sign-in/out, upgrade clicks, and license-ask displays/Buy responses. They carry installation or account IDs, app/system versions, architecture, interface language and SDK metadata. PostHog receives the IP address and derives rough location. Before sign-in there is a random installation ID and no person profile; after sign-in, the account profile links use to purchases. Sign-out resets the ID. No hostname, SQL, rows or credentials enter these events. Device registration separately includes the hostname.

Turning it off stops new usage sends. A request already in flight can finish. It does not erase earlier events or stop account requests and server analytics. See [retention](#retention), [rights](#rights) and the [technical inventory](https://docs.tablepro.app/account/usage-data).

<span id="mac-third-parties"></span>

## Services you choose {#integrations}

Your database, SSH and proxy providers receive the traffic you request, directly from the app. Connection sign-in services receive authentication requests when configured. Apple Maps supplies map tiles; DuckDB supplies extensions used by queries. Downloaded connection and AI helpers contact their providers. These services operate under their own terms.

### iCloud and Handoff {#icloud}

Optional iCloud Sync stores connections, groups, tags, settings, saved queries and SSH profiles in your private CloudKit database. On Mac, it also syncs table/database favorites and folders, and credential profile names, usernames and password modes, never the profile password. Apple hosts it; we cannot read it. Password sync is a separate, default-off choice using end-to-end encrypted iCloud Keychain. On Mac it also applies to other secrets written through that store, such as AI keys and older license keys. Account tokens never sync. Mac sync needs Pro or Team; iOS sync is free. Handoff passes a connection ID and table name, or the connection name/host when no table is open, between your Apple devices. It sends no credentials. See [sync controls](https://docs.tablepro.app/account/sync).

### AI and external tools {#ai-tools}

AI requests go directly to your chosen provider or local model. Prompts, schema, current SQL and conversation content can be sent. Attaching grid result rows is off by default. Results returned by an authorized AI query tool also enter the conversation and reach the provider, independently of that attachment switch. GitHub Copilot downloads a helper from npm and its Send telemetry to GitHub choice starts on.

MCP is off by default and cannot start while disabled, even through a bridge or pairing request. When enabled, authenticated clients can request data under the permissions you grant. A connected AI client can send results to its own service. External MCP servers receive approved tool arguments. See [AI and MCP controls](https://docs.tablepro.app/account/privacy#ai).

## Websites and browser storage {#website}

Our server and Cloudflare receive IP addresses, user agents and requested pages. Cloudflare Web Analytics counts page views, referrers, load times, browser/OS/device categories and countries without browser storage or fingerprinting. Our legitimate interest is understanding site use and maintaining it.

Google Analytics loads in Consent Mode. Before Allow, it sends a cookieless page signal without a stored device ID. Consent enables cookies and visit, download and checkout measurement. Advertising storage, personalization and ad user data are always denied. Google states GA4 does not store IP addresses.

Crisp loads on every website and portal page, as described under [support](#support). Pointing at or tabbing to Buy loads {merchant}'s script from jsDelivr, which receives IP and browser details; clicking opens checkout. Starting the newsletter form loads Cloudflare Turnstile for abuse prevention, our legitimate interest. Country lookups and the device time zone help suggest language and regional discounts under legitimate interest; lookup requests omit cookies and their answers are not stored on the page.

The first visit creates `tablepro:attribution` for 90 days: link tags/referrer, landing page and date. At checkout, our server passes the source of the visit to {merchant} as metadata of the checkout, keeps it with the order and sends it to PostHog with checkout/payment events. The landing page and date are not kept. The basis is legitimate interest in measuring purchase sources. Public newsletter, checkout and discount requests omit credentials and set no portal cookie. The portal runs no analytics script, but its server sends service events.

### Documentation site {#docs}

Mintlify hosts docs.tablepro.app and receives IP and browser details with each page request. The GitHub star count sends the same to GitHub. PostHog in the EU counts docs visits. It sets no cookies there and stores no ID in your browser. It uses your IP address and browser details to tell visits apart within a day. Our legitimate interest is knowing which pages people use.

### Cookies and storage {#cookies}

Cloudflare Web Analytics stores nothing in the browser. Public-site pages set no first-party cookies. The following storage has its own lifetime, separate from provider retention. Storage marked necessary keeps sign-in or your choice working; consent and legitimate-interest purposes are as described here.

| Name/service | Purpose and trigger | Lifetime and control |
| --- | --- | --- |
| `_ga`, `_ga_<ID>` | Google Analytics, only after analytics consent | Up to 2 years; declining deletes them |
| `tablepro:analytics-consent` | Necessary record of your choice; separate on website and docs | Until cleared |
| `tablepro:attribution` | First-visit source sent with checkout; legitimate interest | 90 days |
| `theme`, `tablepro:language`, `tablepro:campaign-closed`, `tablepro:linux-install` | Appearance, chosen/dismissed languages, closed sale notice and chosen Linux install method; legitimate interest | Until cleared; portal theme is separate |
| `mintlify_anonymous_id` | Docs visitor ID, only after consent there | Until cleared or consent declined |
| `crisp-client/` cookies | Chat continuity on every page after chat loads; legitimate interest | 6 months, renewed on return |
| `__Host-tp_session` | Necessary portal sign-in | 30 days signed in; at most 10 minutes during sign-in; sign-out deletes it |
| `locale`, `context`, `sign-in-return-to` | Portal language, Personal/team view, return page; legitimate interest | First two until cleared; return page 15 minutes |

Change analytics consent with Cookie settings in the footer or here:

<cookie-settings></cookie-settings>

## Who receives data {#sharing}

| Recipient | Data and purpose |
| --- | --- |
| [OVH]({ovhPrivacy}) | Hosts our server, service records, TablePro Sync data and OSMates teams' Mac reports |
| [Cloudflare]({cloudflarePrivacy}) | DNS/proxy traffic, R2 storage and backups, school documents awaiting review, Turnstile, Web Analytics |
| [Amazon Web Services]({awsPrivacy}) | Amazon SES emails, delivery and newsletter engagement; CloudFront tracking links, SNS/SQS delivery events; KMS signing of OSMates entitlements and activation files |
| [PostHog EU]({posthogPrivacy}) | App, server and docs analytics; account IDs, no names/emails; direct requests include IP addresses; server events name TablePro or OSMates |
| [{merchant}]({merchantPrivacy}) | Independent merchant of record; checkout, billing and purchase records; sells TablePro and OSMates |
| [Crisp]({crispPrivacy}) | Chat, browser/page data and signed-in account identity; the product in portal chats |
| [Google]({googlePrivacy}) | Website analytics; account sign-in when selected |
| [Mintlify]({mintlifyPrivacy}) | Docs hosting |
| [GitHub]({githubPrivacy}) | Downloads, updates, plugins, docs star count, public issues and optional account sign-in |
| [Apple]({applePrivacy}) | Optional account sign-in; Apple services and diagnostics described under apps/integrations |
| [Microsoft](https://privacy.microsoft.com/privacystatement) | Microsoft Store installs, updates, usage reports and diagnostics described under apps |
| [jsDelivr]({jsdelivrPrivacy}) | Checkout script requests with IP and browser details |

Members of a team receive shared content and the account details their role permits. Chosen integrations receive the data you direct to them. We do not sell personal data or share it for advertising. Other disclosure occurs only where law requires it. Providers' own privacy policies also apply to their services.

## Where data is processed {#transfers}

Our OVH server and Amazon SES are in Singapore (`ap-southeast-1` for SES). So are the AWS KMS keys that sign OSMates' entitlements. PostHog is in the EU. Crisp is based in France. {publisherName} operates from Vietnam. US providers, including {merchant}, Google, GitHub, Cloudflare, Amazon Web Services and Mintlify, process data in the US. Provider storage and backups can involve countries outside yours. Required EEA/UK safeguards rely on each provider's Standard Contractual Clauses or other approved mechanisms; Google also uses the EU-US Data Privacy Framework. Ask through [contact](#controller) for information about the applicable safeguards.

## How long data is kept {#retention}

We have not set a time limit where the table says so. Deleting an account does not delete data at PostHog or Crisp. Email [contact](#controller) to have that data deleted at those providers on request.

| Records | Retention and deletion |
| --- | --- |
| PostHog analytics | No time limit set. Turning usage data off leaves earlier events. Request deletion. |
| Processing jobs and server logs | Jobs can hold relayed reports while sending/retrying. Logs support security and troubleshooting. No overall time limit set; no promise of zero server copies. |
| Devices | Including removed devices, until account deletion |
| Account and audit records | Account, sign-in methods, devices, activation file records, licenses and memberships are removed on deletion. This covers both products and an imported OSMates account's earlier ID. Audit events remain without a time limit; email fields and the actor's IP/user agent are removed, but addresses embedded in free text can remain. |
| Orders and provider notifications | Orders stay for tax/accounting, without a set time limit. Deletion removes account/email links. {merchant}, Amazon SES and Apple event records remain; personal purchase details and email recipient/engagement details are scrubbed for the deleted account. |
| TablePro Sync | Synced records and query history stay until you delete them, reset your keys or delete your account, including after your plan ends. A deleted item leaves a marker without its content, so your other devices delete it too. A key reset that starts empty deletes your synced records and history. Deleting your account deletes them, with your keys and devices, at once; your changes to a team's library stay with the team without your name. Backups keep earlier copies. |
| Team Library | A deleted item keeps its last version for sync. Ordinary team deletion removes its library after 30 days, during which it is restorable. Deleting its sole owner's account removes the team and library at once. A license ending does not delete the library. |
| Shared links | A link stays until its end date or until it is revoked. Revoking a result deletes its rows at once, unless a report about the link is open. The rest, SQL included, is deleted after 7 days. An expired link is deleted with its rows 7 days after it expires. A link we remove is deleted after 180 days. Reports are deleted with their link. Deleting the creator's account deletes the link at once. A deleted team's links stop working at once and are deleted with the team. Backups keep earlier copies. |
| OSMates Mac reports | One report per Mac, replaced by each new one, with the hour it arrived. Deleted when an owner or admin of the team removes the Mac or turns reports off, when its member signs out or loses the seat, when the team's plan no longer includes reports or the profile names another team, and when the account or team is deleted. A record of each deletion (device and team IDs, reason and time) stays without a time limit, so a restore deletes the report again. Backups keep earlier copies. |
| Authentication | Sign-in links/codes expire after 15 minutes and are deleted 7 days later. Portal sessions last 30 days. App tokens expire 90 days after last use and are deleted 30 days later. Email jobs retain plain-text codes/links until cleanup: a day after sending, or 7 days after giving up. |
| Newsletter | Unconfirmed new addresses are deleted after 30 days. Confirmed and migrated addresses stay until deletion on request or deletion of the account using that address. Unsubscribe keeps the address marked unsubscribed. |
| Suppression list | Bounced/complained addresses and first/last occurrence dates stay after account or subscription deletion to prevent further mail. No time limit set. |
| Google Analytics | User/event data: 2 months; aggregate standard reports are separate |
| Cloudflare Web Analytics | Last six months of page-view totals available to us |
| Support | Crisp conversations and mailbox messages stay until deleted, including on request. No time limit set. |
| Pro for students and teachers | A school document is deleted when we decide it, or 14 days after it was sent if nobody reviewed it, and never enters backups. The decision record (name, school, role, age group, student number hash, document fingerprint, request country, consent and decision) stays until 12 months after the License it gave ends, or 12 months after a rejection, and is deleted with the account. The age group stays until the account is deleted. |
| Backups and migration archive | No time limit set. Account deletion does not remove these copies. The previous server's whole-database archive includes names/emails, licenses, orders, teams, device names, subscribers, beta signups, email records, usage reports and license logs with IP addresses. OSMates' earlier account database is deleted 14 days after its accounts move; a final copy stays with the backups. |

## Your choices and rights {#rights}

Use app privacy switches, website Cookie settings and newsletter unsubscribe to change optional processing. Consent withdrawal applies going forward and does not invalidate earlier processing. App switches do not erase prior data or stop server analytics. In [portal Settings]({account}), export account data or delete the account; these controls do not cover every record in the retention table. The export leaves out TablePro Sync data, which your devices hold.

Depending on where you live, request access, correction, erasure, restriction, portability or object to legitimate-interest processing. Requests are accepted without an account: email [contact](#controller). We may ask for details needed to locate records, such as an installation ID. Never send a license key in plain text by email. We answer within one month. You may complain to your data protection authority. Legal retention duties can limit erasure.

### Regional rights {#regional-rights}

**California residents.** The California Consumer Privacy Act gives you the right to know what personal information we collect, to ask us to delete it, to opt out of its sale, and not to be treated differently for using these rights. We do not sell personal information.

## Children {#children}

TablePro accounts are for people aged 13 or older. Under 18, or under the age of majority where you live, a parent or guardian must agree, as the [terms](/terms#account) say. Pro for students and teachers asks your age group first, keeps only that group, refuses anyone under 13, and takes a school document only from 16. If you believe a child under 13 has given us personal data, contact us and we will delete it.

## Security {#security}

Traffic to our services uses HTTPS. TablePro Sync encrypts everything it syncs, and Team Library encrypts passwords, on your device before they leave it. Accounts have no passwords. Sign-in credentials and team API tokens are stored as hashes, with the temporary email-job exception in [retention](#retention). Access to our systems is limited to {publisherName} and the providers under [Who receives data](#sharing). No system is perfectly secure. Report vulnerabilities through the [security page](/security#report).

## Changes {#changes}

The page shows its last-updated date. Earlier versions remain in the [public web repository history]({webGithub}/commits/main/resources/data/legal/en/privacy.md). We update this notice before using data for a new purpose, tell you directly where law requires, and seek fresh consent where required.
