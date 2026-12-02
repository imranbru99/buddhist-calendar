# Uposathadial

Uposathadial marks an observance day, the tradition that keeps it, and whether your group will gather.

![List in Uposathadial](docs/screenshots/list.svg)

![Form in Uposathadial](docs/screenshots/form.svg)

![Pocket view of Uposathadial](docs/screenshots/pocket.svg)

Uposathadial is a Buddhism desk for **Buddhist Calendar**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Calendar** and **Circle**.

## December 2026

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Uposathadial, that week is not a banner. You open **Calendar** and write **Observance** while the date is still true. Uposathadial marks an observance day, the tradition that keeps it, and whether your group will gather.

## How it looks

The three pictures are this product. The list shows saved calendar rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Observance | `observance` | string | written by the steward |
| Date | `falls_on` | date | written by the steward |
| Tradition | `tradition` | select | theravada, mahayana, vajrayana |
| Group gathers | `gather` | bool | written by the steward |
| Country note | `country` | string | written by the steward |
| Lunar label | `lunar_label` | string | written by the steward |
| Note | `note` | text | written by the steward |

**Observance.** On the Calendar form this is the string a steward fills for Uposathadial. A saved example from the seeder looks like: Observance 1.

**Date.** On the Calendar form this is the date a steward fills for Uposathadial. A saved example from the seeder looks like: 2026-12-02.

**Tradition.** On the Calendar form this is the select a steward fills for Uposathadial. A saved example from the seeder looks like: theravada.

**Group gathers.** On the Calendar form this is the bool a steward fills for Uposathadial. A saved example from the seeder looks like: yes.

**Country note.** On the Calendar form this is the string a steward fills for Uposathadial. A saved example from the seeder looks like: Country note 1.

**Lunar label.** On the Calendar form this is the string a steward fills for Uposathadial. A saved example from the seeder looks like: Lunar label 1.

**Note.** On the Calendar form this is the text a steward fills for Uposathadial. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Observance | Date | Tradition | Group gathers | Country note | Lunar label | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Observance 1 | 2026-12-02 | theravada | yes | Country note 1 | Lunar label 1 | Notes for note on record 1. |
| Observance 2 | 2026-12-03 | mahayana | no | Country note 2 | Lunar label 2 | Notes for note on record 2. |
| Observance 3 | 2026-12-04 | vajrayana | yes | Country note 3 | Lunar label 3 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## Circle

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Calendar can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts calendar rows and circle.
3. Open **Calendar**. Edit a seeded row or create one.
4. Fill Observance, Date, Tradition, Group gathers, Country note, Lunar label, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Boundaries

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Uposathadial does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `uposatha_days` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Uposathadial row without overwriting each other’s last note.
- Keep a weekly digest that lists open calendar rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

