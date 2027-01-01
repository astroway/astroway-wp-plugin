=== AstroWay – Astrology, Birth Chart & Horoscope Widgets ===
Contributors: astrowayteam
Tags: astrology, horoscope, human design, natal chart, tarot
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 3.0.6
License: MIT
License URI: https://opensource.org/licenses/MIT

Horoscope, birth chart, Vedic, moon and tarot cards printed as real text in your theme. Most need no sign-up; 680 more run on a free key.

== Description ==

Paste one shortcode into a page and the horoscope is on it: real text, in your theme's own fonts and colours, inside the HTML that search engines read. No frame, no JavaScript, no account, no API key, no credit card.

= Three steps to the first widget =

1. Install and activate. There is nothing to configure and nothing to sign up for.
2. Paste this into any post or page: `[astroway_daily_horoscope sign="leo"]`
3. Open the page. The reading is there, styled like the rest of your content.

The moon phase takes no parameters at all, `[astroway_moon_phase]`. A birth chart takes a date, a time and a place:

`[astroway_natal date="1990-05-15" time="14:30" lat="50.45" lon="30.52" tz="Europe/Kyiv"]`

AstroWay → Shortcodes in your admin lists every shortcode with its parameters and a copy button, next to a city search that fills in coordinates and timezone for you. Every one of them is a Gutenberg block as well: type `/astroway` in the editor and the preview shows the finished card, not a placeholder.

= What needs a key =

* **Nothing at all:** daily, weekly and monthly horoscopes, moon phase, Tarot card of the day, planet of the day, the natal chart with its reading, the mini chart, the Human Design bodygraph, the moon sign, the rising sign, synastry, the four sky cards (Mercury retrograde, all retrogrades, void of course Moon, planetary hours), the yearly horoscope, sign compatibility, the sign compatibility matrix, the tarot spreads of the day, the Chinese animal and the birth-data calculators. On first use the plugin asks api.astroway.info for a key of the site's own, proving it owns its address; there is nothing to sign up for. The site gets 300 readings an hour, and each answer is cached until the data changes.
* **A free key, no card:** 10,000 credits a month. It adds the 680 generated shortcodes. Most calls cost 10 credits.
* **A paid plan, from $5 a month:** more credits and a higher rate limit for busy sites. The daily transit alert email needs the Pro plan.

= What renders into the page =

Your own server renders the cards directly into the page. Among them: daily, weekly and monthly horoscopes, moon phase, Tarot card of the day (Rider-Waite deck), the tarot spreads of the day, planet of the day, the natal chart, the mini chart, the Human Design bodygraph, the moon sign, the rising sign, the synastry between two charts, the sign compatibility matrix, the kundli with its North or South Indian chart, the panchang and the moon calendar. Their text is part of your HTML, so search engines index it, screen readers announce it, and it inherits your theme's fonts and colours instead of sitting in a frame that ignores them. The natal chart's wheel, its aspect grid and its element matrix, the Human Design bodygraph and the tarot cards are drawn into the page as well, in the same colours as the text around them. Each answer is cached until the underlying data actually changes, so a page carrying all twelve signs spends twelve requests a day rather than twelve an hour. This runs on the anonymous per-site allowance of 300 requests an hour, with no key and no account.

= Horoscope pages in one click =

AstroWay → Horoscope pages creates a horoscope hub and a page for each of the twelve signs, built from the plugin's own blocks: today, this week, this month and this year, as tabs or one after another. They are ordinary pages afterwards; edit them, move them or delete them. Running it again only adds the pages that are missing, and it can leave them as drafts for you to look over first.

= The cards =

* **Horoscopes:** daily, weekly, monthly and yearly, by sign, and a page for each sign in one click.
* **Natal chart:** the wheel, aspects and a reading of each planet, with an optional transits tab; plus the mini chart, moon sign and rising sign.
* **Two people:** synastry on a bi-wheel with six spheres of compatibility, sign compatibility and the compatibility matrix.
* **Returns:** the solar return, the lunar return and the Davison chart.
* **The sky now:** Mercury retrograde, all retrogrades, the void of course Moon and planetary hours.
* **The Moon:** today's phase and a month calendar with phases and void periods.
* **Tarot:** a card of the day, the three-card spread and the Celtic Cross.
* **Vedic and Chinese:** the kundli, the panchang and the Chinese animal of a birth year.
* **Human Design:** the bodygraph.
* **For visitors:** leave the date out and a card asks for it, with a city search.
* **Layout:** the Astrology Section block sets one sign for every block inside and can show them as tabs.
* **Alerts:** an email on the days a planet stations or the Moon goes void (Pro plan).

How each card works and what it takes is in the FAQ below; AstroWay → Shortcodes lists every parameter.

= 680 more, for when you need them =

Forty-one cards are hand-built, and all but a few run on the site's own key. Behind them the plugin also carries a shortcode and a block for 680 more endpoints: Vedic charts and dashas, four kinds of numerology, three tarot decks, BaZi, Zi Wei Dou Shu, Human Design, geomancy, runes, Mayan calendars, astrocartography, horary, and the Hellenistic traditions. AstroWay → Shortcodes lists them by family with a copy button on each. They are generated from the API specification rather than written one by one, so when the API gains an endpoint the plugin gains a shortcode. These need an API key (see "What needs a key" above).

Under the hood the widgets are powered by api.astroway.info, with 700+ endpoints covering Western, Vedic, Hellenistic, Chinese and Mayan astrology, Tarot (Rider-Waite, Marseille, Lenormand), Numerology (Pythagorean, Chaldean, Kabbalistic, Tamil), Human Design and AI horoscopes.

= Try it before you install =

The same calculations run as free web tools, with no install and no account: a [birth chart](https://app.astroway.info/en/tools/natal) and a [synastry comparison](https://app.astroway.info/en/tools/synastry). Useful for seeing what a widget will output before you put a shortcode on a page.

== Installation ==

1. Upload the plugin via Plugins → Add New, or unzip into `/wp-content/plugins/`, then activate it through the Plugins menu.
2. Paste a shortcode into any post or page: `[astroway_daily_horoscope sign="leo"]`, or type `/astroway` in the block editor.
3. Open the page. Nothing else is required: no account, no API key, no configuration.

Optional: AstroWay → Getting started, to paste a key from api.astroway.info. Every widget works without one; a key is what you use when you call the API yourself.

== Frequently Asked Questions ==

= Is AstroWay free? Are there any hidden costs? =

Yes. The plugin is free and open source, and the core widgets work with no account, no API key, and no credit card. The cards your server renders into the page draw on the site's own key, 300 readings an hour, which the plugin asks for by itself (a synastry, being two charts and the grid between them, counts as three of those), and caching keeps normal traffic far below it. Widgets that still load in a frame use the visitor's own allowance of 30 requests an hour per IP. A free API key (still no card) gives you 10,000 credits a month against api.astroway.info, and most calls cost 10 credits; that is what the 680 generated shortcodes spend. Paid plans raise that further. The daily transit alert email is the only feature here that asks for a paid plan.

= How do I add a horoscope or birth chart to WordPress? =

Drop a shortcode into any page or post, for example `[astroway_natal date="1990-05-15" time="14:30" lat="50.45" lon="30.52"]` for a natal (birth) chart, or `[astroway_daily_horoscope sign="leo"]` for a daily horoscope. Each of them is a Gutenberg block as well: type `/astroway` in the editor and pick one. AstroWay → Shortcodes lists every shortcode with its parameters, a copy button and a search box.

= Does it work with Elementor, Beaver Builder or Divi? =

Yes. Every AstroWay widget is also an Elementor widget, a Beaver Builder module and a WPBakery element, with the same fields as its block; you no longer need the separate AstroWay for Elementor addon. Shortcodes in Elementor and Beaver Builder were checked with block and classic themes: the card renders, and its stylesheet loads in the page head. WPBakery was not, and neither were Divi, Bricks and Oxygen, which render the shortcodes through their own text or shortcode module; tell us on the support forum if something looks off.

= Can I see a chart without installing the plugin? =

Yes. The same calculations run as free web tools with no install and no account: a [birth chart](https://app.astroway.info/en/tools/natal). Handy for checking the output before you add a shortcode, or for a one-off chart you do not need on the site.

= Do I need an API key? =

No. The plugin works without a key. On first use it asks api.astroway.info for a key of the site's own, proving it owns its address, and page-rendered widgets run on that: 300 readings an hour. Until it has one, or if your host blocks the check, they run on the anonymous per-site allowance of 300 requests an hour, and widgets that fall back to a frame run on the visitor's own 30 requests an hour per IP, which is enough for an ordinary site. If you do save a key, your server offers it when it fetches a widget, so those calls are counted against your plan instead of the shared anonymous allowance. Frames never carry it: that request is made by the visitor's browser. Get a free key at api.astroway.info.

= How do I connect my AstroWay account? =

AstroWay → Getting started → "Connect your AstroWay account". You sign in on api.astroway.info, pick one of your keys or create one for this site, and land back on the same page with the key saved. There is nothing to copy. The button shows once the site has its own site key; until then, or if you prefer, paste a key into the field below it. To disconnect, remove the key on the same page: the plugin goes back to asking for a site key of its own.

= Will the widgets show up in Google? =

The page-rendered cards, yes. Your server fetches the text and prints it into the page before the browser ever sees it, so a crawler reads it as ordinary page content and it counts toward the page. Widgets that fall back to an embedded frame do not: a frame is a separate document at another address, and a search engine credits what it finds there to that document, not to your page. AstroWay → Settings → Render mode shows which mode is in use, and you can force frames everywhere if you prefer the old behaviour.

= What data is sent to api.astroway.info? =

Birth data (date, time, coordinates) for chart calculation. The city name goes to app.astroway.info, which finds the coordinates. What is kept on your site is listed under Privacy.

= Can I use this on multiple sites? =

Yes for the free anonymous tier. Paid API keys are bound to a single domain by default; you can change the bound domain self-service from the API dashboard at api.astroway.info/dashboard.

= Is my visitors' data stored anywhere? =

No personal data is stored on api.astroway.info. Birth data (date, time, city, lat/lon) is processed in-memory for chart calculation and the result is returned. The plugin caches results locally on your WordPress site (WP transients) to reduce repeat API calls; the cache contains chart output only, no PII beyond what was submitted via shortcode arguments.

= How do the Vedic kundli and panchang cards work? =

`[astroway_kundli]` draws the chart the way Indian astrologers read it, North Indian by default or South Indian with `chart="south"`, in your theme's colours, above the grahas, the dasha running now and the yogas. `[astroway_panchang lat="28.61" lon="77.21"]` prints the five limbs of the day, tithi, vara, nakshatra, yoga and karana, each with the time it ends, the sunrise, sunset, moonrise and moonset, and the timed windows: Abhijit muhurta, Rahu kaal, Yamaganda and Gulika kaal. Both run on the site's own key.

= What does the moon calendar show? =

`[astroway_moon_calendar]` is a month of the Moon: a calendar grid with the sign the Moon is in each day and the phases marked, then the exact times of the phases and of every void-of-course period, on your site's clock. `month="2027-01"` shows any other month. It replaces the moon-phase plugins that stopped being updated years ago, and the moon phase card is still there for today.

= How do the retrograde, void of course and planetary hours cards work? =

Four cards answer the questions people search for rather than calculate: is Mercury retrograde, what else is retrograde, is the Moon void of course, and which planetary hour is it. `[astroway_mercury_retrograde]` prints yes or no, the dates of the retrograde it is in or heading for, and how many days are left. `[astroway_retrogrades]` does the same for all eight planets that station, as one table. `[astroway_moon_voc]` lists the void windows with their last aspect and next sign. `[astroway_planetary_hours latitude="50.45" longitude="30.52"]` prints the twenty-four hours of the day with the one you are in marked. Station and window times are printed on your site's clock, not in UTC, which matters more often than it sounds: Saturn turns direct at 23:31 UTC on 10 December, and that is the 11th anywhere east of Greenwich. They run on the site's own key, which the plugin asks for by itself.

= Can visitors calculate their own chart? =

Leave the date out and a card asks for it. `[astroway_natal]`, `[astroway_moon_sign]` and `[astroway_rising_sign]` with no birth date show a short form, and `[astroway_synastry]` with no dates asks for two people: date, time, and the city, found by name with its coordinates and time zone. The answer is drawn on the same page by your server, so the form works without JavaScript. Without a birth time the natal chart leaves out houses and the Ascendant rather than guessing noon, the moon sign names both signs on a day the Moon changed sign, and the rising sign says plainly that it needs the time. The plugin does not keep the birth data a visitor types: the answer is not cached and the page is sent no-store and noindex.

= Where do the natal chart readings come from? =

Under the chart, each planet in its sign has its reading: edited texts from AstroWay's own astrologer, in the site's language, one row per planet. Planet in house and the aspects follow as they are written, and a row simply does not appear until its text exists.

= What do the yearly horoscope, compatibility and Chinese zodiac cards show? =

Three cards read the signs themselves. The yearly horoscope, `[astroway_yearly_horoscope sign="leo"]`, prints the year ahead. `[astroway_zodiac_compatibility sign1="leo" sign2="aquarius"]` prints how two signs read together, as prose rather than as a percentage: the API returns no score, and a number with no calculation behind it is worse than no number. `[astroway_compatibility_matrix]` draws every pair of signs as a grid of their classical relations, trine, square, opposition and the rest, coloured by whether they are harmonious or challenging; with `sign="leo"` it lists one sign against the other eleven, each with what the relation means. It is a relation of signs, not a score, and says so. `[astroway_chinese_zodiac date="1990-05-15"]` prints the animal of a birth year as its branch character in the colour of the year's element, with its polarity, its pillar of stem and branch, and a reading of the animal and of the element.

= How do the tarot card and spreads work? =

`[astroway_tarot_card]` draws one card a day with its reading. `[astroway_tarot_spread]` lays out three cards, past, present and future, and `[astroway_tarot_spread spread="celtic-cross"]` the ten cards of the Celtic Cross, each read in its position. Every site draws its own spread once a day, and the cards read in the language of the page. With `reveal="click"` the cards lie face down until the visitor turns them, and `reading="1"` reads the whole spread once the last card is open: a summary, advice and each position. Without an API key, the three-card spread with `reading="1"` shows the API's own spread of the day, the same three cards on every site, with its reading, made once a day per language and free; a fresh draw from the button then comes without a reading, and the Celtic Cross is not read. With an API key the site's own spread is read: each new reading costs 100 credits and is kept for a day, so the spread of the day is read once for everyone, and at most three new readings are made a day, one at a time (filter `astroway_tarot_readings_per_day`). A reading the API returns for other cards than the ones drawn is not shown, and those cards are not asked about again for an hour.

= How do synastry, returns, the Davison chart and transits work? =

Returns and the Davison chart are cast the same way and read like a natal chart. `[astroway_solar_return date="1990-05-15" time="14:30" lat="50.45" lon="30.52"]` draws the chart of the moment the Sun comes back to its birth position, for the year in force by default or the one given in `year`, with `return_lat` and `return_lon` for the place you spend the birthday in. `[astroway_lunar_return]` does the same for the Moon's next return after a date, and `[astroway_davison]` casts one chart for a couple at the midpoint between their two births in time and place. Without a date each asks the visitor. They run on the site's own key; with an API key saved instead, each new chart costs 50 credits and is cached for a month. A visitor's calculation never spends your credits, so a site connected to an AstroWay account, which has no site key, does not show visitors these three forms.

The synastry card, `[astroway_synastry name_a="Olena" date_a="1990-05-15" time_a="14:30" name_b="Marc" date_b="1988-11-02" time_b="09:15"]`, prints the compatibility score in a ring with the word the API puts on it, the same score split into six spheres as bars (identity, emotions, communication, love, passion, commitment; a sphere no aspect touches says so rather than showing a middling bar), the Sun, Moon and Ascendant of each person, and both charts on one bi-wheel: the first inside with its houses, the second on the outer ring, and the aspects between them as lines. Every aspect names whose planet is whose, because "Moon conjunct Mercury" says nothing until you know whose Moon, and says in a line what that kind of contact does between two people. The six closest are listed and the whole grid, points included, is one tab away. An unknown birth time is declared unknown rather than guessed at noon, which could invent an aspect that is not there. The names never leave your server. No key needed; one counts as three requests of the hourly allowance and is cached for a month.

Add `transits="today"` to a natal chart, or a date such as `transits="2026-10-01"`, and it gains a Transits tab: the birth chart inside, the sky of that day on the outer ring, and the transits within three degrees listed tightest first.

= How do tabs work without JavaScript? =

Put several AstroWay blocks inside an Astrology Section and set its layout to Tabs. Your server still renders every card, one after another, and a 3 KB script folds that stack into a proper tab strip with arrow-key navigation. Turn JavaScript off and the page is the stack it always was, with every word still in the HTML: nothing is fetched in the browser and nothing is hidden from a crawler. Tab labels drop the words they all share, so four horoscopes for one sign read "today", "the week", "the month" and "the year".

= How do daily transit alerts work? =

Turn on daily transit alerts under AstroWay → Settings and your site emails you on the days a planet stations or the Moon goes void of course, with the current retrogrades and the moon phase for context. Nothing is sent on the quiet days, which is the point: a message every morning is a newsletter, and this is an alert. Pick the hour on your own clock and who it goes to. Part of the Pro plan.

= How do I set one sign for a whole section? =

The Astrology Section block sets a zodiac sign once and every AstroWay block inside it follows: four horoscopes on a sign's landing page, and the sign is written in one place rather than four. A block that has its own sign keeps it.

= When does a widget load in a frame? =

Widgets that have no page-side template yet, and any widget whose data cannot be fetched at that moment, fall back to an embedded frame loaded by the visitor's own browser (30 requests/hour per visitor IP). Most of the hand-built cards need no key of any kind, and that is where most sites stop; progressions, harmonics, fixed stars and the reading of a visitor's own tarot spread ask for one. The generated shortcodes behind them need one: a free key gives 10,000 credits a month, most calls cost 10, and paid plans raise the limits further. The daily transit alert email is the only thing in the plugin that asks for a paid plan.

= How do I report a bug or request a feature? =

Ask on the [support forum](https://wordpress.org/support/plugin/astroway/); code changes are welcome at https://github.com/astroway/astroway-wp-plugin/issues. For API or billing questions: contact support via your dashboard at api.astroway.info/dashboard.

== Screenshots ==

1. A birth chart drawn into the page: the wheel with houses, angles and aspects, the Sun, Moon and Ascendant above it, and the balance of elements and modes below. All of it is text and SVG in your HTML, in your theme's colours.
2. The daily horoscope with the sign's medallion, all twelve signs one tap away, today, the week and the month as tabs, and arrows to the day before and after.
3. The moon phase with its illumination, the moon sign and rising sign calculated from a birth date, and the planet of the day, in two columns of a page.
4. The sky right now: which planets are retrograde and until when, whether Mercury is, and the void of course Moon with its next windows.
5. One card in the three looks: Instrument, Night and Theme colours. Pick one in Settings or per shortcode with `look=`.
6. The same cards on a dark theme. Nothing was configured: they take the colour of the text around them.
7. A calculator for visitors: a moon sign or rising sign shortcode without a date asks for the birth data, and the answer is drawn on the same page.

== External services ==

This plugin connects to **api.astroway.info**, the AstroWay Calculation API operated by the AstroWay Team, to render astrology widgets and tarot readings, and to **app.astroway.info**, operated by the same team, to find a city's coordinates for the birth data forms. Apart from the site key request described below, no external request is made until a widget is rendered on a page where one of the plugin's shortcodes or Gutenberg blocks is used.

**What is sent:**

* When a widget your server renders into the page is refreshed (daily, weekly and monthly horoscope, moon phase, daily tarot, tarot spreads, planet of the day, natal chart, Human Design bodygraph, moon sign, rising sign, synastry): the parameters provided in the shortcode (zodiac sign, or date, time, latitude and longitude) plus your site's own address, sent so the request is counted against your site's allowance. Synastry gets each person's chart with the pair, or asks for it on its own when the API does not send it, and a natal chart with `transits` for the planets at noon UTC on that day. The sign compatibility matrix asks for the table of sign pairs, which carries nothing about anyone. A tarot spread of the day sends a number made from your site's address and the date, so each site draws its own spread once a day. The Chinese animal card also asks for the texts on the twelve animals and five elements in the page's language, which carry nothing about anyone either. Names given to the synastry widget are not among them: they head the table on your page and go no further. The Solar Return, Lunar Return and Davison cards send the birth data given (date, time, latitude and longitude), the year or the date the return is searched from, and the place it is cast for when that is not the place of birth. The kundli, Sade Sati, doshas and gemstones cards send the birth date, time, latitude, longitude and time offset given, the kundli matching card both people's, the choghadiya and panchang cards the date, latitude, longitude and time offset of their place, the moon calendar the month, and the numerology card the name and birth date given, both with the page language. Draw again under a tarot spread sends a random number and nothing else. The request is made by your server, not by the visitor's browser, so **the visitor's IP address is not sent at all**, and it is only made when the cached answer has expired.
* When a widget falls back to an embedded frame (panchang, transit, kundli and numerology on a site with no key, the Marseille and Lenormand tarot decks, and any widget whose data could not be fetched): the visitor's browser loads that frame directly from api.astroway.info, so the parameters in the shortcode and the visitor's IP address reach the service, the latter for anonymous rate-limiting. Nothing about that visitor passes through your server.
* When a visitor sends a birth data form (natal chart, Human Design, compatibility, moon sign, rising sign, Solar Return, Lunar Return, Davison chart, kundli matching, Sade Sati, doshas, gemstones): the date, time and coordinates they entered go to api.astroway.info, and the city name they typed goes to app.astroway.info to look up its coordinates and time zone. While they type it, the letters so far go the same way for the suggestions, at most 20 times in five minutes per visitor. Both requests are made by your server, the city search with your site's address; the visitor's IP address is not sent. The answer is not stored; the places found for a suggestion are kept on your site for a day under a hash of the letters typed, with nothing about who typed them.
* When a visitor sends the numerology form: the name and birth date they entered go to api.astroway.info from your server, with the page language; the visitor's IP address is not sent, and neither the name nor the answer is stored.
* When a tarot card or spread shows card pictures (the default `art="rws-1909"`): the visitor's browser loads each picture from cdn.astroway.info, which receives the visitor's IP address as for any image from another site. `art="none"` keeps the drawn faces and loads nothing.
* When a tarot spread has `reading="1"`: with an API key, once the cards are open, the page asks your site's REST route `/astroway/v1/tarot-reading`, and your server sends the drawn cards and the page language to api.astroway.info to read the spread; without one, your server fetches the API's spread of the day and its reading with the page language. Nothing about the visitor is sent; the reading is kept on your site for a day.
* When the site has no API key of its own: your site's address and the plugin version go to api.astroway.info to request a site key. The service then fetches a one-time proof from your site's REST route `/astroway/v1/verify` to confirm the site is yours. This runs in the background after activation and when an administrator opens the dashboard, until a key is issued.
* When the site administrator clicks "Connect your AstroWay account": the administrator's browser opens api.astroway.info with your site's address, the admin page to return to, a one-time random value that ties the answer to this click, and the administrator's language. After they sign in there and pick a key, the browser comes back with a one-time code, and your server exchanges it at api.astroway.info, sending the code, your site's address and the site key. The answer is the chosen key and a masked name of the account, which the plugin stores as the site's API key.
* When the site administrator clicks "Verify Key" or "Test Connection" in the Settings screen: the configured API key and a small diagnostics payload.

**When this happens:**

* On frontend page render (only on pages where an AstroWay shortcode or block is present), and when a visitor sends a birth data form.
* In the background after activation and on the dashboard, only to request the site key while the site has none.
* On explicit admin action (Connect your AstroWay account, Verify, Test Connection, Purge Cache).

**Nothing is sent on deactivation.**

* Service URL: `https://api.astroway.info/v1/`
* Terms of Service: https://api.astroway.info/terms
* Privacy Policy: https://api.astroway.info/privacy
* City search: `https://app.astroway.info/api/atlas/search`, Terms of Service: https://app.astroway.info/terms, Privacy Policy: https://app.astroway.info/privacy

== Privacy ==

This plugin stores the following on the WordPress site:

* The site administrator's API key (if entered or connected), stored encrypted in the `wp_options` table under `astroway_settings`, with the masked account name when it came from "Connect your AstroWay account". Visible only to users with `manage_options` capability.
* WP transient cache of API responses (prefix `astroway_v1_`) to reduce repeat external calls. Cache contents are chart/horoscope/tarot output, no visitor PII beyond what was submitted via shortcode arguments. Purged via AstroWay → Settings → Purge all.
* The site key the plugin was issued, encrypted, under `astroway_site_key_<host>`.
* For the tarot readings: each reading kept for a day in the transient cache, a count of new readings for the current day under `astroway_tarot_readings`, and while a reading is being asked for, a lock under `astroway_tarot_reading_lock` (no visitor data).
* For the birth data forms' rate limit: a salted hash of each sender's IP address with a count of their submissions, under `astroway_form_hits`, cleared ten minutes later on the next submission and removed on uninstall. The city suggestions keep the same kind of count for five minutes under `astroway_places_` and a hash, and one count for the whole site for an hour. The birth data typed is not stored.

**This plugin does not set any cookies on visitor browsers, does not use third-party tracking, and does not transmit visitor data to anyone other than api.astroway.info and, for the city search, app.astroway.info (see External services above). Tarot card pictures are loaded by the visitor's browser from cdn.astroway.info.**

== Changelog ==

= 3.0.6 =
* German and Polish translations proofread in full: informal address in German, one term for one thing, plainer wording
* Fix: in nine languages the hints showed translated or comma-separated values, such as 50,45 or a sign name, where a shortcode needs 50.45 or aries; they now show what the shortcode takes
* The time of the last update check reads correctly in every language
* Fix: the buttons of the welcome notice wrap on a phone instead of running off the screen

= 3.0.5 =
* Links to the support forum and to reviews in the Plugins list, and the Support link in the plugin's sidebar opens the forum
* The request for a review, shown two weeks after activation, also appears in the Plugins list; closing it still hides it for 90 days, "I already left one" for good

= 3.0.4 =
* The button of a card's form shows that the answer is on its way, and a second press sends nothing: a slow page no longer looks like a dead button or costs a second request

= 3.0.3 =
* Fix: tarot, lenormand and other cards that send no parameters post an empty object, not an empty list, which the API refused with an error

= 3.0.2 =
* The panchang prints the names of the tithi, nakshatra, yoga, karana and weekday in the script of the page in Ukrainian, Russian, Hindi, Japanese, Korean, Arabic and Greek, not in Latin letters
* Fix: Ukrainian dates write the month in lowercase after a day (1 грудня)
* Fix: the kundli names Shrapit and Grahan dosha in Cyrillic on Ukrainian and Russian pages

= 3.0.1 =
* Fix: on sites west of Greenwich (the Americas) the sky card, the natal chart header and the transit date showed the day before; far east of Greenwich the transit date showed the day after. Dates now match the positions

= 3.0.0 =
* New: AstroWay → Horoscope pages. One click makes a horoscope hub and a page for each of the twelve signs from the plugin's blocks, as drafts or published. Running it again only adds the pages that are missing
* New: moon calendar. A month of the Moon with the sign of each day, the phases and every void-of-course period on your site's clock. `[astroway_moon_calendar]`
* New: the kundli draws the chart itself, North Indian by default or South Indian with `chart="south"`, in your theme's colours
* The panchang is printed into the page on a site key: the five limbs with the times they end, sunrise, sunset and the timed windows. Without a key it still loads in a frame
* City suggestions while a visitor types the place of birth; picking one finds the place without a second step
* The sign picker shows each sign's name and dates, not only its glyph
* Small labels are never under 13 px, forms read on dark themes, the Human Design bodygraph comes before its readings and the natal wheel is larger on wide screens
* Translated into 20 languages

= 2.9.1 =
* Fix: on a site with a translation from translate.wordpress.org (Ukrainian, Czech, Greek, Dutch), strings newer than that translation came out in English among translated ones, the five 2.9 cards among them. The plugin's own translations now fill what the language pack lacks; the pack keeps its strings

= 2.9.0 =
* New: kundli matching card. The ashtakoot score out of 36 with all eight kootas, each person's value and points, and the nadi and bhakoot doshas, with the classical exceptions that cancel them. A form for both births. `[astroway_ashtakoot]`
* New: Sade Sati card. Whether Saturn is now in the sign before, on or after the natal Moon sign, and which of the three phases is running. `[astroway_sade_sati]`
* New: doshas card. Mangal dosha with the houses Mars falls in from the Lagna, the Moon and Venus and what cancels it, and Kaal Sarp, full or partial. `[astroway_doshas]`
* New: gemstones card. The stones of the lords of the first, ninth and fifth houses with metal, finger, day and weight, and the stones the chart advises against. `[astroway_gemstones]`
* New: choghadiya card. The eight periods of the day and of the night at the place set in the shortcode, each good, neutral or to avoid. `[astroway_choghadiya]`
* The four cards that need a birth ask the visitor for it without JavaScript, work behind a page cache and run on the free site key. All five are blocks, Elementor, Beaver Builder and WPBakery widgets too, translated into 20 languages

= 2.8.2 =
* Fix: the horoscope's day, week and month arrows stop where the API still writes readings (7 days around today for a day, 14 for a week, 35 for a month, counted from the first day of that week or month, as the API counts), so crawlers no longer walk them into months of dates
* Fix: a date the API answers with a reading from another day now says there is no reading for that date and which day the one shown is from, instead of saying a new one is being written
* Fix: a page on which another plugin calls nocache_headers() after ours no longer stays in nginx's cache until midnight
* Fix: on classic themes a page with a card of the day in its content now stays in nginx's cache for only a minute when that card could not be loaded, as on block themes
* Fix: a site that sends max-age=0 for browsers keeps it; only the CDN lifetime is shortened
* Fix: a tarot reading the API was still writing when we stopped waiting counts once against the day's limit, and the page keeps asking for up to two and a half minutes instead of calling again
* Fix: a null or false value is left out of the API request again, as before 2.8.1, instead of going out as a bare key
* New: the filter astroway_page_cache_server_expires turns off the X-Accel-Expires header for nginx

= 2.8.1 =
* Fix: a page with a card of the day no longer sends browsers and CDNs a public Cache-Control the site did not ask for. nginx is told to expire the page at midnight through X-Accel-Expires, and a Cache-Control the site already sends is only shortened
* Fix: when a card could not be loaded, a page cache keeps that page for a minute at most, so the card appears once the API answers
* Fix: a new tarot reading that takes the API longer than 25 seconds is waited for instead of showing an error
* Fix: a city name with & or # in it reaches the city search whole
* Fix: a rate-limit notice dismissed in 1.x stays dismissed, and uninstall removes the plugin's notice state

= 2.8.0 =
* New: Vimshottari dasha card. The running mahadasha and antardasha with the nine antardashas of the mahadasha, the one in force marked; `timeline="1"` lists all nine mahadashas. Works on the free site key. `[astroway_dasha]`
* New: Navamsa (D9) card. Its Lagna and every graha by sign, house and motion. Works on the free site key. `[astroway_navamsa]`
* New: secondary progressions card for today or a set date: progressed Sun, Moon and Ascendant, every progressed planet and their aspects. Needs an API key. `[astroway_progressions]`
* New: harmonic chart card on the natal wheel, H5 by default, any harmonic from 2 to 180. Needs an API key. `[astroway_harmonics harmonic="7"]`
* New: fixed stars card. Natal planets in conjunction with 36 bright stars, within a degree, closest first. Needs an API key. `[astroway_fixed_stars]`
* All five are blocks, Elementor, Beaver Builder and WPBakery widgets too. The progressions, harmonics and fixed stars shortcodes keep the attributes they had since 1.2.0, a birth time with seconds included
* A page with the dasha or with progressions to today expires in page caches at the site's midnight

= 2.7.0 =
* Cards: their own compact type size that follows the visitor's browser setting rather than the theme's, small capitals for section headings, and the key facts as tiles
* Natal chart and synastry: harmonious and challenging aspects in their own colours in the summary
* Human Design: type, strategy, authority, profile and definition as tiles, the incarnation cross across the card, signature and not-self in colour, and each answer on the right of its row in the reading
* Tarot card of the day: the picture comes first, a reversed card is marked in red and the keywords are chips
* Horoscopes: when the API sends an earlier text, or an English one, while the new text is still being written, the card says so and keeps it for half an hour instead of the whole day
* Fix: form fields stay at 16px so phones do not zoom in when a visitor taps them

= 2.6.0 =
* Kundli and numerology are drawn into the page from the API on a site with a key, in the page language; a visitor's numerology name is not cached
* Moon phase: the tithi, the fortnight and the void of course windows of the day
* Synastry: both charts come with the pair, one request instead of three, and each aspect shows its strength
* Natal chart: texts for the South Node, Lilith and the chart figures where the API has them in the page language
* Chinese sign: the animal's hours, triad, secret friend, clash and harm, with the characters and tones
* Horoscopes: energy of the day with its factors, lucky planet, day and number, compatible signs and the text by sphere
* Human Design: type, authority, definition, profile, cross, centres and channels read in the page language
* Tarot: what each card shows and its five spheres in the page language; the picture sets come from the API's list of decks; without an API key the three-card spread with `reading="1"` shows the API's spread of the day with its reading, free
* Nakshatras and numerology meanings in the page language
* Translations read through for meaning in 20 languages; strings approved by the locale teams on translate.wordpress.org are kept
* Fix: the API's [[Heading]] markers no longer print on the page
* Fix: a neutral energy factor is marked neither plus nor minus
* Fix: Human Design authorities read in the plugin's words, not in English
* Fix: a tarot spread of the day read in another language than the page's is not printed

= 2.5.1 =
* Daily widgets now expire page caches at midnight in the site's time zone and use that time zone for 'today'.

= 2.5.0 =
* Page builders: every AstroWay widget is now an Elementor widget, a Beaver Builder module and a WPBakery element, with the same fields as its block. Pages built with the AstroWay for Elementor addon keep working; the addon can be removed
* Tarot spread with the cards face down, turned by the visitor, with the Rider-Waite-Smith pictures and a reading of the whole spread after the last card: summary, advice and each position. `[astroway_tarot_spread reveal="click" reading="1"]`. The reading needs an API key and costs 100 credits a new reading
* Natal chart: a summary of elements, modes, sect and retrograde planets, the Part of Fortune, Vertex and South Node, applying and separating aspects, and chart patterns (T-square, grand trine, stellium, yod)
* Synastry: the houses one person's planets fall in for the other, strengths and areas to grow in each sphere
* Human Design: design date, signature and not-self, the four gates of the cross, centres and channels tabs, a form for the visitor's own chart
* Moon phase: what the phase means, the Moon's degree, the next four main phases and the distance from Earth
* Chinese sign: the animal's character with its pinyin, and the exact Lichun moments that bound the year
* Retrogrades: the degree of each station, how far into the retrograde we are, the shadow before and after, and a date attribute
* Planets of a day drawn into the page instead of a frame, on the site key too. `[astroway_transit]`
* Horoscopes without a sign show a sign picker and a line on today's sky
* Admin: a dashboard box with the key and quota, a Site Health section, Try it in the shortcode catalogue, a family filter for the generated shortcodes, an optional consent box on visitor forms
* Tarot pictures load a 300px file on ordinary screens
* Fix: an impossible date such as 1990-13-45 no longer reaches a chart
* Fix: keys without a limit read as unlimited rather than 0 credits left
* Fix: bulleted lists in the weekly horoscope print as lists

= 2.4.1 =
* The mini chart is drawn into the page like the natal chart: the wheel alone, sized for a sidebar, in your theme's colours, with no frame and no extra request when the natal chart is on the same page. `[astroway_mini_chart]`
* Fix: the mini chart accepts latitude and longitude as well as lat and lon, as every other shortcode does
* Fix: on Beaver Builder, Bricks and Oxygen pages the widget stylesheet loads in the page head, so a card no longer paints unstyled for a moment on classic themes

= 2.4.0 =
* New Solar Return card: the chart of the moment the Sun comes back to its birth position, for the year in force or any year, with the return's Ascendant, houses and aspects on the same wheel as the natal chart. The moment is shown in the time zone of the place. `[astroway_solar_return]`, with an optional place to cast it for
* New Lunar Return card: the chart of the next return of the Moon after a date, the 1st of this month by default. `[astroway_lunar_return]`
* New Davison chart: one chart for a couple, cast for the midpoint between two births in time and in place. `[astroway_davison]`
* All three ask the visitor for the birth data when the shortcode has none, and need the site key the plugin gets by itself. Pages written for the generated shortcodes of the same names keep their attributes
* A card is left out rather than shown wrong: a Solar Return the API found in another year, a Lunar Return before its date, a Davison midpoint on the wrong side of the 180th meridian
* Draw again: a button under the tarot spread of the day deals the visitor a new spread, not cached or kept; `redraw="no"` hides it
* Every new string translated in all 20 bundled languages

= 2.3.0 =
* Synastry splits its score into six spheres, shown as bars: identity, emotions, communication, love, passion and commitment
* New sign compatibility matrix: every pair of signs by its classical relation, or one sign against the other eleven with what each relation means; no invented percentages
* New tarot spreads of the day: three cards in a row, or the Celtic Cross laid out with the second card across the first and the staff beside it, each card read in its position. One shortcode, `[astroway_tarot_spread spread="celtic-cross"]`, and one block; no key needed
* Tarot cards have a face: the card's number and its suit's emblem in the suit's colour, turned upside down when the card came out reversed. The card of the day and the spreads now read in the page's language, name, keywords and meaning
* The Chinese animal card shows its branch character as a seal in the colour of the year's element, the pillar of heavenly stem and earthly branch, and a reading of the animal and of the year's element
* The Human Design card draws the bodygraph: the nine centres in their traditional colours, each channel half in the colour of the side that activates its gate, and the design and personality activations of all 13 planets under it
* Every new string translated in all 20 bundled languages

= 2.2.0 =
* Synastry on a bi-wheel: both charts on one wheel, the first inside with its houses, the second on the outer ring, and the aspects between them as lines
* The synastry card shows the score in a ring, the Sun, Moon and Ascendant of each person, and each aspect with whose planet is whose and what it does between two people
* A synastry shortcode without dates asks the visitor for two people, on the same form as the other calculators
* A natal chart with transits="today" or a date gains a Transits tab: the sky of that day on the outer ring and the transits to the birth chart
* Connect your AstroWay account in one click from the Getting started page, instead of copying a key
* Fix: synastry with a place but no time zone read the birth time as UTC; it now takes the zone of the place, as the natal chart does
* Tabs stay on one row on a phone and fade at the edge that has more; the element matrix has its own heading; the retrograde mark no longer sits on a degree
* Every new string translated in all 20 bundled languages

= 2.1.0 =
* Calculators for visitors: a natal chart, moon sign or rising sign shortcode without a date asks for one, with a city search, and draws the answer on the same page without JavaScript
* An unknown birth time is handled honestly: no houses, Ascendant or Moon aspects, both moon signs on a day the Moon changed sign, and no rising sign
* The natal chart has its reading: each planet in its sign, in the site's language
* The site gets a key of its own from api.astroway.info by proving it owns its address; the retrograde, void of course, planetary hour, yearly horoscope, compatibility and Chinese animal cards now work without an API key
* The admin panel titles keep their line on a phone

= 2.0.0 =
* Natal chart, aspect grid and element matrix are drawn into the page instead of loaded in a frame
* Horoscope card: sign medallion, twelve signs as links, day/week/month tabs, date arrows
* Moon, moon sign, rising sign, planet of the day, retrogrades, void of course Moon and planetary hours rebuilt on the same components
* One table for every card: stacked rows on a phone, a scroll hint, and the row you are in marked for screen readers
* Three looks: Instrument, Night and Theme colours, chosen in Settings or per shortcode with look=
* Plugin notices have their own close button; closing snoozes them instead of silencing them, and a review can be marked as already left
* Both lat/lon and latitude/longitude work in every shortcode
* Links to api.astroway.info open in the admin's language, and in English when the site does not have it
* Sites in a language the API does not speak get English readings instead of Ukrainian
* Every new 2.0 string translated in all 20 bundled languages, and the element and sign names earlier machine translations got wrong fixed

= 1.5.6 =
* Fix: a visitor who ran out of the per-IP allowance of a framed widget saw a card telling them to get an API key. The frame now folds away for visitors, and only administrators see a note saying why.
* Fix: framed widgets (the natal wheel, numerology, kundli, panchang and transits) are light by default, no wider than your content column, and as tall as their content. `theme="dark"` still gives the dark version.
* Fix: the generated shortcodes answer in your site's language, or in the one set with `lang`. Before, they answered in Ukrainian on sites in other languages.
* Fix: a natal chart given coordinates but no `tz` was calculated in UTC. It now uses the timezone of the place; the moon sign, rising sign and bodygraph cards do the same.
* Fix: tables no longer run past the card on narrow screens, and a table that scrolls shows that it does.
* Fix: tab labels in an Astrology Section start with a capital letter.
* Change: the widget stylesheet loads only on pages that show a widget. A theme that prints a widget from a template can load it in the head with the `astroway_load_styles` filter.
* Change: the API key is stored encrypted and shown masked, and it can be set in wp-config.php with `define( 'ASTROWAY_API_KEY', '...' );`.
* Change: blocks have their own AstroWay category in the inserter, and the generated ones are marked "(API)".
* New: deleting the plugin removes its settings and cached data.

= 1.5.5 =
* Change: the message about a publishable key now points at api.astroway.info/dashboard/keys, the page that lists your keys, rather than the dashboard front page. Translated in all 20 bundled languages.

= 1.5.4 =
* Change: the refusal shown for a publishable key now also says where the right one is. Both keys, the publishable and the secret, are listed on your dashboard at api.astroway.info/dashboard/.
* Translations: that message is now carried in all 20 bundled languages. The four strings of the Domain binding panel are corrected in every one of them as well, where "Rebind key" had been translated as a key on a keyboard and "Rebinding" as binding a book.

= 1.5.3 =
* Fix: a publishable key, the kind that starts with pk_live_ or pk_test_, could not be saved, and the reason given was that a key must start with "aw_". On a key copied correctly that reads like a typo. Such a key is now recognised and refused with the real reason: it is meant to sit in page source and the API accepts it only from a browser on one of its allowed origins, while this plugin calls the API from your server. Secret keys are unaffected.

= 1.5.2 =
* Fix: the "Rebind key" button on the Domain binding panel never worked. It posted to an address the API does not answer on, so every attempt failed, and the reason came back as unreadable text instead of a message. Rebinding a key to a new site URL works now, and the result names the domain the key ended up on.
* Note: a rebind takes effect at once rather than waiting for approval. The API limits how often a key may move and emails the account owner each time.
* Housekeeping: the changelog below had lost its entries for 0.5.6, 0.5.7, 0.5.8, 0.7.5, 1.3.0, 1.4.0 and 1.5.0. All seven are restored.

= 1.5.1 =
* Fix: a birth time written with a single-digit hour, like 9:15, was silently ignored. On the synastry widget that meant the time was treated as unknown and the score was calculated for a different chart. Times like 24:00 and 09:60 were also being accepted and sent on as real.

= 1.5.0 =
* New: the synastry widget is rendered by your server into the page instead of loading in a frame, and still needs no key. The score, the word the API puts on it, and the aspects behind it as a table headed by the two names.
* New: `name_a` and `name_b` head the two columns. "Moon conjunct Mercury" says nothing until you know whose Moon. The names stay on your server; the API is not told them.
* New: `aspects="12"` shows more rows, up to twenty. Six by default, which is what the frame showed. The whole grid, points included, is behind a click either way.
* Better: a birth time you do not have is declared unknown rather than guessed at noon, which would move the Moon by up to six degrees and invent an aspect. The score and the cross-aspects survive it.
* Efficiency: the answer is cached for a month, the way a birth chart is. One synastry counts as three requests of the hourly allowance, because it is two charts and the grid between them.

= 1.4.0 =
* New: `[astroway_yearly_horoscope sign="leo"]`, the year ahead for one sign.
* New: `[astroway_zodiac_compatibility sign1="leo" sign2="aquarius"]`, how two signs read together. Prose rather than a percentage: the API returns no score, and a number with no calculation behind it is worse than no number.
* New: `[astroway_chinese_zodiac date="1990-05-15"]`, the animal of a birth year with its element, polarity and pillar.
* New: tabs. Put several AstroWay blocks inside an Astrology Section and set its layout to Tabs. Your server still renders every card into the page; a 3 KB script folds the stack into a tab strip with arrow-key navigation, and with JavaScript off the page is the stack it always was.
* Better: cards now separate. A rule under every header, a rule above every section, and one framed table with a banded header row and striped body in place of an underline per row.
* Better: the row you are in, the current planetary hour or the open void of course window, is marked strongly enough to see when it lands on a striped row.
* Better: tables and field lists follow the reading direction, which matters in Arabic and Hebrew.
* Compatibility: the three endpoints above keep the shortcode and block names they had as generated ones in 1.2.0, so pages written then keep working and get the new card.

Older versions: https://github.com/astroway/astroway-wp-plugin/releases

== Upgrade Notice ==

= 1.5.6 =
The API key is now stored encrypted. If you ever go back to 1.5.5 or earlier, paste the key again. Framed widgets turn light by default; add theme="dark" to keep them dark.

= 1.0.4 =
Block previews in the editor pick up the plugin stylesheet again. Nothing changes on the published page.

= 1.0.3 =
Tested with WordPress 7.1. Drop-in upgrade, no changes to markup or settings.

= 1.0.0 =
Seven widgets now render into the page as text instead of loading in a frame, so their markup changed. Custom CSS written against the old frame markup needs a review, or set Render mode to "In an iframe" to keep the previous output.

= 0.3.0 =
Adds a live Status panel on the API Key admin page (plan / credits / period / domain) and a `lang` attribute on all shortcodes and Gutenberg blocks for 21 api-supported locales. Drop-in upgrade.

= 0.2.3 =
Admin UI polish, unified hero, restored sidebar, city search on the Shortcodes page, 20 bundled translations. Drop-in upgrade.

= 0.2.2 =
Admin split into 3 submenu pages (API Key / Settings / Shortcodes). Drop-in upgrade.

= 0.2.1 =
Settings page moves to a top-level admin menu with a brand icon. Drop-in upgrade.

= 0.2.0 =
Adds Settings page for API key configuration. Drop-in upgrade from 0.1.0, anonymous mode shortcodes continue to work.

= 0.1.0 =
First functional release. 5 shortcodes + 5 Gutenberg blocks work without an API key in anonymous mode (30 requests/hour per IP).

= 0.1.0-alpha.1 =
Pre-release scaffold. Not for production use.
