# Prarthanalog

Prarthanalog is a private page: the date, the name you held in prayer, and words that stay in the house.

![List in Prarthanalog](docs/screenshots/list.svg)

![Form in Prarthanalog](docs/screenshots/form.svg)

![Pocket view of Prarthanalog](docs/screenshots/pocket.svg)

Prarthanalog is a Hinduism desk for **Hindu Prayer Journal**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Journal** and **Families**.

## The work this week

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Prarthanalog, that week is not a banner. You open **Journal** and write **Page** while the date is still true. Prarthanalog is a private page: the date, the name you held in prayer, and words that stay in the house.

## Screens

The three pictures are this product. The list shows saved journal rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Page | `page_title` | string | written by the steward |
| Date | `prayed_on` | date | written by the steward |
| Name you held | `held_name` | string | written by the steward |
| Private | `private` | bool | written by the steward |
| Minutes | `minutes` | int | written by the steward |
| Watch | `watch` | select | dawn, noon, dusk, night |
| Words | `words` | text | written by the steward |

**Page.** On the Journal form this is the string a steward fills for Prarthanalog. A saved example from the seeder looks like: Page 1.

**Date.** On the Journal form this is the date a steward fills for Prarthanalog. A saved example from the seeder looks like: 2026-12-02.

**Name you held.** On the Journal form this is the string a steward fills for Prarthanalog. A saved example from the seeder looks like: Name you held 1.

**Private.** On the Journal form this is the bool a steward fills for Prarthanalog. A saved example from the seeder looks like: yes.

**Minutes.** On the Journal form this is the int a steward fills for Prarthanalog. A saved example from the seeder looks like: 3.

**Watch.** On the Journal form this is the select a steward fills for Prarthanalog. A saved example from the seeder looks like: dawn.

**Words.** On the Journal form this is the text a steward fills for Prarthanalog. A saved example from the seeder looks like: Notes for words on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Page | Date | Name you held | Private | Minutes | Watch | Words |
| --- | --- | --- | --- | --- | --- | --- |
| Page 1 | 2026-12-02 | Name you held 1 | yes | 3 | dawn | Notes for words on record 1. |
| Page 2 | 2026-12-03 | Name you held 2 | no | 7 | noon | Notes for words on record 2. |
| Page 3 | 2026-12-04 | Name you held 3 | yes | 11 | dusk | Notes for words on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Journal can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts journal rows and families.
3. Open **Journal**. Edit a seeded row or create one.
4. Fill Page, Date, Name you held, Private, Minutes, Watch, Words.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Honest limits

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Prarthanalog does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `prayer_pages` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Prarthanalog row without overwriting each other’s last note.
- Keep a weekly digest that lists open journal rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

