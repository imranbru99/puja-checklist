# Pujalist

Pujalist is the checklist for one puja: the items on the thali, who will lead, and whether the sankalpa was spoken.

![List in Pujalist](docs/screenshots/list.svg)

![Form in Pujalist](docs/screenshots/form.svg)

![Pocket view of Pujalist](docs/screenshots/pocket.svg)

Pujalist is a Hinduism desk for **Puja Checklist**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Puja** and **Families**.

## The practice

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Pujalist, that week is not a banner. You open **Puja** and write **Puja** while the date is still true. Pujalist is the checklist for one puja: the items on the thali, who will lead, and whether the sankalpa was spoken.

## Visuals

The three pictures are this product. The list shows saved puja rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Puja | `puja_name` | string | written by the steward |
| Offered | `offered_on` | date | written by the steward |
| Thali | `thali_items` | string | written by the steward |
| Leader | `leader_name` | string | written by the steward |
| Sankalpa spoken | `sankalpa` | bool | written by the steward |
| At home | `home` | bool | written by the steward |
| Steps | `steps` | text | written by the steward |

**Puja.** On the Puja form this is the string a steward fills for Pujalist. A saved example from the seeder looks like: Puja 1.

**Offered.** On the Puja form this is the date a steward fills for Pujalist. A saved example from the seeder looks like: 2026-12-02.

**Thali.** On the Puja form this is the string a steward fills for Pujalist. A saved example from the seeder looks like: Thali 1.

**Leader.** On the Puja form this is the string a steward fills for Pujalist. A saved example from the seeder looks like: Leader 1.

**Sankalpa spoken.** On the Puja form this is the bool a steward fills for Pujalist. A saved example from the seeder looks like: yes.

**At home.** On the Puja form this is the bool a steward fills for Pujalist. A saved example from the seeder looks like: yes.

**Steps.** On the Puja form this is the text a steward fills for Pujalist. A saved example from the seeder looks like: Notes for steps on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Puja | Offered | Thali | Leader | Sankalpa spoken | At home | Steps |
| --- | --- | --- | --- | --- | --- | --- |
| Puja 1 | 2026-12-02 | Thali 1 | Leader 1 | yes | yes | Notes for steps on record 1. |
| Puja 2 | 2026-12-03 | Thali 2 | Leader 2 | no | no | Notes for steps on record 2. |
| Puja 3 | 2026-12-04 | Thali 3 | Leader 3 | yes | yes | Notes for steps on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Puja can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts puja rows and families.
3. Open **Puja**. Edit a seeded row or create one.
4. Fill Puja, Offered, Thali, Leader, Sankalpa spoken, At home, Steps.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Kept local

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Pujalist does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `puja_lists` when a household asks for its own copy.
- Remind stewards the day before a dated **Offered** falls due.
- Let two people edit the same Pujalist row without overwriting each other’s last note.
- Keep a weekly digest that lists open puja rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

