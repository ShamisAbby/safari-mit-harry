-- ══════════════════════════════════════════════════════════════════════
-- Safari Mit Harry — SEO update 23.09.2026
--   * 23 tour SEO titles shortened + de-duplicated brand (<= 60 chars)
--   * 4 meta descriptions trimmed to <= 158 chars
--   * unique descriptions for the two listing pages that shared one
-- Idempotent. Matched by tour id, which is stable across environments.
--   sqlite3 database/database.sqlite < ~/seo_2026_09_23.sql
-- ══════════════════════════════════════════════════════════════════════
BEGIN TRANSACTION;

-- Titles are stored WITHOUT the brand; the template appends it exactly once
-- via App\Support\Seo::title(), which is idempotent.
UPDATE tours SET seo_title_de='3 Tage Sansibar & Serengeti Safari', seo_description_de='Erleben Sie 3 unvergessliche Tage in der Serengeti mit Direktflug ab Sansibar. Pirschfahrten, Unterkunft & Mahlzeiten inklusive. Ab USD 2.767 p.P.', updated_at=datetime('now') WHERE id=11;
UPDATE tours SET seo_title_de='3 Tage Tarangire & Ngorongoro Safari', seo_description_de='3-tägige Exklusiv-Safari durch Tarangire Nationalpark und den Ngorongoro-Krater. Preis auf Anfrage – individuelle Angebote für 2 bis 6 Personen.', updated_at=datetime('now') WHERE id=12;
UPDATE tours SET seo_title_de='4 Tage Ngorongoro & Lake Manyara Safari', seo_description_de='4-tägige Safari mit Ngorongoro-Krater, Lake Manyara Nationalpark und Kulturerlebnis in Mto wa Mbu. Individuelle Angebote ab USD 605 p.P.', updated_at=datetime('now') WHERE id=13;
UPDATE tours SET seo_title_de='10 Tage Nordtansania Rundreise-Safari', seo_description_de='10-tägige Rundreise durch Nordtansania: Arusha-Nationalpark, Tarangire, Lake Manyara, Ngorongoro-Krater und Serengeti. Vollpension, professioneller Guide.', updated_at=datetime('now') WHERE id=14;
UPDATE tours SET seo_title_de='6 Tage Camping-Safari Tansania', seo_description_de='6-tägige Camping-Safari durch Nordtansania: Tarangire, Serengeti und Ngorongoro-Krater. Drei ikonische Parks auf einer Route – ab USD 1.467 p.P.', updated_at=datetime('now') WHERE id=15;
UPDATE tours SET seo_title_de='6 Tage Safari Arusha & Ngorongoro', seo_description_de='6-tägige Tansania Safari: Arusha Nationalpark Walk-Safari, Tarangire Elefanten, Ngorongoro-Krater und Kulturerlebnis Mto wa Mbu. Ab USD 1.113 p.P.', updated_at=datetime('now') WHERE id=16;
UPDATE tours SET seo_title_de='10 Tage Flitterwochen-Safari Tansania', seo_description_de='Unvergessliche Flitterwochen-Safari in Tansania mit 4 Tagen Sansibar. Tarangire, Ngorongoro, Serengeti & Heißluftballon ab $3.920.', updated_at=datetime('now') WHERE id=17;
UPDATE tours SET seo_title_de='12 Tage Flitterwochen Tansania & Sansibar', seo_description_de='Romantische 12-Tage-Flitterwochen: 6 Tage Tansania-Safari & 6 Tage Sansibar-Strand. Tarangire, Serengeti, Ngorongoro ab $3.899.', updated_at=datetime('now') WHERE id=18;
UPDATE tours SET seo_title_de='15 Tage Tansania Safari & Usambara', seo_description_de='Entdecken Sie Tansania von seiner unbekannten Seite: Safari, Bergwandern in den Usambara-Bergen und Strandurlaub in Pangani. Ab $3.059.', updated_at=datetime('now') WHERE id=19;
UPDATE tours SET seo_title_de='15 Tage Tansania Safari & Sansibar', seo_description_de='Die komplette Tansania-Erfahrung: Arusha NP, Tarangire, Serengeti, Ngorongoro & 6 Nächte Sansibar-Strand. Ab $4.781 pro Person.', updated_at=datetime('now') WHERE id=20;
UPDATE tours SET seo_title_de='7 Tage Tansania Safari Abenteuer', seo_description_de='Die beste 7-Tage-Safari durch Nordtansania: Tarangire, Serengeti Nord, Ngorongoro & Lake Manyara. Big Five garantiert. Ab $3.413.', updated_at=datetime('now') WHERE id=21;
UPDATE tours SET seo_title_de='7 Tage Familien-Safari Tansania', seo_description_de='Die ideale Familien-Safari in Tansania: Tarangire, Lake Manyara, Ngorongoro & Masai-Dorf. Kinderfreundlich und unvergesslich. Ab $4.575.', updated_at=datetime('now') WHERE id=22;
UPDATE tours SET seo_title_de='7 Tage Tansania Gruppen-Safari', seo_description_de='Günstige 7-Tage-Gruppenrundfahrt: Tarangire, Serengeti & Ngorongoro. Kleine internationale Gruppe, maximale Tiererlebnisse. Ab $2.775.', updated_at=datetime('now') WHERE id=23;
UPDATE tours SET seo_title_de='7 Tage Luxus-Safari mit Ballonfahrt', seo_description_de='Exklusive 7-Tage-Luxussafari durch Tansanias schönste Parks mit Heißluftballon über der Serengeti. Tarangire, Manyara, Serengeti, Ngorongoro. Ab $3.773.', updated_at=datetime('now') WHERE id=24;
UPDATE tours SET seo_title_de='7 Tage Ballonsafari Tansania', seo_description_de='7-Tage-Safari durch 4 Nationalparks mit Heißluftballon über der Serengeti. Tarangire, Manyara, Ngorongoro & Serengeti. Ab $3.773.', updated_at=datetime('now') WHERE id=25;
UPDATE tours SET seo_title_de='8 Tage Große Migration Mara-Fluss', seo_description_de='Zeuge der dramatischen Mara-Fluss-Überquerung der Großen Migration. 8 Tage Serengeti Nord, Tarangire & Ngorongoro. Ab $3.650.', updated_at=datetime('now') WHERE id=26;
UPDATE tours SET seo_title_de='8 Tage Fotografie-Safari Tansania', seo_description_de='Professionelle Fotografie-Safari durch Tansania: 2 Tage Tarangire + 2 Tage Serengeti + Ngorongoro. Maximale Fotoerlebnisse. Ab $3.708.', updated_at=datetime('now') WHERE id=27;
UPDATE tours SET seo_title_de='8 Tage Romantische Paar-Tour Tansania', seo_description_de='Romantische 8-Tage-Safari für Paare: Tarangire, Ngorongoro, Serengeti Ballonfahrt & exklusive Wildlife Villas. Ab $2.938.', updated_at=datetime('now') WHERE id=28;
UPDATE tours SET seo_title_de='8 Tage Kalbungssaison-Safari Serengeti', seo_description_de='Kalbungssaison Jan–März: 500.000 Gnu-Kälber in Ndutu fotografieren. 8 Tage Tarangire, Ndutu & Ngorongoro. Ab $3.491.', updated_at=datetime('now') WHERE id=29;
UPDATE tours SET seo_title_de='9 Tage Hadzabe & Wandersafari Tansania', seo_description_de='Einzigartige 9-Tage-Safari: Begegnung mit den Hadzabe-Jägern am Lake Eyasi, Serengeti & Ngorongoro. Kultur trifft Wildnis. Ab $3.415.', updated_at=datetime('now') WHERE id=30;
UPDATE tours SET seo_title_de='9 Tage Tansania Safari & Lake Victoria', seo_description_de='9-Tage-Safari: Klassische Nordschaltung + Lake Victoria in Mwanza. Tarangire, Ngorongoro, Serengeti & der größte See Afrikas. Ab $3.247.', updated_at=datetime('now') WHERE id=31;
UPDATE tours SET seo_title_de='1-Tages-Safari Mikumi ab Sansibar', seo_description_de='Tagesausflug von Sansibar in den Mikumi-Nationalpark: Löwen, Elefanten & Hippo Pools. Inkl. Flug, Eintritt, Mittagessen und Transfer. Ab 450 € pro Person.', updated_at=datetime('now') WHERE id=32;
UPDATE tours SET seo_title_de='1-Tages-Safari Nyerere ab Sansibar', seo_description_de='Tagesausflug von Sansibar in den Nyerere-Nationalpark (Selous): Elefanten, Löwen & Rufiji-Fluss. Inkl. Flug, Eintritt, Mittagessen und Transfer.', updated_at=datetime('now') WHERE id=33;

-- Unique meta descriptions for the two listing pages.
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('seo_desc_daytrips', 'Tagesausflüge ab Sansibar: Safari im Mikumi- oder Nyerere-Nationalpark, inklusive Flug und privaten Transfers. Persönlich geplant, Beratung auf Deutsch.', 'seo', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('seo_desc_multiday', 'Mehrtägige Safaris in Tansania: Serengeti, Ngorongoro, Tarangire und mehr. Individuell geplant von Harry, auf Sansibar geboren. Beratung auf Deutsch.', 'seo', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');

COMMIT;

-- Verify:
--   SELECT MAX(length(seo_title_de)) FROM tours WHERE is_active=1;   -- expect <= 41
--   SELECT MAX(length(seo_description_de)) FROM tours WHERE is_active=1; -- expect <= 158
