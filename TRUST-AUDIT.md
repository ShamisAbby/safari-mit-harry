# Trust & Accuracy Audit — safarimitharry.com

Worked through the 15 points in the order given. Design, layout and branding are
unchanged; all customer-facing text is still German.

The guiding rule throughout: **where a claim could not be verified, it was
removed or replaced — never re-worded to sound true.** Nothing was invented.

---

## 1. Reviews — corrected to real, verifiable numbers

| Where | Before | Now |
|---|---|---|
| Trust bar (TripAdvisor) | `4.9 · 500+ Bewertungen` | `3,9 · 7 Bewertungen`, linked to the real profile |
| Trust bar (Google) | `4.8 · 300+ Bewertungen` | `5,0 · 6 Bewertungen`, counted live from the database |
| Reviews headline | `Basierend auf 800+ Bewertungen` | `Basierend auf 13 Bewertungen auf Google & TripAdvisor` |

The TripAdvisor figures were read off the live public profile
(*Harry German Tour Guide in Zanzibar*): **3.9 out of 5, 7 reviews**.
The Google figures are counted from the six reviews already imported.

All three numbers now come from one source, so they can no longer contradict
each other or the review cards below them. Setting `tripadvisor_count` to `0`
hides TripAdvisor from the site entirely.

> **Please check:** if your Google profile has more than the 6 imported reviews,
> import the rest under **Admin → Google Reviews** — the counter follows
> automatically.

## 2. Press mentions — removed

`Bekannt aus Der Spiegel, ADAC Reise, GEO Saison, Brigitte Reisen, National
Geographic` has been removed, and the seeded default that produced it is gone
too, so it cannot come back on a fresh install. The strip now renders **only**
when real publications are entered, and is hidden otherwise.

## 3. “Über 500 Gäste jährlich” — removed

Replaced as part of the story rewrite below. No guest numbers appear anywhere on
the site now.

## 4. Harry's story — rewritten with the supplied text

The Über-Uns story now uses your text verbatim: born and raised in Zanzibar,
many years in tourism, German learned through guests, private Zanzibar tours plus
individually planned mainland safaris, closing with *Karibu Tanzania – Karibu
Zanzibar!* and the signature *Harry & Team – Safari Mit Harry*.

The invented origin story (“verliebte sich auf seiner ersten Reise in die
Serengeti…”) is gone from the page **and** from the seeder.

The six **“Was uns wichtig ist”** points replace the old values grid.

## 5. “Führendes Unternehmen” — removed

Replaced everywhere with
„Ein deutschsprachiger Anbieter für individuelle Safaris in Tansania und private
Touren auf Sansibar." The vision text no longer says „der führende … Anbieter …
zu sein".

## 6. Licence / insurance / certification — removed

`Lizenziert & Versichert` and `Zertifizierter Reiseveranstalter` are gone, as is
„Lizenziert, versichert und mit X Jahren Erfahrung". Replaced with a claim that
is simply true: **Lokal vor Ort — Harry ist auf Sansibar geboren und
aufgewachsen.**

> If you do hold a TALA licence or liability insurance, add the details to the
> Impressum (see 13) — that is worth far more than a badge.

## 7. Sustainability — removed

`Nachhaltig & Fair`, „Wir schützen, was wir zeigen" and „unterstützen aktiv
Naturschutzprojekte" are all removed. Replaced with **Individuell geplant** and
**Transparente Angebote**.

## 8. German grammar

- „Kein Sprachbarriere, kein Missverständnis." → **„Keine Sprachbarriere, keine Missverständnisse."**
- Review counts now decline correctly (`1 Bewertung` vs. `7 Bewertungen`).
- Decimals use the German comma: `3,9` not `3.9`.
- An automated scan of every customer-facing template for this class of error and
  for unsupported claims now reports **0 findings**.

## 9. “100 % Deutschsprachig” — replaced, and guide language made explicit

The tile now reads **„Beratung auf Deutsch — Persönliche Planung in Ihrer Sprache"**.

More importantly, guide language is now **modelled per tour** (`guide_language`:
Deutsch / Englisch / Deutsch oder Englisch auf Anfrage) and shown on the tour
hero, in the Tour-Details box, and on every tour card in the listings. A second
field records whether a tour is **private** or a **shared Gruppentour**.

Both fields default to *not set*, and when unset the site says **nothing** —
it never implies a German-speaking guide.

> **Action needed:** set these per tour under **Admin → Tours → Edit**. Until you
> do, no guide language is advertised at all.

## 10. Prices

Prices are read live from the database on every page — nothing is hard-coded, and
the same tour cannot show two different prices. All 23 tours are in EUR and
internally consistent.

Two real problems found:

1. **Every tour has a child price of €0.** The booking form still let a guest add
   children, silently pricing them at €0 and producing a total you could not
   honour. It now states that child prices are quoted on request and are not
   included in the displayed total.
2. **No child age range was defined anywhere.** Added a setting for it
   (**Admin → Settings → Child Pricing**); while empty, the site claims nothing
   about children's ages.

> **Action needed:** I could not verify the 23 adult prices against a source —
> please confirm them against your current rates. The full list is in
> `price-review.csv`. In particular confirm Mikumi (€450) and Nyerere (€480), and
> whether those are shared or private, German- or English-guided.

## 11. “0+” counters — fixed

Root cause: the markup rendered a literal `0` and relied on a JavaScript count-up
to reach the real number. Whenever that script did not run, visitors saw `0+`.

The counters are now printed **server-side as plain text**, so they are correct
in the first painted frame and work with JavaScript disabled:

- **Safari- & Sansibar-Touren** — live count of active tours (23)
- **Jahre Erfahrung** — current year minus the founding year (2017 → 9)
- **Bewertungen** — real total across Google and TripAdvisor (13)

**Zufriedene Gäste** (seeded at 5 000) and **Herkunftsländer** (seeded at 30)
were deleted rather than estimated.

## 12. Social media links

The stored URLs were placeholders, so they are now blank and the icons are
hidden. The block renders only for real URLs, shows the network name beside each
icon, and disappears entirely when none is set.

> **Action needed:** add the official Facebook and Instagram URLs under
> **Admin → Settings**.

## 13. Legal pages — created

Four pages were missing entirely and now exist, linked from the footer:

`/impressum` · `/datenschutz` · `/agb` · `/widerrufsbelehrung`

**No legal text was generated.** Each page is empty and shows a clearly marked
notice („Diese Seite wird derzeit erstellt"), lists exactly what still has to be
supplied, and is excluded from search engines until filled in. A new
**Admin → Legal Pages** screen has a field per page and a badge in the sidebar
counting how many are outstanding.

> **Action needed — this is the highest-risk item.** Selling travel to customers
> in DE/AT/CH without an Impressum, a DSGVO privacy policy and written booking
> conditions carries real legal exposure. Have the AGB and the
> Datenschutzerklärung checked by a German lawyer before publishing.

## 14. Site-wide trust review — other findings

- **A test review was live.** A 5-star review reading *“Testing Review…”* by
  *Shamis* was approved **and** featured, so it appeared publicly and was the
  only thing setting a tour's star rating. Un-published (the row is kept, not
  deleted) and the affected tour's rating recalculated.
- **“Kostenfreie Stornierung”** appeared on the tour and booking pages with no
  conditions attached. Now reads „Stornierung gemäß unseren
  Buchungsbedingungen" and links to the AGB.
- **“Sichere Buchung & Bezahlung”** — no payment is taken online. Now reads
  „Unverbindliche Anfrage – keine Zahlung online", which is what actually happens.
- **„Ihr deutschsprachiger Experte seit 2009"** in the hero contradicted the 2017
  founding year. Replaced.
- **„Mit über 15 Jahren Erfahrung"** removed from the why-us text.
- **Seeders cleaned** so a fresh install cannot reintroduce any of the above.

## 15. Content principle

The site no longer claims to be bigger than it is. What it now leads with —
Harry being born and raised in Zanzibar, planning each trip personally, in German
— is true, checkable, and something competitors cannot copy.

---

## Still outstanding (needs your input)

| # | Item | Where |
|---|---|---|
| 1 | Fill in Impressum, Datenschutz, AGB, Stornierungsbedingungen | Admin → Legal Pages |
| 2 | Official Facebook + Instagram URLs | Admin → Settings |
| 3 | Guide language + private/shared for each of the 23 tours | Admin → Tours → Edit |
| 4 | Confirm all 23 adult prices | `price-review.csv` |
| 5 | Child prices and the child age range | Admin → Tours, Admin → Settings |
| 6 | Import any remaining Google reviews | Admin → Google Reviews |

Two older items also still open:

- `ngorongoro-03.jpeg` carries a competitor's **“LION VIEW TOURS”** sticker and is
  still in the galleries — worth replacing.
- The Mikumi and Nyerere day trips still use stock photography.
