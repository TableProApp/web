---
title: Datenschutzerklärung
description: Welche Daten TablePro erhebt, wofür, wer sie erhält, wie lange sie bleiben und welche Rechte du hast.
updatedAt: "2027-01-01"
---

Diese Erklärung gilt für TablePro auf Mac, Windows, Linux, iPhone und iPad; tablepro.app; docs.tablepro.app; sowie Konto, Käufe, Support und Newsletter. Das [technische Verzeichnis](https://docs.tablepro.app/account/privacy) nennt Felder, Ziele und Einstellungen. Der Code steht im [öffentlichen Repository]({github}). Das TablePro-Konto ist auch das Konto für OSMates; daher umfasst diese Erklärung, was OSMates an das Konto sendet, und Käufe von OSMates. Für App und Website von OSMates gilt die [Datenschutzerklärung von OSMates](https://osmates.com/privacy).

## Kurz erklärt {#summary}

Normale Abfragen und Ergebnisse gehen zwischen deinem Gerät und deiner Datenbank hin und her. Nutzungsdaten enthalten weder SQL noch Zeilen oder Zugangsdaten. Anders ist es bei Inhalten, die du mit TablePro Sync synchronisierst oder in Team Library veröffentlichst: Sie werden auf unserem Server gespeichert oder, falls du einen nutzt, auf dem deiner Organisation. Inhalte von TablePro Sync gehen Ende-zu-Ende-verschlüsselt dorthin, und wir können sie nicht lesen; wir sehen weiterhin Metadaten, etwa wie viele Einträge jeder Art du synchronisierst, ihre ungefähre Größe und wann sie sich ändern. Inhalte in Team Library bleiben für uns lesbar, außer ihren Passwörtern, die Ende-zu-Ende-verschlüsselt dorthin gehen. [Geteilte Links](#shared-links) liegen ebenfalls auf unserem Server: Wir können sie lesen, und wer den Link hat, kann ihn öffnen, mit dem Passwort, falls du eines festlegst. Was du dem Support sendest oder mit KI und externen Werkzeugen teilst, erreicht diese Empfänger.

Nutzungsdaten sind auf Mac, Windows und Linux standardmäßig eingeschaltet und abschaltbar. Windows-Versionen bis 0.1.1 senden keine. Die veröffentlichte iPhone/iPad-App sendet erst nach Zustimmung. Direkte Analysen können mit Konto und Käufen verknüpft werden. Abschalten stoppt weder Kontoanfragen noch Serveranalysen.

Die Website misst Besuche und lädt Crisp auf jeder Seite. Google-Analytics-Cookies erfordern deine Wahl. Newsletter messen Öffnungen und Klicks. Beim Löschen des Kontos bleiben Daten zurück, auch bei PostHog und Crisp. Lies [Aufbewahrung](#retention) und [Rechte](#rights). Der [Verantwortliche](#controller) bearbeitet Anfragen auch ohne Konto.

Ein TablePro-Konto dient TablePro und OSMates. Die Kontodaten beider Produkte liegen in einer Datenbank, Serverereignisse nennen ihr Produkt, und Export und Löschung umfassen beide. Siehe [ein Konto für beide Produkte](#osmates).

<span id="contact"></span>

## Verantwortlicher {#controller}

{publisherName}, selbstständiger Entwickler in {publisherCountry}, ist für die beschriebenen personenbezogenen Daten verantwortlich. Kontakt: [{email}](mailto:{email}). Wir haben keinen Datenschutzbeauftragten. Für Teams verwalten wir Konto-, Einladungs- und Dienstdaten als Verantwortlicher. Veröffentlichte Team Library-Inhalte verarbeiten wir nach Weisung des Teams. Es bestimmt Inhalt und Zugriff. {publisherName} entwickelt auch OSMates und ist für die Daten von OSMates im TablePro-Konto verantwortlich. Für Berichte der Macs eines OSMates-Teams ist das Team Verantwortlicher und wir sind sein Auftragsverarbeiter, wie [Berichte von Macs an ein OSMates-Team](#osmates-team-macs) beschreibt.

<span id="lawful-basis"></span>

## Daten und Zwecke {#data-use}

Für EWR und Vereinigtes Königreich nennen wir je Zweck die Rechtsgrundlage: Vertrag (Artikel 6(1)(b)), berechtigtes Interesse (6(1)(f)), Einwilligung (6(1)(a)) oder gesetzliche Pflicht (6(1)(c)). Es gibt keine automatisierten Entscheidungen mit rechtlichen oder ähnlich erheblichen Folgen.

<span id="mac-account"></span>

### Konten und Geräte {#account}

Kostenlose lokale Nutzung braucht kein Konto. Kontodienste benötigen deine E-Mail-Adresse. Wir speichern Name, Sprache, Anmeldearten, Lizenzen, Bestellungen, Geräte, Teamrollen und Arbeitsplätze. Mac/Windows/Linux-Geräteregistrierung sendet Maschinenkennung, Gerätename, Plattform und App-/Systemversionen. Der Gerätename kann deinen Namen enthalten. Das ist von Nutzungsdaten getrennt. Zweck und Grundlage sind Konto und Tarif nach Vertrag.

Die Anmeldung nutzt E-Mail-Links und Codes, Passkeys, Apple, GitHub oder Google. Passkey-Daten umfassen öffentlichen Schlüssel, Name, Synchronisierungsstatus und Nutzungsdaten. Identitätsanbieter liefern ID und bestätigte E-Mail, Apple gegebenenfalls den Namen. Apples Token wird verschlüsselt und beim Trennen oder Kontolöschen widerrufen. Kontoänderungen werden mit IP und User-Agent protokolliert. Unser berechtigtes Interesse ist Kontoschutz und Aufklärung von Missbrauch.

Im [Kontoportal]({account}) bearbeitest du Profil und Anmeldung, verwaltest Geräte, exportierst JSON und löschst das Konto. Löschen geht nicht, solange dir ein Team mit weiteren Mitgliedern gehört. Export und Löschung umfassen TablePro und OSMates: Der Export ordnet jede Lizenz, jedes Gerät und jeden Arbeitsplatz seinem Produkt zu, und vor dem Löschen nennt das Portal jedes Produkt des Kontos. Löschen kündigt jedes aktive Abo beider Produkte ohne Erstattung. [Aufbewahrung](#retention) erklärt die verbleibenden Daten.

### Ein Konto für TablePro und OSMates {#osmates}

Das TablePro-Konto ist ein Konto für TablePro und OSMates, auf demselben Server. Die Kontodaten beider Produkte liegen in einer Datenbank. Profil, Anmeldearten und Teammitgliedschaften gelten für beide; Lizenzen, Bestellungen, Geräte und Arbeitsplätze gehören je zu einem Produkt, und ein Arbeitsplatz in einem Produkt ist keiner im anderen. Team Library, Pro für Schüler, Studierende und Lehrkräfte sowie der Newsletter gehören nur zu TablePro.

Die Anmeldung in OSMates registriert den Mac wie unter [Konten](#account) beschrieben, mit einer aus seiner Hardware-UUID abgeleiteten Kennung, nie der UUID selbst. Danach erhält der Mac seine OSMates-Lizenzen als signierte Berechtigung. Ein Mac ohne Internet wird mit einer Aktivierungsdatei für seine Kennung aktiviert, die deine Konto-ID und seine Lizenzen enthält; wir speichern zu jeder Datei einen Eintrag. AWS KMS signiert die Berechtigungen und Aktivierungsdateien von OSMates und erhält dabei ihren Inhalt.

Konten aus dem früheren Kontodienst von OSMates unter account.osmates.com ziehen nach diesen Regeln in das TablePro-Konto um. Ein Konto, dessen E-Mail-Adresse der eines TablePro-Kontos entspricht, wird mit diesem zusammengeführt, wenn beide Adressen bestätigt sind. Ein Konto ohne Treffer zieht als eigenes Konto um. Stimmt nur eine unbestätigte Adresse oder eine verknüpfte Anmeldung überein, führen wir das Konto von Hand mit diesem Konto zusammen oder lassen es zurück; ein zurückgelassenes Konto wird mit der früheren Datenbank gelöscht. Die frühere Konto-ID bleibt mit dem Konto verknüpft, damit der Support es findet, auch über Aktivierungsdateien von vor dem Umzug. Passkeys für osmates.com ziehen nicht mit um; lege im Portal neue an. Umzug und Zusammenführung stützen sich auf unser berechtigtes Interesse, für jede Person ein Konto mit ihren Lizenzen und Geräten zu führen; widersprechen kannst du über [deine Rechte](#rights).

### Berichte von Macs an ein OSMates-Team {#osmates-team-macs}

Eigentümer und Admins eines OSMates-Teams können tägliche Berichte der Macs des Teams einschalten. Ein Mac berichtet nur, wenn er die offizielle OSMates-App ausführt und mit einem Konto mit Arbeitsplatz im Team angemeldet ist, das Konfigurationsprofil der Organisation das Team auf diesem Mac nennt und ein Eigentümer oder Admin diesen Mac auf der Macs-Seite des Teams im Portal freigegeben hat. Bis dahin fragt der Mac nur an, und das Team sieht seinen Gerätenamen und Namen oder E-Mail seines Mitglieds.

Ein Bericht enthält Version, Kanal und Edition der App; Modell, macOS-Version, Arbeitsspeicher und freien Speicher des Macs und ob sein Anmeldeschlüssel in der Secure Enclave liegt; jede erzwungene verwaltete Einstellung mit Namen und SHA-256-Hash ihres Werts; Tag und Ergebnis des letzten täglichen Audit-Exports; die Zahl temporärer Maschinen; und für bis zu 256 weitere Maschinen eine undurchsichtige ID, System und Version, ihre Herkunft, Einstellungen für Netzwerk, Ordnerfreigabe, Zwischenablage und Sandbox sowie Prozessoren, Arbeitsspeicher und Festplattengröße. Er enthält keine Maschinennamen, keinen Gerätenamen, keine Dateipfade, keine Inhalte aus einer Maschine und keine Nutzung. [Die Liste von OSMates](https://osmates.com/privacy/macs) nennt jedes Feld.

Bei diesen Berichten bestimmt das Team, was erhoben wird und wozu; es ist daher Verantwortlicher und wir sind sein Auftragsverarbeiter. Wir speichern sie auf unserem OVH-Server, zeigen sie den Eigentümern und Admins des Teams nach dessen Weisung und nutzen sie für nichts anderes. Sie gelangen nie zu PostHog oder Crisp, werden nie per E-Mail versandt und fehlen im Kontoexport, da sie Aufzeichnungen des Teams sind. Die Audit-Ereignisse des Teams halten fest, wann ein Mac anfragte, freigegeben wurde oder ausschied, ohne einen Bericht. [Aufbewahrung](#retention) sagt, wann Berichte gelöscht werden.

### Käufe {#purchases}

{merchant} (Polar Software, Inc.) ist Merchant of Record und Wiederverkäufer. Er erhebt Name, E-Mail, Rechnungsadresse und Zahlungsdaten nach eigenen Bedingungen. Er bearbeitet Zahlungen, Steuern, Belege und Streitfälle. Vollständige Kartendaten erreichen uns nie. {merchant} verkauft TablePro und OSMates. Er führt für beide Produkte einen Kundendatensatz pro Konto und einen pro Team, und sein Kundenportal zeigt die Bestellungen beider.

Wir senden Kauf, Sprache, Besuchsquelle und IP für Zahlung, Steuer und Währung. Wir erhalten Käufer-/Rechnungsdaten, Beträge, Bestell-/Abo-IDs, Verlängerungen, Kündigungen und Erstattungen. Bestellungen behalten E-Mail, Land, Beträge und Herkunft. Gastkäufe erzeugen bei Bedarf ein unbestätigtes Konto für die Adresse. Kündigungsgründe und Kommentare gehen an {merchant} und bleiben beim Abo. Die Verarbeitung erfüllt den Kaufvertrag; Steuer-/Buchhaltungsdaten dienen gesetzlichen Pflichten. Ohne erforderliche Angaben kann der Kauf nicht abgeschlossen werden. Rechnungen verwaltest du im [{merchant}-Portal]({portal}); siehe [Bedingungen](/de/terms) und [Erstattungen](/de/refund-policy). Käufe von OSMates erfordern ein angemeldetes Konto; für sie gelten die [Bedingungen](https://osmates.com/terms) und die [Erstattungsrichtlinie](https://osmates.com/refund) von OSMates.

### Pro für Schüler, Studierende und Lehrkräfte {#education}

Wenn du Pro für Schüler, Studierende und Lehrkräfte beantragst, fragen wir nach deiner Altersgruppe (unter 13, 13 bis 15, 16 bis 17 oder ab 18) und, unter 18, ob ein Elternteil oder dein Vormund zustimmt. Wir speichern die Gruppe und diese Antwort, nie ein Geburtsdatum, und lehnen alle unter 13 ab. Wir gleichen die E-Mail-Adresse deines Kontos mit einer öffentlichen Liste von Domains von Bildungseinrichtungen ab, senden an sie einen Bestätigungscode und vermerken an der Lizenz die Domain der Bildungseinrichtung, über die du berechtigt warst. PostHog erhält diese Domain, nie deine Adresse.

Kann deine Adresse so nicht geprüft werden, kannst du ab 16 ein Dokument deiner Bildungseinrichtung senden. Wir speichern deine Rolle (Schüler/Studierende oder Lehrkraft), deinen vollständigen Namen, Name und Website deiner Bildungseinrichtung, deine Schüler- oder Matrikelnummer nur als Hash mit geheimem Schlüssel, der sich nicht zurückrechnen lässt, das Dokument oder einen Link zu deiner Profilseite bei der Einrichtung, das Land, das Cloudflare für die Anfrage meldet, sowie Zeitpunkt und Textversion deiner Einwilligung. Wir nutzen sie, um auf deinen Wunsch vor Erteilung der Lizenz zu entscheiden, ob du berechtigt bist; Grundlage sind vorvertragliche Maßnahmen auf deine Anfrage (Artikel 6(1)(b)), und zusätzlich willigst du im Formular ein. Den Fingerabdruck eines Dokuments und den Hash einer Schüler- oder Matrikelnummer gleichen wir mit Anträgen anderer Konten ab, um Missbrauch zu verhindern.

Die Datei liegt bis zu unserer Entscheidung in einem eigenen Cloudflare-R2-Bucket ohne Backup und wird bei der Entscheidung gelöscht oder nach 14 Tagen, wenn niemand sie geprüft hat. Sie gelangt nie in unsere Datenbank, Logs, E-Mails oder Backups. Sende keinen Personalausweis, keinen Reisepass und keine Bankkarte; kommt doch eines davon an, lehnen wir es ab und löschen es sofort. [Aufbewahrung](#retention) beschreibt den Entscheidungsdatensatz.

### Teams und geteilte Inhalte {#library}

Einladende geben E-Mail, Rolle und Arbeitsplatzwahl an. Eigentümer und Admins sehen Namen, E-Mails, Einladungen und Teamänderungen samt eingeladener Adressen, aber keine Audit-IP oder Browser. Mitglieder sehen Team, Tarif, Arbeitsplätze und eigene Rolle. Diese Daten dienen dem vertraglichen Teamdienst.

Auf Mac und Windows sendet Veröffentlichen in Team Library Verbindungseinstellungen und gespeicherte Abfragen an unseren Server für berechtigte Mitglieder. Dazu gehören Host, Port, Datenbank, Benutzer, SSH/SSL, Startbefehle, Tunnel Command und KI-Einstellungen. Abfragen enthalten Namen, SQL, Schlüsselwörter und Ordner. Diese Einstellungen und Abfragen können wir lesen. Passwort, SSH-Passwort und TOTP-Geheimnis einer Verbindung gehen Ende-zu-Ende-verschlüsselt mit dem Schlüssel des Teams, den ein Mitglied erhält, sobald ein Eigentümer oder Admin es bestätigt; wir speichern sie als Chiffrat. Sie werden nur gesendet, solange das Team Passwörter synchronisiert, und das Abschalten entfernt die gespeicherten Passwörter des Teams von unserem Server. Passphrasen von Schlüsseln bleiben auf deinem Computer. Geheimnisse in SQL oder anderem Freitext werden nicht entfernt und bleiben lesbar. Der letzte Bearbeiter wird angezeigt. Mitglieder sehen außerdem, wann sich die Schlüssel eines anderen Mitglieds geändert haben und wer wen bestätigt hat. Ein Teamaustritt löscht gemeinsame Inhalte nicht. Siehe [Löschfristen](#retention). Team Catalog schreibt stattdessen Dateien in einen gewählten gemeinsamen Ordner.

### Geteilte Links {#shared-links}

Ein geteilter Link legt eine Abfrage oder ein Ergebnis auf unserem Server ab. Wer den Link hat, und das Passwort, falls du eines festlegst, kann ihn ohne Konto öffnen. Wir speichern Titel, Notiz, Datenbanktyp, SQL und das von dir gewählte Enddatum sowie die Zeilen und Spaltennamen eines Ergebnisses. Das SQL speichern wir auch, wenn **Hide SQL** eingeschaltet ist. Spalten werden auf deinem Computer entfernt oder maskiert: Die Werte einer entfernten Spalte erreichen uns nie, die einer maskierten nur so, wie die Maske sie übrig lässt. Der Inhalt eines Links ist nicht Ende-zu-Ende-verschlüsselt, und wir können ihn lesen. Das Passwort speichern wir als Hash.

Wir zählen, wie oft ein Link geöffnet wird, und speichern die Zeit des letzten Aufrufs, ohne Eintrag je Besucher. Serverprotokolle erfassen trotzdem IP-Adresse, User-Agent und Seite jeder Anfrage, wie auf unseren [Websites](#website). Zweck und Grundlage sind die Bereitstellung des von dir erstellten Links nach Vertrag.

**Report this link** sendet uns deinen Grund, dazu Details und eine Kontakt-E-Mail, wenn du sie angibst. Wir speichern sie, um den Link zu prüfen, mit einem Hash deiner IP-Adresse mit geheimem Schlüssel statt der Adresse. Das Formular lädt Cloudflare Turnstile. Unser berechtigtes Interesse ist der Schutz vor Missbrauch. Siehe [Löschfristen](#retention).

### TablePro Sync {#sync}

TablePro Sync ist aus, bis du es in der Mac- oder Windows-App wählst, und braucht Pro, einen Team-Arbeitsplatz oder einen Arbeitsplatz auf dem Server deiner Organisation. Es sendet, was du synchronisierst, an unseren Server oder an den Server deiner Organisation, wenn du dich dort angemeldet hast. Diese Organisation betreibt ihren Server und entscheidet, wie lange Daten dort bleiben; dieser Abschnitt behandelt unseren.

Es synchronisiert Verbindungen, Gruppen und Tags, Projekte, SSH- und Anmeldedatenprofile, gespeicherte Abfragen und ihre Ordner, Favoriten, Tabellenordner, Einstellungen und Abfrageverlauf. Verbindungen, die du als Local only markierst, bleiben auf dem Gerät. Passwörter werden synchronisiert, außer du schaltest das aus: Passwörter von Verbindungen, SSH und Anmeldedatenprofilen, Passphrasen von Schlüsseln und TOTP-Geheimnisse.

Alles, was TablePro Sync synchronisiert, wird auf deinem Gerät Ende-zu-Ende-verschlüsselt, mit Schlüsseln, die deine freigegebenen Geräte halten und dein Wiederherstellungsschlüssel wiederherstellt: Verbindungen mit ihren Hosts, Benutzernamen und Dateipfaden, Profile, gespeicherte Abfragen mit ihrem SQL, Einstellungen, Favoriten, Passwörter und andere Geheimnisse sowie der Abfrageverlauf. Wir speichern es als Chiffrat unter IDs, die nichts benennen, und können es nicht lesen. Betaversionen vor 0.89.0-beta.6 haben diese Einträge, außer Passwörtern und Verlauf, lesbar gesendet; wir haben diese Kopien von unserem Server gelöscht, und [Backups](#retention) können sie noch enthalten. Für den Betrieb des Dienstes sehen wir weiterhin Folgendes. Wer und wann: dein Konto, Teammitgliedschaften und Rollen; deine Geräte mit Namen, Plattform und App-Version; Zeitpunkt und IP-Adresse jeder Synchronisierung; Freigabeanfragen von Geräten mit Plattform und Zeitpunkt sowie ausstehende Schlüssel-Resets und deren Abbruch; einen Schlüssel-Fingerabdruck, der jede Anfrage einem Gerät zuordnet; und welches Konto und welches Gerät jeden Datensatz zuletzt geändert haben. Schlüssel: deine öffentlichen Schlüssel und wann sie sich ändern, etwa wenn du ein Gerät entfernst, dein Konto wiederherstellst, deinen Wiederherstellungsschlüssel ersetzt oder die Schlüssel zurücksetzt; welche Geräte jede Version deiner Schlüssel behält; und in einem Team, wer wen wann bestätigt hat und wer jeden Teamschlüssel ersetzt hat. Die Form deiner Daten: die Art jedes Eintrags, also wie viele Einträge jeder Art du hast und wann sich jeder geändert hat; welche Einträge welche Arten von Geheimnissen enthalten, etwa welche Verbindungen ein Passwort haben, und zu welchem Eintrag jedes Geheimnis gehört; Schlüsselversion und ungefähre Größe jedes Eintrags, Geheimnisses und Verlaufseintrags; und wie viele Verlaufseinträge du hast, ihre Größe und wann sie gesendet wurden. IDs von Verlaufseinträgen sind zufällig und werden gebündelt gesendet, sie zeigen also nicht, wann du eine Abfrage ausgeführt hast. Eine angemeldete Sitzung, die noch nicht freigegeben ist, kann dieselben Schlüsselangaben lesen. Serverlogs erfassen IP-Adresse und User-Agent jeder Anfrage, und wichtige Aktionen wie das Freigeben eines Geräts oder das Zurücksetzen von Schlüsseln werden mit diesen Angaben in den Audit-Ereignissen deines Kontos erfasst.

Zweck und Grundlage sind die Bereitstellung des von dir gewählten Sync-Dienstes nach Vertrag. Synchronisierte Daten bleiben, bis du sie löschst, deine Schlüssel zurücksetzt oder dein Konto löschst, auch nach Ende deines Tarifs; siehe [Aufbewahrung](#retention). Der Kontoexport im Portal enthält keine synchronisierten Daten; sie liegen auf deinen Geräten.

### Nutzungs- und Dienstanalysen {#analytics}

Unser berechtigtes Interesse ist, Nutzung zu verstehen, Fehler zu beheben und Käufe zu messen. Mac, Windows und Linux senden die unter [Apps](#apps) genannten Daten. Der Server sendet PostHog Ereignisse zu Anmeldungen, Käufen, Geräten und Teams mit Konto-IDs, ohne Namen/E-Mails. IDs verbinden App- und Dienstnutzung. Die Serverereignisse betreffen TablePro und OSMates: Jedes Ereignis zu einem Produkt nennt es, und ein Konto, das beide nutzt, ist in PostHog eine Person. Der Schalter stoppt App-Ereignisse, nicht erforderliche Kontoanfragen oder Serverereignisse. Nutze [deine Rechte](#rights) für Widerspruch oder Löschung.

### Newsletter und E-Mail {#newsletter}

Amazon SES versendet Codes, Einladungen, Kontohinweise und Newsletter. Anmelde-, Konto- und Lizenzmails gelten für TablePro und OSMates; Newsletter nur für TablePro. Dienstmails erfüllen den angeforderten Dienst. Neue Newsletter-Abos brauchen Bestätigung und Einwilligung. Wir speichern Adresse, Sprache, Anmelde-/Bestätigungszeiten, IPs, User-Agents, Anmeldeseite und Einwilligungsversion.

Jeder Newsletter misst Öffnungen und Klicks aller Empfänger per Bild und `links.news.tablepro.app`. Amazon SES erhält Zeit, Link, IP und User-Agent und gibt sie zur Zählung an den Server. Bilderblockierung verhindert Öffnungs-, nicht Klickmessung. Abmelde- und E-Mail-Links werden nicht verfolgt. Es gibt keinen eigenen Messschalter. Melde dich im Newsletter oder per Ein-Klick-Funktion des Mailprogramms ab; danach kommt keine Bestätigungsmail. Erneute Anmeldung braucht Bestätigung. Dauerhafte Rückläufer und Spammeldungen stoppen den Versand. Löschung der Adresse über [Kontakt](#controller).

Die alte Liste übernahm alle nicht abgemeldeten Adressen, bestätigt oder nicht, einschließlich Käufer, Lizenzinhaber und Beta-Anmeldungen. Abmeldungen blieben erhalten; Rückläufer/Beschwerden kamen auf die Sperrliste. Siehe [Aufbewahrung](#retention).

### Support {#support}

Nachrichten, Anhänge und Diagnosen erreichen uns und den gewählten Supportdienst. Sie können von dir beigefügte Daten oder Geheimnisse enthalten. Crisp erhält beim Laden IP, Browser und besuchte Seiten auf Website und Portal. Bei Gesprächsbeginn behält es die IP. Wir geben Sprache und im angemeldeten Portal Konto-E-Mail und ID weiter. Im Portal nennt der Chat auch das Produkt der Seite, TablePro oder OSMates. Das Laden auf jeder Seite dient unserem berechtigten Supportinteresse. Begonnene Gespräche beruhen auf Einwilligung.

## Deine Apps {#apps}

| App und Version | Nutzungsdaten | Einstellung |
| --- | --- | --- |
| Mac 0.86.0, ab 0.86.0-beta.1 | Direkt an PostHog; eingeschaltet | Settings > General > Privacy |
| Windows bis 0.1.1 | Die App sendet keine | Nicht nötig |
| Windows nach 0.1.1 | Direkt an PostHog; standardmäßig an | Settings > General > Privacy |
| Linux ab 0.1.0-beta.1 | Direkt an PostHog; eingeschaltet | Preferences > General > Privacy |
| Veröffentlichtes iPhone/iPad | Bericht über unseren Server; bis Zustimmung aus | Settings > Privacy |

<span id="mac-local"></span>

### Daten auf dem Gerät {#local-data}

Lokale Protokolle und Tabs bleiben auf dem Gerät. Verbindungen und Abfrageverlauf bleiben ebenfalls dort, außer du schaltest [TablePro Sync](#sync) ein, das beides Ende-zu-Ende-verschlüsselt sendet, oder wählst eine Freigabe. Datenbankverkehr geht an deine Server. Passwörter nutzen den Anmeldedatenspeicher der Plattform; TablePro Sync und Team Library senden sie zusätzlich, Ende-zu-Ende-verschlüsselt. Mac verweist auf SSH-Schlüssel an ihrem Speicherort. Analysen enthalten keine Hosts, Benutzernamen, SQL, Zeilen oder Zugangsdaten. TablePro Sync, Team Library, [geteilte Links](#shared-links), [Integrationen](#integrations) und Support haben die beschriebenen Ausnahmen.

### Mac {#mac-app}

Direkte Analyse und Kontoverhalten gelten ab 0.86.0 einschließlich 0.86.0-beta.1. Anmeldung registriert den Mac und lädt den Tarif. Der Kontotoken bleibt im lokalen Keychain und synchronisiert nie über iCloud Keychain. Eine vorhandene Lizenz wird gegen Anmeldung getauscht und lokal gelöscht.

#### Mac-Nutzungsdaten {#mac-usage-report}

Standardmäßig an, ohne Frage vor dem ersten Ereignis. Schalte **Share usage data** unter **Settings > General > Privacy** aus. Start mit ausgeschalteter Option startet die PostHog-Bibliothek nicht. Keine automatischen Absturzberichte; PostHogs Absturzerfassung ist deaktiviert.

Ereignisse umfassen tägliche Nutzung mit Typen/Anzahl offener Verbindungen, ersten Versuch, Erfolg und erste Abfrage nach Datenbanktyp, gesperrte Bezahlfunktionen und Gründe, Upgrade-Klicks, Anmeldeart/Abmeldung sowie Lizenzkauffragen und Antworten. PostHog ergänzt Geräte-, Bildschirm-, Netzwerk-, Sitzungs-, App- und Systemkontext. Es erhält IP und schätzt den Ort. Vor Anmeldung: zufällige Installations-ID ohne Personenprofil. Danach: Konto-ID mit Versionen, Architektur, Sprache und Ort im Profil. Abmeldung erzeugt neue Zufalls-ID. Siehe [Felder und Ziele](https://docs.tablepro.app/account/usage-data).

#### Updates und Plugins {#mac-updates}

Updatefeed und Pluginkatalog kommen von GitHub über updates.tablepro.app. Downloads und Downloadzahlen erreichen ebenfalls GitHub. Anfragen tragen IP und User-Agent. Schalte **Automatically check for updates** unter **Settings > General > Software Update** aus, um automatische Prüfungen zu stoppen. Für den Katalog gibt es keinen Ausschalter. [Technische Details](https://docs.tablepro.app/account/usage-data#older-versions) nennen auch den alten Feed.

#### Ältere Mac-Versionen {#mac-license}

Vor 0.86.0 steuert derselbe eingeschaltete Schalter einen Serverbericht. Er enthält gehashte Maschinen-ID, System-/App-Daten, Verbindungstypen/-anzahl, Lizenzstatus und erste Versuch-/Erfolgsdaten. Gesendete Updateeinstellungen werden verworfen. Der aktuelle Server leitet an PostHog mit Cloudflare-Land weiter, ohne IP oder Lizenzschlüssel und ohne Personenprofil. Die Maschinen-ID kann Kontogeräte verknüpfen. Heute gibt es keinen eigenen Heartbeatverlauf, aber Jobs, Logs, Backups und Altarchiv können Daten behalten. Siehe [Aufbewahrung](#retention).

Alte Versionen kontaktieren den Lizenzdienst erst nach Schlüsseleingabe. Prüfungen senden Schlüssel, ID, Mac-Name und Versionen. Geräte gehören zum Konto; Aktivierung/Deaktivierung wird mit IP und User-Agent protokolliert. Das [Verzeichnis](https://docs.tablepro.app/account/usage-data#older-versions) nennt Felder und Zeiten.

### Windows {#windows-app}

Die Anmeldung registriert den Computer laut [Konten](#account), mit einer Kennung, die aus der Windows-Maschinen-ID abgeleitet ist, nie mit der ID selbst. Passwörter und deine Anmeldung bleiben in der Windows-Anmeldeinformationsverwaltung. Nach einem Absturz speichert die App einen Bericht auf deinem Computer und bietet an, ihn zu zeigen. Sie sendet ihn nie.

Wenn du KI nutzt, ruft die App eine Liste von KI-Modellen von updates.tablepro.app ab. Version 0.1.0 fragt dort außerdem beim Start und einmal täglich nach einer Update-Datei. Diese Anfragen enthalten deine IP-Adresse.

Die App und ihre Updates kommen aus dem Microsoft Store, nach [Microsofts Datenschutzerklärung](https://privacy.microsoft.com/privacystatement). Microsoft gibt uns als Herausgeber Berichte über Installationen, mit Land, Altersgruppe und Geschlecht, soweit vorhanden, und dem Kampagnencode des Links, der zu unserer Store-Seite führte; über die Nutzung, etwa aktive Geräte, Sitzungen und Deinstallationen; und über Abstürze, mit Gerätemodell und Windows-Build und manchmal einem Stacktrace oder einer Diagnosedatei. Die Datenschutzeinstellungen deines Geräts können Absturzdaten einschränken. Wir lesen diese Berichte aus unserem berechtigten Interesse, Nutzung zu verstehen und Fehler zu beheben. Wie lange Microsoft sie aufbewahrt, entscheidet Microsoft.

#### Nutzungsdaten unter Windows {#windows-usage-data}

In Versionen nach 0.1.1 standardmäßig an; Versionen bis 0.1.1 senden keine. Beim ersten Start einer Version, die sie sendet, weist eine Leiste darauf hin, bis du sie schließt. Schalte **Share usage data** unter **Settings > General > Privacy** aus. Auch deine Organisation kann sie ausschalten.

Ereignisse gehen direkt an PostHog EU. Sie umfassen tägliche Nutzung mit Typen/Anzahl offener Verbindungen, ersten Versuch, Erfolg und erste Abfrage nach Datenbanktyp, gesperrte Bezahlfunktionen und Gründe, Upgrade-Klicks, Anmeldeart/Abmeldung sowie Lizenzkauffragen und Antworten. Sie tragen eine Installations- oder Konto-ID und die Versionen von App und Windows. PostHog erhält IP und schätzt den Ort. Vor Anmeldung: zufällige Installations-ID ohne Personenprofil. Danach: Konto-ID mit Versionen, Architektur, Anzeigesprache und Ort im Profil, das Nutzung und Käufe verbindet. Abmeldung erzeugt neue Zufalls-ID. Ein Konto auf einem Firmenserver wird nie gesendet. Keine Hosts, SQL, Zeilen oder Zugangsdaten. Siehe [Felder und Ziele](https://docs.tablepro.app/account/usage-data).

Ausschalten stoppt neue Sendungen. Laufende Anfragen können enden. Frühere Ereignisse bleiben; Kontoanfragen und Serveranalyse laufen weiter. Siehe [Aufbewahrung](#retention) und [Rechte](#rights).

### iPhone und iPad {#ios-app}

Die veröffentlichte App sendet erst nach **Share Usage Data** beim ersten Start oder unter **Settings > Privacy**. Grundlage ist Einwilligung. Ein täglicher Bericht geht über den Server ohne IP, mit Cloudflare-Land und ohne Personenprofil an PostHog. Er enthält gehashte Apple-Gerätekennung, Plattform, Versionen, Architektur, Sprache, Verbindungstypen/-anzahl und Zeitpunkte von erstem Versuch, Erfolg und erste Abfrage. Er meldet stets keine Lizenz und enthält keine Updateeinstellungen. Konto-, Lizenz-, Update- oder Pluginprüfungen fehlen.

Datenbank/SSH, optionales iCloud und Microsoft-Entra-Anmeldung für SQL Server senden an diese Dienste. Passwörter/eingefügte SSH-Schlüssel bleiben im Keychain; Zertifikate und Verlauf lokal. Verbindungen kommen in den lokalen Spotlight-Index. Live Activity kann SQL am Sperrbildschirm anzeigen, außer mit Hide Query. Apples separate Einstellung Share With App Developers kann Abstürze und Statistiken über App Store Connect an uns geben. Die App hat keinen Absturzmelder und keine externe Analysebibliothek. Siehe [iOS](https://docs.tablepro.app/ios/security).

### Linux {#linux-app}

Ab 0.1.0-beta.1 registriert Anmeldung das Gerät laut [Konten](#account). Geheimnisse liegen im Desktop-Schlüsselbund. Paketupdates folgen deinem Distributor. Die App sendet keine automatischen Absturzberichte.

#### Linux-Nutzungsdaten {#linux-usage-data}

Ab 0.1.0-beta.1 standardmäßig an. Share usage data unter Preferences > General > Privacy ausschalten. Direkt an PostHog EU gehen tägliche Nutzung mit Verbindungstypen/-anzahl, erster Versuch/Erfolg und Abfrage nach Typ, Anmeldung/Abmeldung, Upgrade-Klicks und Lizenzfragen/Buy-Antworten. Sie tragen Installations-/Konto-ID, Versionen, Architektur, Sprache und SDK-Metadaten. PostHog erhält IP und schätzt den Ort. Vor Anmeldung Zufalls-ID ohne Profil, danach Konto-Profil mit Verbindung zu Käufen. Abmeldung setzt die ID zurück. Keine Hosts, SQL, Zeilen oder Zugangsdaten. Geräteregistrierung enthält den Hostnamen separat.

Ausschalten stoppt neue Sendungen. Laufende Anfragen können enden. Frühere Ereignisse bleiben; Kontoanfragen und Serveranalyse laufen weiter. Siehe [Aufbewahrung](#retention), [Rechte](#rights) und [Verzeichnis](https://docs.tablepro.app/account/usage-data).

<span id="mac-third-parties"></span>

## Gewählte Dienste {#integrations}

Datenbank-, SSH- und Proxyanbieter erhalten angeforderten Verkehr direkt aus der App. Anmeldedienste erhalten Authentifizierung, wenn eingerichtet. Apple Maps liefert Karten, DuckDB genutzte Erweiterungen. Heruntergeladene Verbindungs-/KI-Helfer kontaktieren ihre Anbieter. Deren Bedingungen gelten.

### iCloud und Handoff {#icloud}

Optionales iCloud Sync speichert Verbindungen, Gruppen, Tags, Einstellungen, Abfragen und SSH-Profile in deinem privaten CloudKit. Auf dem Mac werden auch Tabellen- und Datenbankfavoriten, Ordner sowie Namen, Benutzernamen und Passwortmodi von Anmeldedatenprofilen synchronisiert, niemals deren Passwort. Apple hostet es; wir können es nicht lesen. Passwortsync ist separat und standardmäßig aus, über Ende-zu-Ende-verschlüsseltes iCloud Keychain. Auf Mac betrifft es weitere dort geschriebene Geheimnisse wie KI- und alte Lizenzschlüssel. Kontotokens synchronisieren nie. Mac braucht Pro oder Team, iOS ist kostenlos. Handoff übergibt Verbindungs-ID und Tabellenname oder ohne Tabelle Verbindungsname/Host zwischen Apple-Geräten, ohne Zugangsdaten. Siehe [Einstellungen](https://docs.tablepro.app/account/sync).

### KI und externe Werkzeuge {#ai-tools}

KI-Anfragen gehen direkt an deinen Anbieter oder ein lokales Modell. Prompts, Schema, SQL und Gespräch können übertragen werden. Rasterzeilen anzuhängen ist standardmäßig aus. Ergebnisse eines erlaubten KI-Abfragewerkzeugs gelangen unabhängig davon ins Gespräch und zum Anbieter. GitHub Copilot lädt einen Helfer von npm; Send telemetry to GitHub ist zunächst an.

MCP ist standardmäßig aus und kann so nicht starten, auch nicht per Bridge oder Kopplung. Eingeschaltet dürfen authentifizierte Clients nach deinen Berechtigungen Daten anfordern. Ein KI-Client kann Ergebnisse an seinen Dienst weitergeben. Externe MCP-Server erhalten freigegebene Argumente. Siehe [KI-/MCP-Kontrollen](https://docs.tablepro.app/account/privacy#ai).

## Websites und Browserspeicher {#website}

Server und Cloudflare erhalten IP, User-Agent und Seiten. Cloudflare Web Analytics zählt Aufrufe, Quellen, Ladezeiten, Browser-/System-/Gerätetypen und Länder ohne Browserspeicher oder Fingerprinting. Das berechtigte Interesse ist Verständnis und Betrieb der Website.

Google Analytics lädt im Consent Mode. Vor Allow sendet es ein Signal ohne Cookie oder gespeicherte Geräte-ID. Einwilligung aktiviert Cookies und Besuchs-, Download- und Kaufmessung. Werbespeicher, Personalisierung und Werbenutzerdaten bleiben verweigert. Laut Google speichert GA4 keine IPs.

Crisp lädt überall auf Website und Portal laut [Support](#support). Zeigen oder Tab auf Buy lädt das {merchant}-Skript von jsDelivr mit IP/Browser; Klicken öffnet Checkout. Formularbeginn lädt Turnstile gegen Missbrauch, berechtigtes Interesse. Länderabfragen/Zeitzone dienen Sprach- und Rabattvorschlägen unter berechtigtem Interesse; Anfragen ohne Cookies, Antworten nicht auf der Seite gespeichert.

Der erste Besuch erzeugt `tablepro:attribution` für 90 Tage: Tags/Quelle, Einstiegsseite und Datum. Beim Kauf übergibt der Server die Quelle als Metadaten an {merchant}, behält sie bei der Bestellung und sendet sie mit Checkout/Zahlung an PostHog. Einstiegsseite und Datum bleiben nicht. Grundlage ist berechtigtes Interesse an Kaufquellen. Öffentliche Newsletter-, Checkout- und Rabattanfragen lassen Zugangsdaten aus und setzen kein Portalcookie. Das Portal führt kein Analyseskript aus, der Server sendet Dienstereignisse.

### Dokumentation {#docs}

Mintlify hostet docs.tablepro.app und erhält bei jedem Seitenaufruf IP und Browserdaten. Die Anzeige der GitHub-Sterne sendet dieselben Daten an GitHub. PostHog in der EU zählt die Besuche der Docs, setzt dort keine Cookies und speichert keine ID in deinem Browser. Es nutzt IP und Browserdaten, um Besuche innerhalb eines Tages zu unterscheiden. Unser berechtigtes Interesse ist zu wissen, welche Seiten genutzt werden.

### Cookies und Speicher {#cookies}

Cloudflare Web Analytics speichert nichts im Browser. Öffentliche Seiten setzen keine eigenen Cookies. Diese Fristen unterscheiden sich von Anbieteraufbewahrung. Notwendiger Speicher erhält Anmeldung oder Wahl; Einwilligung und berechtigte Interessen sind hier beschrieben.

| Name/Dienst | Zweck und Auslöser | Dauer und Kontrolle |
| --- | --- | --- |
| `_ga`, `_ga_<ID>` | Google Analytics nach Einwilligung | Bis 2 Jahre; Ablehnen löscht |
| `tablepro:analytics-consent` | Notwendige Wahl, separat Website/Docs | Bis gelöscht |
| `tablepro:attribution` | Erstquelle beim Checkout; berechtigtes Interesse | 90 Tage |
| `theme`, `tablepro:language`, `tablepro:campaign-closed`, `tablepro:linux-install` | Aussehen, gewählte/verworfene Sprachen, geschlossener Angebotshinweis, gewählte Linux-Installationsmethode; berechtigtes Interesse | Bis gelöscht; Portaldesign separat |
| `mintlify_anonymous_id` | Docs-ID nach dortiger Einwilligung | Bis gelöscht oder abgelehnt |
| `crisp-client/`-Cookies | Chatfortsetzung nach Laden auf jeder Seite; berechtigtes Interesse | 6 Monate, bei Rückkehr erneuert |
| `__Host-tp_session` | Notwendige Portalanmeldung | 30 Tage angemeldet; beim Anmelden höchstens 10 Minuten; Abmeldung löscht |
| `locale`, `context`, `sign-in-return-to` | Sprache, Personal/Team-Ansicht, Rückkehrseite; berechtigtes Interesse | Erste zwei bis gelöscht; Rückkehr 15 Minuten |

Ändere die Analysewahl mit Cookie settings im Fußbereich oder hier:

<cookie-settings></cookie-settings>

## Empfänger {#sharing}

| Empfänger | Daten und Zweck |
| --- | --- |
| [OVH]({ovhPrivacy}) | Server, Dienstdaten, Daten von TablePro Sync und Mac-Berichte von OSMates-Teams |
| [Cloudflare]({cloudflarePrivacy}) | DNS/Proxy, R2 und Backups, Schul- und Hochschuldokumente in Prüfung, Turnstile, Cloudflare Web Analytics |
| [Amazon Web Services]({awsPrivacy}) | Amazon SES Mail, Zustellung und Newsletterinteraktion; CloudFront-Links, SNS/SQS-Ereignisse; KMS signiert Berechtigungen und Aktivierungsdateien von OSMates |
| [PostHog EU]({posthogPrivacy}) | App-/Server-/Docsanalyse; IDs ohne Namen/E-Mail; direkte Anfragen mit IP; Serverereignisse nennen TablePro oder OSMates |
| [{merchant}]({merchantPrivacy}) | Unabhängiger Merchant of Record; Checkout, Abrechnung, Käufe; verkauft TablePro und OSMates |
| [Crisp]({crispPrivacy}) | Chat, Browser/Seiten und angemeldete Kontoidentität; Produkt bei Portalchats |
| [Google]({googlePrivacy}) | Websiteanalyse; gewählte Anmeldung |
| [Mintlify]({mintlifyPrivacy}) | Docshosting |
| [GitHub]({githubPrivacy}) | Downloads, Updates, Plugins, Sterne, öffentliche Issues, optionale Anmeldung |
| [Apple]({applePrivacy}) | Optionale Anmeldung; Dienste/Diagnosen laut Apps/Integrationen |
| [Microsoft](https://privacy.microsoft.com/privacystatement) | Installationen, Updates, Nutzungsberichte und Diagnosen des Microsoft Store laut Apps |
| [jsDelivr]({jsdelivrPrivacy}) | Checkoutskript mit IP/Browser |

Teammitglieder erhalten Inhalte und Kontodetails nach Rolle. Integrationen erhalten, was du ihnen sendest. Wir verkaufen keine Daten und teilen sie nicht für Werbung. Andere Offenlegung nur bei gesetzlicher Pflicht. Anbieterregeln gelten ebenfalls.

## Verarbeitungsorte {#transfers}

OVH und Amazon SES liegen in Singapur (`ap-southeast-1` für SES). Dort liegen auch die AWS-KMS-Schlüssel, die Berechtigungen von OSMates signieren. PostHog liegt in der EU, Crisp sitzt in Frankreich. {publisherName} arbeitet aus Vietnam. US-Anbieter, darunter {merchant}, Google, GitHub, Cloudflare, Amazon Web Services und Mintlify, verarbeiten in den USA. Speicher und Backups können andere Länder betreffen. Erforderliche EWR/UK-Garantien nutzen Standardvertragsklauseln oder andere genehmigte Mechanismen der Anbieter; Google auch EU-US Data Privacy Framework. Informationen über [Kontakt](#controller).

## Aufbewahrung {#retention}

Wo angegeben, haben wir keine Zeitgrenze festgelegt. Kontolöschung löscht nichts bei PostHog oder Crisp. Schreibe über [Kontakt](#controller), damit wir die Daten dort auf Wunsch löschen.

| Daten | Aufbewahrung und Löschung |
| --- | --- |
| PostHog-Analyse | Keine festgelegte Grenze. Abschalten lässt alte Ereignisse bestehen. Löschung anfragen. |
| Jobs und Serverlogs | Jobs halten Berichte während Sendung/Wiederholung. Logs dienen Sicherheit/Fehlersuche. Keine Gesamtfrist; keine Zusage ohne Serverkopien. |
| Geräte | Auch entfernte, bis Kontolöschung |
| Konto und Audit | Konto, Anmeldung, Geräte, Einträge zu Aktivierungsdateien, Lizenzen und Mitgliedschaften werden gelöscht. Das gilt für beide Produkte und die frühere ID eines übernommenen OSMates-Kontos. Audits bleiben ohne Grenze; E-Mail-Felder und Akteur-IP/User-Agent verschwinden, Adressen im Freitext können bleiben. |
| Bestellungen und Anbieterhinweise | Steuer-/Buchhaltungsbestellungen ohne feste Grenze. Konto-/E-Mail-Verknüpfung wird entfernt. {merchant}-, Amazon-SES- und Apple-Ereignisse bleiben; persönliche Kauf- und Mail-Empfänger/Interaktionsdaten werden für das gelöschte Konto bereinigt. |
| TablePro Sync | Synchronisierte Datensätze und Abfrageverlauf bleiben, bis du sie löschst, deine Schlüssel zurücksetzt oder dein Konto löschst, auch nach Ende deines Tarifs. Ein gelöschtes Element hinterlässt eine Markierung ohne Inhalt, damit deine anderen Geräte es ebenfalls löschen. Setzt du die Schlüssel zurück und beginnst leer, werden deine synchronisierten Datensätze und dein Verlauf gelöscht. Kontolöschung löscht sie sofort, zusammen mit deinen Schlüsseln und Geräten; deine Änderungen an der Bibliothek eines Teams bleiben ohne deinen Namen beim Team. Backups behalten frühere Kopien. |
| Team Library | Gelöschtes Element behält letzte Version für Sync. Normale Teamlöschung entfernt Bibliothek nach 30 Tagen, davor wiederherstellbar. Konto des einzigen Eigentümers löschen entfernt beides sofort. Lizenzende löscht nicht. |
| Geteilte Links | Ein Link bleibt bis zu seinem Enddatum oder bis er widerrufen wird. Wird ein Ergebnis widerrufen, werden seine Zeilen sofort gelöscht, außer eine Meldung zum Link ist offen. Der Rest, samt SQL, wird nach 7 Tagen gelöscht. Ein abgelaufener Link wird 7 Tage nach Ablauf mit seinen Zeilen gelöscht. Ein Link, den wir entfernen, wird nach 180 Tagen gelöscht. Meldungen werden mit ihrem Link gelöscht. Wird das Konto des Erstellers gelöscht, wird der Link sofort gelöscht. Links eines gelöschten Teams funktionieren sofort nicht mehr und werden mit dem Team gelöscht. Backups behalten frühere Kopien. |
| Mac-Berichte von OSMates | Ein Bericht je Mac, ersetzt durch jeden neuen, mit der Stunde seines Eingangs. Gelöscht, wenn ein Eigentümer oder Admin des Teams den Mac entfernt oder Berichte ausschaltet, sein Mitglied sich abmeldet oder den Arbeitsplatz verliert, der Tarif des Teams keine Berichte mehr umfasst oder das Profil ein anderes Team nennt, und wenn Konto oder Team gelöscht werden. Ein Eintrag je Löschung (Geräte- und Team-ID, Grund und Zeit) bleibt ohne Frist, damit eine Wiederherstellung den Bericht erneut löscht. Backups enthalten frühere Kopien. |
| Authentifizierung | Links/Codes verfallen nach 15 Minuten, Löschung 7 Tage später. Portalsitzung 30 Tage. Apptokens verfallen 90 Tage nach Nutzung, Löschung 30 Tage danach. Mailjobs behalten Klartext bis Bereinigung: einen Tag nach Versand oder 7 nach Aufgabe. |
| Newsletter | Neue unbestätigte Adressen nach 30 Tagen gelöscht. Bestätigte/migrierte bis Anfrage oder Löschung des zugehörigen Kontos. Abmeldung behält Adresse als abgemeldet. |
| Sperrliste | Rückläufer-/Beschwerdeadressen und erste/letzte Daten bleiben nach Konto-/Abolöschung gegen weitere Mail. Keine Grenze. |
| Google Analytics | Nutzer-/Ereignisdaten 2 Monate; Standard-Gesamtberichte separat |
| Cloudflare Web Analytics | Aufrufzahlen der letzten sechs Monate verfügbar |
| Support | Crisp und Mail bis Löschung, auch auf Anfrage. Keine feste Grenze. |
| Pro für Schüler, Studierende und Lehrkräfte | Ein Dokument der Bildungseinrichtung wird bei unserer Entscheidung gelöscht oder 14 Tage nach dem Senden, wenn niemand es geprüft hat, und gelangt nie in Backups. Der Entscheidungsdatensatz (Name, Bildungseinrichtung, Rolle, Altersgruppe, Hash der Schüler- oder Matrikelnummer, Fingerabdruck des Dokuments, Land der Anfrage, Einwilligung und Entscheidung) bleibt bis 12 Monate nach Ende der damit erteilten Lizenz oder 12 Monate nach einer Ablehnung und wird mit dem Konto gelöscht. Die Altersgruppe bleibt bis zur Kontolöschung. |
| Backups und Migrationsarchiv | Keine Grenze. Kontolöschung entfernt diese Kopien nicht. Altes Gesamtarchiv enthält Namen/E-Mails, Lizenzen, Bestellungen, Teams, Gerätenamen, Abonnenten, Beta-Anmeldungen, Mails, Nutzungsberichte und Lizenzlogs mit IP. Die frühere Kontodatenbank von OSMates wird 14 Tage nach dem Umzug ihrer Konten gelöscht; eine letzte Kopie bleibt bei den Backups. |

## Wahl und Rechte {#rights}

Nutze Appschalter, Cookie settings auf der Website und Newsletterabmeldung. Widerruf wirkt künftig, ohne frühere Verarbeitung ungültig zu machen. Schalter löschen keine Altdaten und stoppen keine Serveranalyse. In [Portal-Settings]({account}) exportierst oder löschst du das Konto; das deckt nicht alle aufbewahrten Daten ab. Der Export enthält keine Daten von TablePro Sync; diese liegen auf deinen Geräten.

Je nach Wohnort kannst du Auskunft, Berichtigung, Löschung, Einschränkung, Übertragung oder Widerspruch gegen berechtigtes Interesse verlangen. Kein Konto nötig: schreibe über [Kontakt](#controller). Wir können zum Auffinden nötige Angaben wie Installations-ID erfragen. Sende nie einen Lizenzschlüssel unverschlüsselt per E-Mail. Wir antworten binnen eines Monats. Du kannst dich bei deiner Datenschutzbehörde beschweren. Gesetzliche Pflichten können Löschung begrenzen.

### Regionale Rechte {#regional-rights}

**Einwohner Kaliforniens.** Der California Consumer Privacy Act gibt dir das Recht zu erfahren, welche personenbezogenen Informationen wir erfassen, ihre Löschung zu verlangen, dem Verkauf zu widersprechen und für die Ausübung dieser Rechte nicht anders behandelt zu werden. Wir verkaufen keine personenbezogenen Informationen.

## Kinder {#children}

TablePro-Konten sind für Personen ab 13 Jahren. Bist du unter 18 oder an deinem Wohnort noch nicht volljährig, muss ein Elternteil oder dein Vormund zustimmen, wie es die [Bedingungen](/de/terms#account) vorsehen. Pro für Schüler, Studierende und Lehrkräfte fragt zuerst deine Altersgruppe ab, speichert nur diese Gruppe, lehnt alle unter 13 ab und nimmt ein Dokument der Bildungseinrichtung erst ab 16 an. Wenn du glaubst, dass ein Kind unter 13 uns personenbezogene Daten gegeben hat, kontaktiere uns, dann löschen wir sie.

## Sicherheit {#security}

Unsere Dienste nutzen HTTPS. TablePro Sync verschlüsselt alles, was es synchronisiert, Team Library Passwörter, jeweils auf deinem Gerät, bevor sie es verlassen. Konten haben keine Passwörter. Anmeldedaten und Team-API-Tokens werden gehasht gespeichert, außer dem zeitweiligen Mailjob laut [Aufbewahrung](#retention). Zugriff haben nur {publisherName} und die [Empfänger](#sharing). Kein System ist vollkommen sicher. Melde Schwachstellen auf der [Sicherheitsseite](/de/security#report).

## Änderungen {#changes}

Die Seite zeigt ihr Aktualisierungsdatum. Ältere Versionen bleiben im [öffentlichen Web-Repositoryverlauf]({webGithub}/commits/main/resources/data/legal/en/privacy.md). Wir aktualisieren vor neuen Zwecken, informieren direkt, wenn gesetzlich nötig, und holen erforderliche neue Einwilligung ein.
