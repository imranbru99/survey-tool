# Surveydesk

Surveydesk stores a question, the survey it belongs to, and the scale.

![List of Survey Tool records in Surveydesk](docs/screenshots/list.svg)

![New Surveys form in Surveydesk](docs/screenshots/form.svg)

![Pocket view of Surveydesk](docs/screenshots/pocket.svg)

Surveydesk is the Survey Tool for a person in Edinburgh. The only working list in the admin is **Surveys**. Records live in `survey_questions`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Surveydesk when they need survey written down before the day moves on. Surveydesk stores a question, the survey it belongs to, and the scale. The city on the home page is Edinburgh because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Surveys, and add a row. Each row is one survey tool entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Surveydesk screens, not a shared mock. The list shows saved rows. The form shows a new surveys entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Survey, Question, Scale, Live.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Survey | `survey` | string | free value |
| Question | `question` | string | free value |
| Scale | `scale` | string | free value |
| Live | `live` | bool | free value |

- **Survey** (`survey`) is the string a person fills when they are working in Surveydesk. On the Surveys screen it is not optional decoration. Example: Survey 1.
- **Question** (`question`) is the string a person fills when they are working in Surveydesk. On the Surveys screen it is not optional decoration. Example: Question 1.
- **Scale** (`scale`) is the string a person fills when they are working in Surveydesk. On the Surveys screen it is not optional decoration. Example: Scale 1.
- **Live** (`live`) is the bool a person fills when they are working in Surveydesk. On the Surveys screen it is not optional decoration. Example: yes.

## A worked week

| Survey | Question | Scale | Live |
| --- | --- | --- | --- |
| Survey 1 | Question 1 | Scale 1 | yes |
| Survey 2 | Question 2 | Scale 2 | no |
| Survey 3 | Question 3 | Scale 3 | yes |

Read the first row as a real entry a person in Edinburgh would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many surveys rows exist.
3. Open **Surveys**.
4. Create a row. Start with **Survey**.
5. Fill Question, Scale, Live.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Surveydesk does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on survey tool.

## Road ahead

- Export the `survey_questions` table when a person asks for their own copy.
- Remind Edinburgh users the day before a dated **Question** falls due.
- Let two people share one Surveydesk login without overwriting each other's last edit.
- Add a quiet weekly email that lists open surveys rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

