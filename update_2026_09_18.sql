-- ══════════════════════════════════════════════════════════════════════
-- Safari Mit Harry — update 18.09.2026
--   1. Google review figures  -> 4.9 / 61
--   3. combined '13 reviews'  -> removed (handled in the templates)
--   5. Datenschutz / AGB / Stornobedingungen -> full German content
--   6. Included vs Not-included contradictions on tours
--
-- Idempotent: safe to run more than once. Rows are matched by TEXT, not by
-- id, because row ids on the server need not match the local database.
--
--   cd ~/domains/safarimitharry.com/public_html
--   sqlite3 database/database.sqlite < ~/update_2026_09_18.sql
-- ══════════════════════════════════════════════════════════════════════
BEGIN TRANSACTION;

-- ── 1. Google review figures ──────────────────────────────────────────
-- Displayed figures now come from settings, not from COUNT(*) over the
-- `google_reviews` table: that table only holds the few reviews imported
-- to show as cards, so it reported 6 when the public profile has 61.
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('google_rating', '4.9', 'general', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('google_count', '61', 'general', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');

-- ── 5. Legal page content ─────────────────────────────────────────────
-- Impressum is intentionally NOT included: it needs the real company
-- identity data (address, registration/tax numbers), which must be
-- supplied by the owner and never invented.
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('legal_datenschutz', '<p>Der Schutz Ihrer personenbezogenen Daten ist uns wichtig. Nachfolgend informieren wir Sie darüber, welche Daten wir bei der Nutzung dieser Website erheben, wozu wir sie verwenden und welche Rechte Ihnen zustehen.</p>

<h2>1. Verantwortlicher</h2>
<p>Verantwortlich für die Datenverarbeitung auf dieser Website ist der im <a href="/impressum">Impressum</a> genannte Anbieter. Bei Fragen zum Datenschutz erreichen Sie uns unter den dort angegebenen Kontaktdaten.</p>

<h2>2. Aufruf der Website (Server-Logfiles)</h2>
<p>Beim Aufruf dieser Website werden durch unseren Hosting-Anbieter automatisch Daten in sogenannten Server-Logfiles gespeichert:</p>
<ul>
<li>IP-Adresse des anfragenden Geräts</li>
<li>Datum und Uhrzeit des Zugriffs</li>
<li>aufgerufene Seite bzw. Datei</li>
<li>übertragene Datenmenge und Meldung über den Abrufstatus</li>
<li>verwendeter Browser und Betriebssystem</li>
<li>zuvor besuchte Seite (Referrer), sofern übermittelt</li>
</ul>
<p>Diese Daten sind für uns keiner bestimmten Person zuordenbar. Die Verarbeitung erfolgt auf Grundlage von Art. 6 Abs. 1 lit. f DSGVO zur Sicherstellung eines störungsfreien Betriebs und der Sicherheit unserer Website. Die Logfiles werden nach kurzer Zeit automatisch gelöscht.</p>

<h2>3. Kontaktformular</h2>
<p>Wenn Sie uns über das Kontaktformular schreiben, erheben wir: Name, E-Mail-Adresse, Telefonnummer (optional), Betreff und Ihre Nachricht.</p>
<p>Wir verwenden diese Daten ausschließlich zur Bearbeitung Ihrer Anfrage. Rechtsgrundlage ist Art. 6 Abs. 1 lit. b DSGVO (vorvertragliche Maßnahmen) bzw. Art. 6 Abs. 1 lit. f DSGVO. Ihre Nachricht wird in unserer Datenbank gespeichert und zusätzlich per E-Mail an unsere Geschäftsadresse weitergeleitet.</p>

<h2>4. Reiseanfrage</h2>
<p>Bei einer unverbindlichen Reiseanfrage erheben wir: Vor- und Nachname, E-Mail-Adresse, Telefonnummer, Nationalität, gewünschtes Reisedatum, Anzahl der Reisenden (Erwachsene/Kinder) sowie Ihre Nachricht an uns.</p>
<p>Diese Angaben benötigen wir, um Ihnen ein passendes Angebot zu erstellen. Rechtsgrundlage ist Art. 6 Abs. 1 lit. b DSGVO.</p>

<h2>5. Buchung</h2>
<p>Im Rahmen einer Buchung erheben wir zusätzlich: Reisepassnummer, gewünschte Unterkunft sowie Ihre besonderen Wünsche.</p>
<p>Die Reisepassnummer ist erforderlich, weil Nationalparks, Fluggesellschaften und Lodges in Tansania diese Angabe für die Registrierung und Ausstellung von Tickets und Permits verlangen. Rechtsgrundlage ist Art. 6 Abs. 1 lit. b DSGVO (Vertragserfüllung).</p>
<p>Zur Durchführung Ihrer Reise geben wir die notwendigen Daten an die beteiligten Leistungsträger weiter – insbesondere an Lodges und Camps, Fluggesellschaften bei Inlandsflügen sowie an unsere Fahrer und Guides. Es werden jeweils nur die Daten übermittelt, die für die jeweilige Leistung erforderlich sind.</p>
<p>Da die Leistungen in Tansania erbracht werden, findet eine Übermittlung in ein Drittland ohne Angemessenheitsbeschluss der EU-Kommission statt. Diese Übermittlung ist gemäß Art. 49 Abs. 1 lit. b DSGVO zur Erfüllung Ihres Reisevertrages erforderlich.</p>
<p>Buchungsdaten bewahren wir für die Dauer der gesetzlichen Aufbewahrungsfristen auf und löschen sie anschließend.</p>

<h2>6. Newsletter</h2>
<p>Für den Newsletter speichern wir Ihre E-Mail-Adresse und optional Ihren Namen. Rechtsgrundlage ist Ihre Einwilligung nach Art. 6 Abs. 1 lit. a DSGVO. Sie können den Newsletter jederzeit abbestellen; eine formlose Nachricht an uns genügt. Ihre Einwilligung gilt damit als widerrufen.</p>

<h2>7. Cookies</h2>
<p>Diese Website verwendet ausschließlich technisch notwendige Cookies:</p>
<ul>
<li>ein Sitzungs-Cookie, das Ihre Eingaben während des Besuchs der Website zuordnet</li>
<li>ein Sicherheits-Token (CSRF-Token) zum Schutz unserer Formulare vor Missbrauch</li>
</ul>
<p>Diese Cookies sind für den Betrieb der Website erforderlich; Rechtsgrundlage ist § 25 Abs. 2 Nr. 2 TDDDG. Eine Einwilligung ist hierfür nicht erforderlich. Analyse- oder Werbe-Cookies setzen wir nicht ein. Ein Tracking Ihres Verhaltens über mehrere Websites hinweg findet nicht statt.</p>

<h2>8. Eingebundene Dienste Dritter</h2>
<p>Zur Darstellung dieser Website binden wir Inhalte von externen Anbietern ein. Dabei wird Ihre IP-Adresse technisch bedingt an den jeweiligen Anbieter übertragen, da diese für die Auslieferung der Inhalte benötigt wird.</p>
<h3>Google Fonts und Google Maps</h3>
<p>Wir verwenden Schriftarten von Google Fonts. Auf unserer Kontaktseite binden wir außerdem eine Karte von Google Maps ein, um Ihnen unseren Standort zu zeigen. Anbieter ist Google Ireland Limited, Gordon House, Barrow Street, Dublin 4, Irland. Beim Aufruf dieser Inhalte wird eine Verbindung zu Servern von Google hergestellt, wobei eine Übermittlung in die USA nicht ausgeschlossen werden kann.</p>
<p>Rechtsgrundlage ist Art. 6 Abs. 1 lit. f DSGVO (einheitliche Darstellung und leichte Auffindbarkeit unseres Standorts). Weitere Informationen finden Sie in der Datenschutzerklärung von Google unter <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">policies.google.com/privacy</a>.</p>
<h3>Content Delivery Networks</h3>
<p>Für Symbole und Anzeigefunktionen laden wir Dateien von cdnjs.cloudflare.com (Cloudflare, Inc.), cdn.jsdelivr.net und unpkg.com. Auch hierbei wird Ihre IP-Adresse an den jeweiligen Anbieter übertragen. Rechtsgrundlage ist Art. 6 Abs. 1 lit. f DSGVO.</p>
<h3>WhatsApp</h3>
<p>Auf unserer Website finden Sie Verweise zu WhatsApp. Eine Datenübertragung an WhatsApp Ireland Limited findet erst statt, wenn Sie einen solchen Verweis aktiv anklicken. Für die anschließende Kommunikation gelten die Datenschutzbestimmungen von WhatsApp.</p>

<h2>9. Ihre Rechte</h2>
<p>Ihnen stehen gegenüber uns folgende Rechte hinsichtlich Ihrer personenbezogenen Daten zu:</p>
<ul>
<li>Recht auf Auskunft (Art. 15 DSGVO)</li>
<li>Recht auf Berichtigung (Art. 16 DSGVO)</li>
<li>Recht auf Löschung (Art. 17 DSGVO)</li>
<li>Recht auf Einschränkung der Verarbeitung (Art. 18 DSGVO)</li>
<li>Recht auf Datenübertragbarkeit (Art. 20 DSGVO)</li>
<li>Recht auf Widerspruch gegen die Verarbeitung (Art. 21 DSGVO)</li>
<li>Recht auf Widerruf einer erteilten Einwilligung (Art. 7 Abs. 3 DSGVO)</li>
</ul>
<p>Zur Ausübung Ihrer Rechte genügt eine formlose Nachricht an die im Impressum genannten Kontaktdaten.</p>
<p>Ferner haben Sie das Recht, sich bei einer Datenschutz-Aufsichtsbehörde über die Verarbeitung Ihrer personenbezogenen Daten zu beschweren (Art. 77 DSGVO).</p>

<h2>10. Datensicherheit</h2>
<p>Diese Website wird über eine verschlüsselte SSL/TLS-Verbindung ausgeliefert. Sie erkennen dies am Schloss-Symbol in Ihrem Browser und an der Adresse, die mit „https://" beginnt. Wir treffen darüber hinaus technische und organisatorische Maßnahmen, um Ihre Daten gegen Verlust und unberechtigten Zugriff zu schützen.</p>

<h2>11. Änderungen dieser Datenschutzerklärung</h2>
<p>Wir passen diese Datenschutzerklärung an, sobald Änderungen unserer Leistungen oder der Rechtslage dies erforderlich machen. Es gilt jeweils die auf dieser Seite veröffentlichte Fassung.</p>', 'legal', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('legal_datenschutz_updated_at', '18.09.2026', 'legal', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('legal_agb', '<p>Die nachfolgenden Bedingungen gelten für alle Safaris und Touren, die Sie bei Safari Mit Harry buchen. Bitte lesen Sie sie vor Ihrer Buchung aufmerksam durch.</p>

<h2>1. Vertragspartner und Geltungsbereich</h2>
<p>Vertragspartner ist der im <a href="/impressum">Impressum</a> genannte Anbieter. Diese Bedingungen gelten für alle von uns veranstalteten Safaris auf dem tansanischen Festland sowie für private Touren auf Sansibar.</p>

<h2>2. Zustandekommen des Vertrages</h2>
<p>Ihre Anfrage über unsere Website, per E-Mail oder per WhatsApp ist unverbindlich und stellt noch keine Buchung dar. Auf Ihre Anfrage hin erstellen wir Ihnen ein individuelles Angebot mit Leistungsbeschreibung und Gesamtpreis.</p>
<p>Der Vertrag kommt zustande, wenn Sie dieses Angebot in Textform annehmen und wir Ihnen eine schriftliche Buchungsbestätigung übersenden. Maßgeblich für den Leistungsumfang ist ausschließlich die Buchungsbestätigung.</p>

<h2>3. Leistungen</h2>
<p>Welche Leistungen im Preis enthalten sind und welche nicht, ist auf der jeweiligen Tourseite unter „Inklusive" und „Nicht inbegriffen" sowie in Ihrer Buchungsbestätigung aufgeführt. Leistungen, die dort nicht ausdrücklich als enthalten genannt sind, sind nicht Bestandteil des Vertrages.</p>
<p>Sofern für eine Tour eine Guide-Sprache angegeben ist, gilt diese als vereinbart. Ist keine Sprache angegeben, stimmen wir sie vor Vertragsschluss mit Ihnen ab.</p>

<h2>4. Preise und Zahlung</h2>
<p>Alle Preise verstehen sich pro Person in Euro, sofern nicht anders angegeben.</p>
<p>Für die Zahlung stehen Ihnen zwei Möglichkeiten zur Wahl. Welche Variante Sie wünschen, halten wir in der Buchungsbestätigung fest:</p>
<ul>
<li><strong>Variante A – Anzahlung vorab:</strong> Sie zahlen 30 % des Reisepreises im Voraus. Den Restbetrag begleichen Sie bei Ihrer Ankunft vor Reisebeginn.</li>
<li><strong>Variante B – vollständige Zahlung bei Ankunft:</strong> Sie zahlen den gesamten Reisepreis bei Ihrer Ankunft vor Reisebeginn.</li>
</ul>
<p>Bitte beachten Sie: Für einzelne Leistungen – insbesondere Inlandsflüge, Ballonfahrten und bestimmte Lodges in der Hochsaison – verlangen die Anbieter eine verbindliche Vorauszahlung. Ist eine solche Leistung Teil Ihrer Reise, weisen wir Sie vor Vertragsschluss darauf hin und stimmen die Anzahlung mit Ihnen ab.</p>
<p>Die möglichen Zahlungswege teilen wir Ihnen mit der Buchungsbestätigung mit. Anfallende Überweisungs- und Bankgebühren trägt der Kunde. Wird eine vereinbarte Zahlung nicht geleistet, sind wir berechtigt, nach Mahnung und angemessener Nachfrist vom Vertrag zurückzutreten und Stornokosten nach Ziffer 6 zu berechnen.</p>

<h2>5. Änderungen durch den Kunden</h2>
<p>Umbuchungswünsche (z. B. Reisetermin, Unterkunft, Teilnehmerzahl) versuchen wir nach Möglichkeit zu berücksichtigen. Mehrkosten, die durch eine Umbuchung entstehen – etwa bereits bezahlte und nicht erstattungsfähige Leistungen –, gehen zu Ihren Lasten. Besteht der Umbuchungswunsch faktisch in einer Absage der ursprünglichen Reise, gelten die Stornobedingungen nach Ziffer 6.</p>

<h2>6. Rücktritt durch den Kunden</h2>
<p>Sie können vor Reisebeginn jederzeit zurücktreten. Maßgeblich ist der Zugang Ihrer Rücktrittserklärung in Textform bei uns. Es gelten die in unseren <a href="/widerrufsbelehrung">Stornierungsbedingungen</a> aufgeführten Staffelsätze.</p>

<h2>7. Änderungen und Rücktritt durch den Veranstalter</h2>
<p>Notwendige Änderungen einzelner Leistungen, die nach Vertragsschluss erforderlich werden und die den Gesamtzuschnitt der Reise nicht wesentlich verändern, bleiben vorbehalten. Dies betrifft insbesondere:</p>
<ul>
<li>den Wechsel auf eine gleichwertige Unterkunft, wenn die gebuchte Lodge kurzfristig nicht verfügbar ist,</li>
<li>Anpassungen der Routenführung aufgrund von Witterung, Straßenzuständen oder Auflagen der Nationalparkbehörden,</li>
<li>Änderungen bei Wildbeobachtungen, da es sich um freilebende Tiere handelt.</li>
</ul>
<p>Über erhebliche Änderungen informieren wir Sie unverzüglich. Wir können den Vertrag kündigen, wenn die Durchführung der Reise durch höhere Gewalt – etwa Naturereignisse, Epidemien, behördliche Anordnungen oder Unruhen – erheblich erschwert, gefährdet oder beeinträchtigt wird. In diesem Fall erstatten wir bereits gezahlte Beträge abzüglich nachweislich angefallener und nicht erstattungsfähiger Kosten.</p>

<h2>8. Mitwirkungspflichten des Kunden</h2>
<p>Für die Einhaltung der Einreisebestimmungen sind Sie selbst verantwortlich. Bitte stellen Sie rechtzeitig sicher:</p>
<ul>
<li>Ihr Reisepass ist bei Einreise noch mindestens sechs Monate gültig und enthält ausreichend freie Seiten.</li>
<li>Ein gültiges Visum für Tansania liegt vor. Wir weisen Sie gerne auf die derzeit üblichen Verfahren hin; verbindliche Auskünfte erteilen ausschließlich die zuständigen Behörden.</li>
<li>Erforderliche oder empfohlene Impfungen und Gesundheitsvorsorge sind mit einem Arzt oder Tropeninstitut abgeklärt.</li>
<li>Uns mitgeteilte Namen stimmen exakt mit den Angaben im Reisepass überein. Kosten durch fehlerhafte Angaben – insbesondere bei Flugtickets – gehen zu Ihren Lasten.</li>
</ul>
<p>Bitte teilen Sie uns gesundheitliche Einschränkungen, Allergien oder besondere Ernährungswünsche rechtzeitig vor Reisebeginn mit, damit wir sie berücksichtigen können.</p>

<h2>9. Versicherungen</h2>
<p>Im Reisepreis sind keine Versicherungen enthalten. Wir empfehlen dringend den Abschluss einer Auslandskrankenversicherung mit Rücktransport sowie einer Reiserücktritts- und Reiseabbruchversicherung.</p>

<h2>10. Haftung</h2>
<p>Wir haften für die gewissenhafte Vorbereitung und ordnungsgemäße Durchführung der von uns vertraglich zugesagten Leistungen sowie für die sorgfältige Auswahl unserer Leistungsträger.</p>
<p>Für Schäden, die weder Körperschäden noch Schäden aus der Verletzung wesentlicher Vertragspflichten sind, haften wir nur bei Vorsatz und grober Fahrlässigkeit. Eine Haftung für Leistungen, die lediglich vermittelt und in der Buchungsbestätigung ausdrücklich als Fremdleistung gekennzeichnet sind, ist ausgeschlossen.</p>
<p>Eine Safari führt in Gebiete mit freilebenden Wildtieren. Den Anweisungen Ihres Guides ist aus Sicherheitsgründen unbedingt Folge zu leisten. Für Schäden, die durch Nichtbeachtung dieser Anweisungen entstehen, können wir nicht einstehen. Für mitgeführte Wertgegenstände haften wir nicht.</p>

<h2>11. Beanstandungen vor Ort</h2>
<p>Sollte eine Leistung nicht vertragsgemäß erbracht werden, teilen Sie dies bitte umgehend Ihrem Guide oder uns mit. Nur so können wir vor Ort Abhilfe schaffen. Unterbleibt eine Mitteilung schuldhaft, können später keine Ansprüche daraus abgeleitet werden.</p>

<h2>12. Datenschutz</h2>
<p>Wie wir mit Ihren personenbezogenen Daten umgehen, beschreibt unsere <a href="/datenschutz">Datenschutzerklärung</a>.</p>

<h2>13. Schlussbestimmungen</h2>
<p>Sollte eine Bestimmung dieser Bedingungen unwirksam sein, bleibt die Wirksamkeit der übrigen Bestimmungen unberührt. Mündliche Nebenabreden bedürfen zu ihrer Wirksamkeit der Bestätigung in Textform.</p>', 'legal', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('legal_agb_updated_at', '18.09.2026', 'legal', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('legal_widerruf', '<p>Auf dieser Seite finden Sie unsere verbindlichen Stornierungsbedingungen sowie Hinweise zum gesetzlichen Widerrufsrecht.</p>

<h2>1. Hinweis zum Widerrufsrecht</h2>
<p>Bei Verträgen über Reiseleistungen, die für einen bestimmten Zeitpunkt oder Zeitraum erbracht werden, besteht nach § 312g Abs. 2 Nr. 9 BGB <strong>kein gesetzliches Widerrufsrecht</strong>. Das gilt auch dann, wenn die Buchung online, per E-Mail oder per WhatsApp erfolgt ist.</p>
<p>Ihre Buchung ist daher ab der Buchungsbestätigung verbindlich. Sie können jedoch jederzeit nach den nachfolgenden Bedingungen zurücktreten.</p>

<h2>2. Rücktritt durch den Kunden</h2>
<p>Ein Rücktritt ist jederzeit vor Reisebeginn möglich. Bitte erklären Sie ihn in Textform – eine E-Mail genügt. Maßgeblich für die Berechnung der Stornogebühr ist der Tag, an dem Ihre Erklärung bei uns eingeht.</p>

<h2>3. Stornogebühren</h2>
<p>Bei Rücktritt berechnen wir folgende Sätze vom Gesamtreisepreis:</p>
<ul>
<li><strong>mehr als 60 Tage vor Reisebeginn:</strong> 10 %</li>
<li><strong>60 bis 30 Tage vor Reisebeginn:</strong> 30 %</li>
<li><strong>29 bis 15 Tage vor Reisebeginn:</strong> 50 %</li>
<li><strong>14 bis 7 Tage vor Reisebeginn:</strong> 75 %</li>
<li><strong>weniger als 7 Tage vor Reisebeginn oder Nichtantritt:</strong> 100 %</li>
</ul>
<p>Diese Sätze ergeben sich daraus, dass wir Lodges, Fahrzeuge, Nationalparkgebühren und gegebenenfalls Inlandsflüge bereits im Voraus verbindlich buchen und bezahlen müssen.</p>
<p>Es steht Ihnen frei nachzuweisen, dass uns durch Ihren Rücktritt kein oder ein wesentlich geringerer Schaden entstanden ist. In diesem Fall berechnen wir nur die tatsächlich angefallenen Kosten.</p>

<h2>4. Nicht erstattungsfähige Leistungen</h2>
<p>Unabhängig vom Zeitpunkt des Rücktritts können bereits ausgestellte Inlandsflugtickets sowie bestimmte Sonderleistungen – etwa Ballonfahrten – von den Anbietern vollständig in Rechnung gestellt werden. Solche Beträge weisen wir Ihnen in der Stornoabrechnung gesondert und nachvollziehbar aus.</p>

<h2>5. Nichtantritt der Reise</h2>
<p>Erscheinen Sie ohne Rücktrittserklärung nicht zum vereinbarten Reisebeginn oder ist die Einreise mangels gültiger Dokumente nicht möglich, wird der gesamte Reisepreis fällig. Nicht in Anspruch genommene Einzelleistungen werden nicht erstattet.</p>

<h2>6. Erstattung</h2>
<p>Haben Sie bereits eine Anzahlung geleistet, erstatten wir Ihnen den Betrag abzüglich der angefallenen Stornogebühr innerhalb von 14 Tagen nach Zugang Ihrer Rücktrittserklärung. Die Erstattung erfolgt auf dem Weg, auf dem die Zahlung eingegangen ist. Anfallende Bankgebühren für die Rücküberweisung trägt der Kunde.</p>
<p>Haben Sie noch keine Zahlung geleistet, weil Sie die Zahlung bei Ankunft gewählt hatten, stellen wir Ihnen die angefallene Stornogebühr in Rechnung. Sie ist innerhalb von 14 Tagen nach Rechnungsstellung zu begleichen.</p>

<h2>7. Umbuchung statt Stornierung</h2>
<p>Sprechen Sie uns vor einer Stornierung gerne an. In vielen Fällen lässt sich eine Reise auf einen späteren Termin verschieben. Ob und zu welchen Konditionen das möglich ist, hängt von den bereits gebuchten Lodges und Flügen ab; wir prüfen das für Sie und teilen Ihnen das Ergebnis vor Ihrer Entscheidung mit.</p>

<h2>8. Rücktritt durch uns</h2>
<p>Müssen wir eine Reise aus Gründen absagen, die Sie nicht zu vertreten haben, erstatten wir Ihnen alle geleisteten Zahlungen vollständig. Weitergehende Ansprüche bestehen nur im Rahmen von Ziffer 10 unserer <a href="/agb">AGB</a>.</p>

<h2>9. Reiserücktrittsversicherung</h2>
<p>Da Stornogebühren mit näher rückendem Reisetermin deutlich steigen, empfehlen wir dringend den Abschluss einer Reiserücktritts- und Reiseabbruchversicherung. Diese schließen Sie bitte direkt nach der Buchung ab; viele Tarife sind nur innerhalb weniger Tage nach Buchung abschließbar.</p>', 'legal', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('legal_widerruf_updated_at', '18.09.2026', 'legal', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');

-- ── 6. Included / Not-included contradictions ─────────────────────────
-- 6a. Tour 13: the Arusha–Zanzibar flight sat in the INCLUDED list while
--     describing itself as 'auf Anfrage buchbar'. Move it to the
--     not-included list as an optional extra.
INSERT INTO tour_exclusions (tour_id, item, item_de, created_at, updated_at)
SELECT i.tour_id,
       'Inlandsflug Arusha–Sansibar – optional gegen Aufpreis zubuchbar',
       'Inlandsflug Arusha–Sansibar – optional gegen Aufpreis zubuchbar',
       datetime('now'), datetime('now')
  FROM tour_inclusions i
 WHERE i.item_de LIKE 'Inlandsflug Arusha–Sansibar inkl. Steuern (auf Anfrage%'
   AND NOT EXISTS (SELECT 1 FROM tour_exclusions x
                    WHERE x.tour_id = i.tour_id
                      AND x.item_de LIKE 'Inlandsflug Arusha–Sansibar – optional%');
DELETE FROM tour_inclusions
 WHERE item_de LIKE 'Inlandsflug Arusha–Sansibar inkl. Steuern (auf Anfrage%';

-- 6b. Tour 13: tighten the remaining flight exclusion so the two entries
--     no longer read as a clash.
UPDATE tour_exclusions
   SET item    = 'Internationale Flüge sowie Inlandsflüge bei An- und Abreise',
       item_de = 'Internationale Flüge sowie Inlandsflüge bei An- und Abreise',
       updated_at = datetime('now')
 WHERE item_de LIKE 'Inlandsflüge bei An-/Abreise (sofern nicht im Angebot%';

-- 6c. Tour 11: state the included flight positively instead of as a
--     double negative ('außer dem genannten Flug').
UPDATE tour_exclusions
   SET item    = 'Weitere Inlandsflüge bei An- und Abreise (der Flug Sansibar–Serengeti ist im Preis enthalten)',
       item_de = 'Weitere Inlandsflüge bei An- und Abreise (der Flug Sansibar–Serengeti ist im Preis enthalten)',
       updated_at = datetime('now')
 WHERE item_de LIKE 'Inlandsflüge bei An-/Abreise (außer dem genannten Flug%';

-- 6d. Two 'Inklusive' entries that described themselves as optional.
UPDATE tour_inclusions
   SET item    = 'Familienfreundliche Unterkünfte (Kinderbetten auf Wunsch, ohne Aufpreis)',
       item_de = 'Familienfreundliche Unterkünfte (Kinderbetten auf Wunsch, ohne Aufpreis)',
       updated_at = datetime('now')
 WHERE item_de LIKE 'Familienfreundliche Unterkünfte mit Kinderbetten auf Anfrage%';
UPDATE tour_inclusions
   SET item    = 'Romantisches Abendessen unter freiem Sternenhimmel (Termin nach Absprache)',
       item_de = 'Romantisches Abendessen unter freiem Sternenhimmel (Termin nach Absprache)',
       updated_at = datetime('now')
 WHERE item_de LIKE 'Romantisches Abendessen unter freiem Sternenhimmel (auf Anfrage%';

COMMIT;

-- ── Verify ────────────────────────────────────────────────────────────
-- SELECT key, value FROM settings WHERE key IN ('google_rating','google_count');
--   expect 4.9 and 61
-- SELECT length(value) FROM settings WHERE key='legal_agb';   -- expect ~7000
-- SELECT COUNT(*) FROM tour_inclusions WHERE item_de LIKE '%auf Anfrage%';
--   expect 0
