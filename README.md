# Trainaim

Trainaim names a fitness aim, the measure, the target, and the date.

![List of Fitness Goals records in Trainaim](docs/screenshots/list.svg)

![New Aims form in Trainaim](docs/screenshots/form.svg)

![Pocket view of Trainaim](docs/screenshots/pocket.svg)

Trainaim is the Fitness Goals for a person in Chattogram. The only working list in the admin is **Aims**. Records live in `fitness_aims`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Trainaim when they need aim written down before the day moves on. Trainaim names a fitness aim, the measure, the target, and the date. The city on the home page is Chattogram because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Aims, and add a row. Each row is one fitness goals entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Trainaim screens, not a shared mock. The list shows saved rows. The form shows a new aims entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Aim, Measure, Target, By.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Aim | `aim` | string | free value |
| Measure | `measure` | string | free value |
| Target | `target` | string | free value |
| By | `by_date` | date | free value |

- **Aim** (`aim`) is the string a person fills when they are working in Trainaim. On the Aims screen it is not optional decoration. Example: Aim 1.
- **Measure** (`measure`) is the string a person fills when they are working in Trainaim. On the Aims screen it is not optional decoration. Example: Measure 1.
- **Target** (`target`) is the string a person fills when they are working in Trainaim. On the Aims screen it is not optional decoration. Example: Target 1.
- **By** (`by_date`) is the date a person fills when they are working in Trainaim. On the Aims screen it is not optional decoration. Example: 2026-12-02.

## Sample entries

| Aim | Measure | Target | By |
| --- | --- | --- | --- |
| Aim 1 | Measure 1 | Target 1 | 2026-12-02 |
| Aim 2 | Measure 2 | Target 2 | 2026-12-03 |
| Aim 3 | Measure 3 | Target 3 | 2026-12-04 |

Read the first row as a real entry a person in Chattogram would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many aims rows exist.
3. Open **Aims**.
4. Create a row. Start with **Aim**.
5. Fill Measure, Target, By.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Trainaim does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on fitness goals.

## Later

- Export the `fitness_aims` table when a person asks for their own copy.
- Remind Chattogram users the day before a dated **Measure** falls due.
- Let two people share one Trainaim login without overwriting each other's last edit.
- Add a quiet weekly email that lists open aims rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

