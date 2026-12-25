# Changelog

All notable changes to the `xophz-hall-of-the-gods` child theme are documented here.

## [2026-12-25]

### Added
- The forums have two tabs, List and Game. Game is a pixel star map: categories are planets, boards are stations that light up once they have topics, and a topic opens under a scene of its station, with posts typed out one at a time. List stays first, and the Hall remembers the last tab picked on each device. `?view=game` on a forum address opens Game; addresses without it work as before. Where Game cannot load, List shows instead. (#8090)

### Changed
- On the forum pages, List shows a thread at full width with all its text at once. The Main Hall is unchanged. (#8166)

## [2026-12-24]

### Added
- Works is a picture gallery of 13 works, with filters for Games, Apps, Platforms, and Tools & services. New on it: Chemical X, the YouMeOS Microverse, Do It For The XP, Undead of Night, 2141 and NookPhone. Links to one work (`/works?work=xp`) and the globe stay. My Compass links to mycompassconsulting.com instead of mycompass.net, which is not ours. (#8158)
- "Featured work" on the Main Hall shows one work and leads to the gallery. (#8158)
- Pacts (#8110): the Sprints page is now Pacts at `/pacts`. Write terms from a Handshake or Client project kit, invite people to seats, press and hold to seal, then hand in work, settle disputes, propose changes, close, or leave with a reason. "Needs you" lists what waits on you, and "Check the record" checks the history. Older Sprints keep working, and their lead can write them up. Needs an XP plugin with Pacts (26.12.24-459 or later).
- Pixel-art icons beside the notes on every Forge step and the "How it works" steps on Pacts. (#8133)

### Changed
- Works is a deck of joined Hall panels like Pacts: a menu of the seven works, the picked one with its pixel icon, and the globe, whose points are now the works. Picking one anywhere updates the rest, and each has its own address (`/works?work=kitchensynk`). The page fits phones, where its cards used to run off the side. The made-up city nodes are gone. (#8146)
- Pact and invite links open straight on the Pact: the first-visit welcome window no longer covers them. Other pages still greet a first visit. (#8139)
- The Forge explains itself: the first screen says what a party is, why to use one and when to make a Pact instead, and every step says why it asks and what the answer changes. Steps are listed by name. (#8128)
- The Forge, the Pacts list, the Pact form and an open Pact are each a set of the Hall's own panels, with its menu rows, cards and buttons, instead of one big panel. (#8130, #8131)

### Fixed
- The parent theme's stylesheet carries Magic Hat's version instead of a fixed 0.1.0, so visitors get its updates. (#8143)
- The cookie notice is readable in the Hall: it uses the panel colours instead of grey on grey. (#8140)
- Parties, Realms and Members show their panels on phones and narrow windows, where the pages were blank under the navigation. (#8135)
- Visitors can see the button to forge a party, and `/parties/forge/` asks them to sign in instead of sending them back to the party list. (#8135)
- Titles and paragraphs on the Pacts pages are readable: they no longer take the parent theme's dark text colour. The Executive view's green button and menu arrow have enough contrast too. (#8132)
- A Pact opens on its terms when your seal is waiting, even if money is waiting too. (#8131)
- The meetings step no longer promises reminders, which the Hall does not send. (#8128)

## [2026-12-23]

### Added
- Sprints (#8103): Submit, Accept and Send back on Quests, Confirm on ledger entries, an unconfirmed total, and Quest sizes instead of XP and AP numbers. Needs an XP plugin with Quest reviews and ledger confirmations.
- Party page (#8103): opens the party's Sprint, and keeps the invite code, check-ins and matches to members and managers.
- Activating this theme over Magic Hat copies the site's Customizer settings and custom CSS (`xophz_hog_carry_settings`), without replacing any this theme already has. Test: `tests/carry-settings.test.mjs`. (#8117)
- Animated login panel in the app bundle: motion at rest, on opening, while signing in, on success and on failure. (#8115)

### Changed
- The "Accept Scope & Sign SOW" button is gone. An old sign-off is shown as one whose terms were not recorded. (#8103)
- Sprint cards work from the keyboard, refused actions show the server's reason, and XP labels promise only what is paid. (#8103)

### Fixed
- A party page gets fresh data each time it opens, so a new group shows its Sprint straight away. A failed refresh no longer empties the list. (#8104)
- Scheduling an event, answering an RSVP or logging a match from the party page sent the wrong values. (#8103)
- Signing out left the old REST nonce in place, so requests and signing back in failed until a reload. Private groups and Sprints now load on sign-in and are cleared on sign-out. (#8103)

## [2026-12-22]

### Added
- Initialized `xophz-hall-of-the-gods` WordPress child theme extending `xophz-magic-hat`.
- Wired `magic_hat_app_bundle`, `magic_hat_app_icons`, `magic_hat_app_webmanifest`, and `magic_hat_app_boot_data` filter hooks in `functions.php`.
- Migrated Hall of the Gods PWA icons (`assets/icons/hall-*.png`) into the child theme.
- Configured build output target for `apps/hall-of-the-gods` at `assets/app/`.
