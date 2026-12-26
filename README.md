# BusinessWebKit

A WordPress starter kit for building different business websites (clinic, jewellery store, library, and so on) from a single codebase.
A new business needs its own configuration, demo data and colors. The PHP code stays the same.

First demo: **doctor / clinic website**. Second: **jewellery store**.

> All demo data is fictitious. Demo photos are AI generated.

---

<p align="center">
  <img src="https://img.shields.io/badge/WordPress-21759B?style=for-the-badge&logo=wordpress&logoColor=white" alt="WordPress" />
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/MariaDB-003545?style=for-the-badge&logo=mariadb&logoColor=white" alt="MariaDB" />
  <img src="https://img.shields.io/badge/Podman-892CA0?style=for-the-badge&logo=podman&logoColor=white" alt="Podman" />
  <img src="https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3" />
  <img src="https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript" />
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Architecture-Config--Driven-blue?style=flat-square" alt="Config Driven Architecture" />
  <img src="https://img.shields.io/badge/Project-Active-success?style=flat-square" alt="Project Status" />
  <img src="https://img.shields.io/badge/Testing-Manual-orange?style=flat-square" alt="Manual Testing" />
</p>

## 1. Features

### Public website
- Homepage: hero with search, stats, specialities, featured doctors, "Why Choose Us", "How It Works", sample testimonials, FAQ and booking form
- Doctor list: search by name, specialization filter, filter chips, pagination (12 per page)
- Doctor profile: photo, full details, booking form and other doctors in the same specialization
- About Us and Contact Us pages
- Call and WhatsApp buttons, logo support, mobile friendly layout
- A "demo website" banner while demo data is loaded

### Admin
- Add, edit and delete doctors or products, with custom categories and fields
- Appointments / Enquiries list with **Confirm** and **Cancel** actions
- **Demo Data** page: load or remove demo content with one button

### Not built yet
- SMS, email or WhatsApp notifications
- Blocking a time slot once it is full
- Online payment
- Patient or doctor login
- Editing homepage text from the admin panel (it is edited in a JSON file)

---

## 2. Tech stack

| Item | Choice |
|---|---|
| CMS | WordPress (tested on 7.2; 6.5 is the minimum) |
| Languages | PHP, CSS and a little JavaScript (mobile menu) |
| Database | MariaDB 11 |
| Local environment | Podman with `compose.yaml` (Windows, WSL) |

---

## 3. Folder structure

```
generic-wp/
├── compose.yaml              Local WordPress and database
├── sites/
│   └── jewellery.env         Second site: project name, GC_APP, port
├── generic-core/             Plugin: data and features
│   ├── generic-core.php      Post type, category, custom fields, admin meta box
│   ├── booking.php           Appointment / enquiry form and admin list
│   ├── search.php            ?q= and ?spec= filters
│   ├── demo.php              Load / remove demo data, demo banner
│   ├── cards.php             Card fields for the old block theme
│   ├── configs/<app>.json    Settings and text for each business
│   └── demo/
│       ├── <app>.json        Demo items, requests and pages
│       └── images/           male/, female/, hero photo
├── bwk-theme/                Active theme: BusinessWebKit Pro (design)
└── generic-theme/            First block theme (fallback, not in use)
```

**Rule:** data and features live in the plugin, design lives in the theme.

---

## 4. Local setup

### First run, or after a PC restart
```powershell
cd C:\Users\pawan\my-workspace\MY_STARTUP\generic-wp
podman machine start
podman compose up -d
podman compose --env-file sites\jewellery.env up -d
podman machine ssh "ip -4 -brief addr show eth0"
```

| Site | URL |
|---|---|
| Doctor | `http://<VM-IP>:8888` |
| Jewellery | `http://<VM-IP>:8889` |

The last command prints `<VM-IP>`. Add `/wp-admin` to the URL to open the admin panel.

### Stop the sites
```powershell
podman compose down
podman compose --env-file sites\jewellery.env down
```
**Do not run `down -v`.** It deletes the database.

### Set up a new WordPress site
1. Complete the installation wizard.
2. **Plugins → Generic Core → Activate**
3. **Appearance → Themes → BusinessWebKit Pro → Activate**
4. **Settings → Permalinks → Post name → Save**
5. **Settings → General → Site Title**
6. Move the About Us and Contact Us pages to Trash if they are empty or outdated.
7. **Doctors (or Products) → Demo Data → Load Demo Data**
8. **Appearance → Customize → Site Identity → Logo**

---

## 5. Configuration

The `GC_APP` constant selects the business (default: `doctor`).

### `configs/<app>.json`
| Key | Purpose |
|---|---|
| `item` | Item name (Doctor / Product) and URL slug |
| `category` | Category name (Specialization / Collection) |
| `fields` | Custom fields: `key`, `label`, `type` (`text` / `number`), optional `prefix` |
| `site.phone`, `whatsapp`, `email`, `address`, `hours` | Contact details. Write `whatsapp` with the country code and without `+` |
| `site.colors` | `primary`, `dark`, `accent`, `soft` |
| `site.hero`, `stats`, `headings`, `features`, `steps`, `testimonials`, `faq`, `about` | Homepage and footer text |
| `site.icons` | Category icons |
| `site.card_fields` | Fields shown on cards |
| `site.cta` | Button text: "Book Appointment" or "Enquire Now" |
| `site.booking` | Form title, admin menu name, date on/off, time slots |

In `stats`, `{count}` is replaced with the number of published items.

---

## 6. Demo data and photos

- **Load** removes the previous demo data and adds it again, so there are no duplicates.
- **Remove** deletes demo items, photos, requests and empty demo categories. Your own entries and all pages are kept.
- A demo page is created or filled only if it is missing or empty.

### Photos (`generic-core/demo/images/`)
| Photo | Location |
|---|---|
| Doctor photos | `male/` and `female/`, any file name (`jpg`, `jpeg`, `png`, `webp`) |
| Homepage hero | `doctor-hero.jpg` (optional) |
| Photo for a specific item | `<item-name>.jpg`, for example `classic-gold-ring.jpg` |

- The number of demo doctors matches the number of photos, and each doctor gets a different one.
- Use at least 4 male and 4 female photos to cover all 8 specialities.
- The `female` list in `demo/doctor.json` decides which doctors get female photos.
- Never use a real person's photo for a fictitious doctor.

---

## 7. Booking flow

1. The patient submits name, mobile number, doctor, date and time slot.
2. The request appears under **Appointments** in the admin panel with the status `New`.
3. The clinic calls the patient and then chooses **Confirm** or **Cancel**.

Protection: nonce check, spam honeypot, a limit of 5 requests per IP in 10 minutes, and phone and date validation. No health information is collected.

---

## 8. Add a new business (example: library)

1. Create `generic-core/configs/library.json` (copy `jewellery.json` and edit it).
2. Create `generic-core/demo/library.json`.
3. Create `sites/library.env`:
   ```env
   COMPOSE_PROJECT_NAME=library
   GC_APP=library
   WP_PORT=8890
   ```
4. Run `podman compose --env-file sites\library.env up -d`, then follow the setup in section 4.

No PHP changes are needed. A feature with its own logic, such as book issue and return, has to be coded once.

---

## 9. Deployment (InfinityFree, free demo hosting)

> The zip packages have been tested on a fresh local WordPress. The live deployment on InfinityFree is not yet complete or verified.

### Build the zip files
Add the real phone and WhatsApp numbers to the config first. These commands work in both CMD and PowerShell:
```
C:\Windows\System32\tar.exe -a -cf C:\Users\pawan\my-workspace\MY_STARTUP\deploy-zips\generic-core.zip -C C:\Users\pawan\my-workspace\MY_STARTUP\generic-wp generic-core
C:\Windows\System32\tar.exe -a -cf C:\Users\pawan\my-workspace\MY_STARTUP\deploy-zips\bwk-theme.zip -C C:\Users\pawan\my-workspace\MY_STARTUP\generic-wp bwk-theme
```
Do not use PowerShell's `Compress-Archive`. Its zip files can extract with broken folder names on a Linux server.

### Hosting
1. Create an [InfinityFree](https://dash.infinityfree.com/register) account and a free subdomain. Free subdomains already have HTTPS.
2. Install with **Softaculous → WordPress**: latest version, `https://`, empty directory, and a username other than `admin`.
3. Upload `generic-core.zip` (Upload Plugin) and `bwk-theme.zip` (Upload Theme).
4. Follow the setup in section 4. Tick **Settings → Reading → Discourage search engines**.
5. Move the Sample Page and Hello World post to Trash.
6. Test a booking from a phone.

For an app other than the doctor site, add `define('GC_APP', 'jewellery');` to `wp-config.php`.

To update, rebuild the zip, upload it and choose "Replace current with uploaded".

---

## 10. Troubleshooting

| Problem | Cause / fix |
|---|---|
| `localhost:8888` does not open | With rootful Podman on WSL, published ports are not reachable on Windows `localhost`. Use the VM IP. |
| The IP has changed | `podman machine ssh "ip -4 -brief addr show eth0"` |
| `aardvark-dns ... resolv.conf` error | Appeared after toggling user-mode networking. Run `podman machine stop`, `wsl --terminate podman-machine-default`, `podman machine start`. |
| User-mode networking | It does not fix the port problem. Keep it off. |
| "Executing external compose provider" | A normal message. |
| VS Code shows `Undefined function add_action` | Add `wordpress` to `intelephense.stubs`. |
| PHP does not format on save | Set Intelephense as the default formatter for `[php]`. |
| Critical error on the site | Run the syntax check below. |
| The old design is still showing | Check that BusinessWebKit Pro is active, then press `Ctrl+F5`. |

PHP syntax check:
```powershell
podman exec generic-wp-wordpress-1 php -l /var/www/html/wp-content/plugins/generic-core/generic-core.php
```

---

## 11. Work done so far (25 December 2026)

1. Defined the idea: one codebase, different businesses through configuration.
2. Set up local WordPress and MariaDB on Podman.
3. Built the `generic-core` plugin: post type, category and config-driven fields.
4. Built the first block theme (`generic-theme`), menu link and styling.
5. Added the jewellery site with its own database, port, config and colors.
6. Added the demo data loader.
7. Redesigned the site (`bwk-theme`): new homepage, list, profile and contact pages.
8. Added appointment booking, admin status, search and filters.
9. Added AI doctor photos (male/female folders) and logo support.
10. Built and tested the deployment zips and started the InfinityFree setup.

Testing was manual, using temporary WordPress sites and a browser. There are no automated tests.

---

## 12. Next steps

- [ ] Finish the InfinityFree deployment and test on a phone
- [ ] Add the real contact number and address
- [ ] Booking notifications
- [ ] Prevent time slot clashes
- [ ] Admin settings screen for homepage text
- [ ] Jewellery product photos
- [ ] Payment (test mode first)
- [ ] Limited demo admin login for customers

---

## Security

- The database passwords in `compose.yaml` are for local development only.
- Never commit live server passwords.
- Do not share your admin password with customers.
