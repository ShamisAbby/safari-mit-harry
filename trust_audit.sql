-- ═══════════════════════════════════════════════════════════════════
-- Safari Mit Harry — trust & accuracy audit: database changes
--
-- Idempotent. Safe to run more than once.
-- Apply on the server with:
--   cd ~/domains/safarimitharry.com/public_html
--   sqlite3 database/database.sqlite < ~/trust_audit.sql
-- ═══════════════════════════════════════════════════════════════════

-- ── STEP 1: new columns (run outside a transaction) ────────────────
-- SQLite has no 'ADD COLUMN IF NOT EXISTS'. On a second run these two
-- lines report 'duplicate column name' and are simply skipped. Every
-- statement after them still applies.
ALTER TABLE tours ADD COLUMN guide_language varchar;
ALTER TABLE tours ADD COLUMN tour_type varchar;

-- ── STEP 2: everything else, atomically ────────────────────────────
BEGIN TRANSACTION;

-- Mark the Laravel migration as applied so `php artisan migrate`
-- does not try to add the columns a second time.
INSERT INTO migrations (migration, batch)
SELECT '2026_09_14_000001_add_guide_language_to_tours_table',
       (SELECT COALESCE(MAX(batch),0)+1 FROM migrations)
 WHERE NOT EXISTS (SELECT 1 FROM migrations
        WHERE migration = '2026_09_14_000001_add_guide_language_to_tours_table');

-- Delete invented figures that were being displayed as fact:
--   stats_clients=5000 guests, stats_countries=30, home_reviews_count='800+',
--   home_reviews_rating='4.9'. Tours/years/reviews are now derived in code.
DELETE FROM settings WHERE key IN (
    'stats_clients', 'stats_countries', 'stats_tours', 'stats_years',
    'home_reviews_count', 'home_reviews_rating');

-- Hide the social icons until the real profile URLs are supplied.
-- The stored values were placeholders that 404'd.
UPDATE settings SET value = NULL, updated_at = datetime('now')
 WHERE key IN ('facebook_url','instagram_url','tiktok_url','youtube_url');

-- Verified review figures, Harry's real story, corrected marketing copy.
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('tripadvisor_url', 'https://www.tripadvisor.com/Attraction_Review-g482884-d32760682-Reviews-Harry_German_Tour_Guide_in_Zanzibar-Zanzibar_Island_Zanzibar_Archipelago.html', 'general', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('tripadvisor_rating', '3.9', 'general', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('tripadvisor_count', '7', 'general', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('company_founded', '2017', 'general', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('home_seen_in', '', 'general', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('about_story_badge', 'Unsere Geschichte', 'about', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('about_story_title', 'Willkommen bei Safari Mit Harry', 'about', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('about_story_p1', 'Mein Name ist Harry. Ich bin auf Sansibar geboren und aufgewachsen und arbeite seit vielen Jahren im Tourismus. Meine Heimat kenne ich nicht nur als Reiseleiter, sondern als jemand, der hier lebt, die Menschen, die Kultur und den Alltag kennt.', 'about', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('about_story_p2', 'Durch meine Arbeit habe ich viele Gäste aus Deutschland, Österreich und der Schweiz kennengelernt. Dabei habe ich nicht nur Deutsch gelernt, sondern auch verstanden, was unseren Gästen bei einer Reise wichtig ist: gute Organisation, ehrliche Beratung, Zuverlässigkeit und persönliche Betreuung.', 'about', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('about_story_p3', 'Mit Safari Mit Harry organisieren wir private Touren auf Sansibar sowie individuell geplante Safaris auf dem tansanischen Festland. Dabei arbeiten wir mit erfahrenen Fahrern, lokalen Partnern und deutschsprachigen Safari-Guides zusammen.', 'about', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('about_story_p4', 'Uns ist wichtig, dass unsere Gäste Tansania nicht nur sehen, sondern auch Land und Leute kennenlernen. Deshalb nehmen wir uns Zeit, beantworten Ihre Fragen und planen unsere Touren möglichst persönlich und flexibel.', 'general', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('about_story_p5', 'Ob Sansibar, Serengeti, Ngorongoro, Tarangire, Nyerere oder andere wunderschöne Orte in Tansania – wir helfen Ihnen gerne dabei, eine Reise zusammenzustellen, die zu Ihren Wünschen passt.', 'general', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('about_story_closing', 'Wir freuen uns darauf, Ihnen unsere Heimat zu zeigen. Karibu Tanzania – Karibu Zanzibar!', 'general', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('about_story_signature', 'Harry & Team – Safari Mit Harry', 'general', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('about_mission_text', 'Wir möchten deutschsprachigen Reisenden Tansania und Sansibar so zeigen, wie wir sie selbst kennen – persönlich geplant, ehrlich beraten und von Menschen begleitet, die hier zu Hause sind.', 'about', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('about_vision_text', 'Ein deutschsprachiger Anbieter für individuelle Safaris in Tansania und private Touren auf Sansibar – mit klaren Angeboten, verlässlicher Organisation und echter Ortskenntnis.', 'about', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('home_intro_title', 'Ihr maßgeschneidertes Tansania-Abenteuer – persönlich geplant auf Deutsch', 'general', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('home_intro_text', 'Safari Mit Harry ist ein deutschsprachiger Anbieter für individuelle Safaris in Tansania und private Touren auf Sansibar. Harry ist auf Sansibar geboren und aufgewachsen – Ihre Reise planen wir persönlich, flexibel und in Ihrer Sprache.', 'general', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('home_hero_eyebrow', 'Individuelle Safaris in Tansania & private Touren auf Sansibar', 'general', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');

INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('home_why_text', 'Wir planen Ihre Reise persönlich und auf Deutsch. Harry ist auf Sansibar geboren und aufgewachsen – wir kennen Land, Leute und Kultur aus erster Hand und arbeiten mit erfahrenen lokalen Fahrern und Guides zusammen.', 'general', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');

INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('seo_description', 'Individuelle Safaris in Tansania und private Touren auf Sansibar – persönlich geplant und auf Deutsch beraten. Harry ist auf Sansibar geboren und aufgewachsen.', 'general', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO UPDATE SET value = excluded.value, updated_at = datetime('now');

-- Legal pages: create the keys empty. An empty value makes the public
-- page render its 'wird derzeit erstellt' notice and stay noindexed.
-- Fill them in via Admin → Legal Pages. Never auto-generate these.
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('legal_impressum', '', 'legal', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO NOTHING;
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('legal_datenschutz', '', 'legal', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO NOTHING;
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('legal_agb', '', 'legal', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO NOTHING;
INSERT INTO settings (key, value, "group", created_at, updated_at)
     VALUES ('legal_widerruf', '', 'legal', datetime('now'), datetime('now'))
  ON CONFLICT(key) DO NOTHING;

COMMIT;

-- ── Verify ─────────────────────────────────────────────────────────
-- SELECT key, value FROM settings WHERE key LIKE 'tripadvisor%';
--   expect: 3.9 / 7 / the TripAdvisor profile URL
-- SELECT COUNT(*) FROM google_reviews WHERE is_visible = 1;
--   expect: 6   → homepage then shows 13 reviews in total

-- ── STEP 3: un-publish the placeholder test review ───────────────────
-- A 5-star review reading "Testing Review..." was approved AND featured,
-- so it appeared publicly and inflated tour 11's star rating. The row is
-- kept (not deleted) but is no longer shown or counted.
BEGIN TRANSACTION;
UPDATE reviews
   SET is_approved = 0, is_featured = 0, updated_at = datetime('now')
 WHERE content LIKE 'Testing Review%';

UPDATE tours SET
  rating = COALESCE((SELECT AVG(rating) FROM reviews
                      WHERE tour_id = tours.id AND is_approved = 1), 0),
  review_count = (SELECT COUNT(*) FROM reviews
                   WHERE tour_id = tours.id AND is_approved = 1);
COMMIT;
