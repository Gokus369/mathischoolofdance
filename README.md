# Mathi School of Dance

Website and admin panel for Mathi School of Dance (Nandini's Art Space), UK.
Built with CodeIgniter 4 (PHP 8.2+) and MySQL/MariaDB. It runs locally on XAMPP.

- **Public site:** the scroll-driven dance film intro, classes, upcoming and previous programs, gallery, and an enquiry form with WhatsApp links.
- **Admin (`/admin`):** dashboard, programs (with posters), gallery (multi-upload, drag to reorder), enquiries inbox and site settings.

## Requirements

- XAMPP with PHP 8.2 or newer and MariaDB/MySQL. The PHP extensions `intl`, `mbstring`, `gd`, `mysqli` and `fileinfo` must be enabled; they are in XAMPP by default.
- Composer.

## First-time setup

1. **Install dependencies.**
   ```bash
   composer install
   ```
2. **Create the database.** Start MySQL from the XAMPP control panel, then run:
   ```sql
   CREATE DATABASE mathi_dance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'mathi'@'localhost' IDENTIFIED BY 'choose-a-password';
   GRANT ALL PRIVILEGES ON mathi_dance.* TO 'mathi'@'localhost';
   ```
3. **Configure the app.** Copy `env` to `.env` and set these values. Quote any value that contains spaces.
   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'

   database.default.hostname = localhost
   database.default.database = mathi_dance
   database.default.username = mathi
   database.default.password = 'choose-a-password'
   database.default.DBDriver = MySQLi
   database.default.charset = utf8mb4
   database.default.DBCollat = utf8mb4_unicode_ci

   # the first admin login (used by the seeder)
   admin.email = 'you@example.com'
   admin.name = 'Your Name'
   admin.password = 'at-least-10-characters'
   ```
   Then generate an encryption key:
   ```bash
   php spark key:generate
   ```
4. **Create the tables and seed the starting data.**
   ```bash
   php spark migrate
   php spark db:seed DatabaseSeeder
   ```
   The seeder creates the admin login from `.env`, the default site settings, and 8 starter gallery photos taken from the dance film.
   Running it again is safe: it resets the admin password to the one in `.env` and never overwrites settings you changed in the admin.
5. **Run the site.**
   ```bash
   php spark serve
   ```
   - Website: http://localhost:8080
   - Admin: http://localhost:8080/admin

## Using the admin

| Section | What it does |
| --- | --- |
| Programs | Performances, workshops, productions and so on. A program shows as **Upcoming** until its last day, then moves to **Previous** automatically. Untick "Show on website" to keep a draft. |
| Gallery | Upload several photos at once. They're resized automatically (1920 px max plus a thumbnail). Drag photos to set their order. Link photos to a program to show them on that program's page. |
| Enquiries | Messages from the "Join a class" form, with one-click WhatsApp or email replies. |
| Site settings | Name, WhatsApp number, Instagram links, address, email, and the search-engine title and description. |
| Account | Change your name, login email or password. |

To reset a forgotten admin password, set `admin.password` in `.env` and run `php spark db:seed AdminSeeder`.

## Running under XAMPP Apache instead of `spark serve`

Point a virtual host's `DocumentRoot` at the `public/` folder, enable `mod_rewrite`, and set `app.baseURL` to that host's address.
Only `public/` should ever be reachable from the web.

On this PC, Apache's default site on port 80 is set up this way in `C:\xampp\apache\conf\extra\httpd-vhosts.conf`, so the site opens at `http://localhost` and at `http://<this PC's IP>` from other devices on the network.
When you change Apache settings, restart Apache from the XAMPP Control Panel.

Links follow the address a visitor used, so no `app.baseURL` change is needed for:
- `localhost` and private network addresses (`192.168.x.x`, `10.x.x.x`, `172.16–31.x.x`)
- temporary tunnel addresses (`*.trycloudflare.com`, `*.lhr.life`, `*.serveousercontent.com`)

Any other address falls back to `app.baseURL`.
This logic is in the constructor of `app/Config/App.php`.

### Sharing a public link from this PC

Run a tunnel to Apache, for example:

```
ssh -R 80:localhost:80 serveo.net
```

The tunnel prints a public `https://` address to send. That address works only while the PC, Apache, MySQL and the tunnel are all running, and it changes each time the tunnel is restarted.

## Going live later

- Set `CI_ENVIRONMENT = production`, use HTTPS, and set `app.baseURL` to the real domain.
- Back up the database and `public/uploads/`, which holds the posters and gallery photos.
- This is a PHP and MySQL application, so it can't be hosted on GitHub Pages. It needs PHP hosting.

## Styles (Tailwind CSS)

The public pages use Tailwind CSS v4, compiled ahead of time, so the server only needs PHP.
After changing `resources/css/site.css` or any class in `app/Views/site/`, rebuild and commit the output:

```
npm install          # first time only
npm run build:css    # writes public/assets/css/site.css
npm run watch:css    # rebuilds on every save while you work
```

## Project layout

```
app/Controllers/        public pages (Home, Programs, Gallery, Enquiry, Seo)
app/Controllers/Admin/  admin screens
app/Models/             programs, gallery, enquiries, settings, users
app/Views/site/         public templates      app/Views/admin/  admin templates
app/Helpers/site_helper.php   settings, WhatsApp links, formatting helpers
resources/css/site.css  Tailwind source: theme + components (builds public/assets/css/site.css)
public/assets/          site.css (built, committed) / site.js (scroll film), admin.css / admin.js
public/frames/          the 360-frame dance film (desktop and mobile sets)
public/uploads/         admin uploads (not in git)
```

The 4K source footage (`Dancer_4K/`, `Dancer_4K mobile/`) is kept out of git.
