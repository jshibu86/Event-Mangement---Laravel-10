# Festiva headless website: connect Laravel 10 and Next.js

This pack adds a **Website** section to your existing Festiva (Laravel 10) admin, plus a small public, read-only API.
The Next.js site (separate zip) shows that content. Visitors never touch your admin or your database.

```
Admin edits in Laravel ──► MySQL tables (site_*)
                              │
Visitor ──► Next.js ──GET──► /api/v1/site/settings|services|reviews|events   (public, read-only, no prices)
        ──► Contact form ──POST──► /api/v1/site/contact ──► saved as a message (admin sees it, status "new")
Admin replies ──► e-mail to the visitor (Reply-To = admin) ──► reply saved in the thread

Admin saves anything ──► Laravel POSTs  <site>/api/revalidate  (secret header) ──► Next.js refreshes those pages
```

What the admin can edit (menu **Website**): all page texts and images (hero, stats, about, headings, contact details, social links, footer, SEO),
services, previous events with photo galleries, reviews (optionally linked to an event), and the contact messages inbox.
There is no price field anywhere, in the database, API or website.

> This pack was written against a generic Laravel 10 layout and syntax-checked, but I could not run it inside your real app.
> Follow section 8 (smoke test) once, and send me any error you see.

---

## 1. What is in the pack

| Folder | Goes to | Purpose |
|---|---|---|
| `app/`, `config/`, `database/`, `resources/views/website/` | Festiva root (copy as they are) | Models, controllers, mail, migration, seeder, admin views |
| `install/*.txt` | **Not copied.** Read them | Small edits to 4 existing files |

## 2. Copy the files

Unzip the pack over your Festiva folder (it only adds new files; nothing existing is overwritten):

```bash
# from the folder that contains the zip
unzip -o festiva-headless-backend.zip -d /path/to/Event-Mangement---Laravel-10
```

## 3. Edit four existing files

1. **`routes/api.php`**: paste the block from `install/routes-api.php.txt` inside your `v1` group, with the two `use` lines at the top.
   Route names become `api.v1.site.*`.
2. **`routes/web.php`**: paste `install/routes-web.php.txt` inside your `auth` group (plus the `use` lines).
3. **`resources/views/layouts/app.blade.php`**: add the **Website** link from `install/layout-menu.blade.txt` to the navbar. It shows a red count of unread messages.
4. **`config/cors.php`**: change `allowed_origins` as described in `install/cors.php.txt` (the contact form is sent by the visitor's browser).

Add the variables from `install/env.txt` to `.env`:

```env
SITE_FRONTEND_URL=http://127.0.0.1:3000
SITE_REVALIDATE_SECRET=<run: php -r "echo bin2hex(random_bytes(32));">
SITE_PUBLIC_URL=http://localhost:3000
CORS_ALLOWED_ORIGINS=http://localhost:3000
```

## 4. Database, images, demo data

```bash
php artisan migrate
php artisan storage:link                       # skip if you already ran it
php artisan db:seed --class=SiteSeeder         # demo content + demo photos
php artisan config:clear && php artisan route:clear
```

`SiteSeeder` is safe to run again: it only fills what is missing, so it never overwrites your edits.
Uploaded images go to `storage/app/public/site/...` and are served from `APP_URL/storage/...`, so **`APP_URL` in `.env` must be the real address of Laravel** (for example `http://localhost:8000`), or images will point to the wrong place.

With Docker, prefix every command with `docker compose exec app`.

## 5. Contact messages and replies

### 5.1 Flow
1. Visitor sends the form (name, email, optional mobile number, optional subject, message). A hidden `website` field catches bots; limits are 5 per minute per IP and 30 per day.
2. It appears in **Website → Messages** with status **New** (and the red count in the menu).
3. Open it, write the reply, **Send**. The e-mail goes to the visitor with *Reply-To* set to the admin's address, and the reply is stored in the thread.
4. If sending fails (wrong mail settings), the reply is kept with an error and a **Resend** button appears. Nothing is lost.
5. Status can be set to New / Open / Replied / Closed.

### 5.2 Optional "new message" alert
In **Website → Content → Contact**, fill **Notify e-mail**. Each new message is then e-mailed to that address after the visitor's request has finished, so a mail problem never breaks the form. It is not shown on the public site.

### 5.3 Mail settings (important)
Replies use Laravel's normal mailer through `app/Support/SiteMailer.php`.
If Festiva keeps the Gmail/SMTP values in `.env`, nothing to do. If Festiva reads them from a **Settings** screen in the database and applies them at runtime
(search the project: `grep -rn "MAIL_\|mailtrap\|mail.mailers" app/ config/`), call that same helper inside `SiteMailer::send()` before `Mail::to(...)`. The comment in the file marks the place.
Test with a reply to your own address before going live.

## 6. Public API (for reference)

All under `/api/v1/site`, JSON, no token. Responses are `{ "data": ... }`.

| Method | URL | Returns |
|---|---|---|
| GET | `/settings` | all public texts/images grouped: brand, hero, stats, about, home, pages, contact, social, footer, seo |
| GET | `/services` | active services, ordered |
| GET | `/reviews` | active reviews (featured first) |
| GET | `/events` | active previous events (cover, date, place, photo count) |
| GET | `/events/{slug}` | one event + photos + its reviews, 404 if unknown/inactive |
| POST | `/contact` | `name, email, message` required; `phone, subject` optional. 201 ok, 422 field errors, 429 too many |

Image fields are full URLs. All text is plain text (no HTML), shown as text by the website, so the admin cannot inject scripts.
Scramble will list these routes automatically at `/docs/api`.

## 7. Instant refresh (revalidation)

Every save/delete of settings, services, reviews, events or photos queues the cache tag (`settings`, `services`, `reviews`, `events`).
After the admin's response is sent, Laravel makes **one** call: `POST {SITE_FRONTEND_URL}/api/revalidate`, header `X-Revalidate-Secret`, body `{"tags":[...]}`.
If the site is down, the admin is not affected; the website then refreshes by itself within an hour. Failures are written to `storage/logs/laravel.log`.

## 8. Smoke test (do this once)

1. Open `http://localhost:8000/api/v1/site/settings`, `/services`, `/events`: JSON with the demo data. Open one image URL from it.
2. Log in to the admin: **Website** menu → edit the hero title → Save.
3. Start the Next.js site (its README), open `http://localhost:3000`: demo content shows. Edit the title again in the admin, refresh the site: it has changed.
4. Send the contact form with a mobile number. Check **Website → Messages**, reply, and confirm the e-mail arrives.
5. Search the site for `₹`, `$`, `price`: nothing.

## 9. Production on EC2 (Amazon Linux, nginx + php-fpm)

Use **two domains**: `www.your-domain.com` (Next.js) and `api.your-domain.com` (Laravel). Both DNS A records point to the server.

**Order matters:**

1. **Laravel first.** Upload/pull the code, then on the server:
   ```bash
   cd /var/www/festiva
   composer install --no-dev --optimize-autoloader
   # .env: APP_URL=https://api.your-domain.com, SITE_FRONTEND_URL=http://127.0.0.1:3000,
   #       SITE_REVALIDATE_SECRET=<same secret>, SITE_PUBLIC_URL=https://www.your-domain.com,
   #       CORS_ALLOWED_ORIGINS=https://www.your-domain.com,https://your-domain.com
   php artisan migrate --force
   php artisan storage:link
   php artisan db:seed --class=SiteSeeder --force
   php artisan config:cache && php artisan route:cache
   sudo chown -R ec2-user:nginx storage bootstrap/cache && sudo chmod -R ug+rwX storage bootstrap/cache && sudo chmod g+s storage bootstrap/cache
   ```
   Do not change `APP_KEY` (your 2FA secrets are encrypted with it).
2. **nginx for the API** (`api.your-domain.com`): your existing Laravel server block with `server_name api.your-domain.com;`.
   Make sure `/storage/` is served (the `storage:link` symlink under `public/`), and `client_max_body_size 12M;` so photo uploads work.
3. **Swap file** (only if the server has 1 GB RAM; `next build` needs memory):
   ```bash
   sudo fallocate -l 2G /swapfile && sudo chmod 600 /swapfile && sudo mkswap /swapfile && sudo swapon /swapfile
   echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab
   ```
4. **Next.js site**: follow the README of the website zip (Node via nvm, `.env.production` with
   `NEXT_PUBLIC_API_URL=https://api.your-domain.com`, `NEXT_PUBLIC_SITE_URL=https://www.your-domain.com`, the same `REVALIDATE_SECRET`; `bash deploy/deploy.sh`; systemd; nginx block).
   Build **after** Laravel is live: the build reads the events from the API.
5. **HTTPS**:
   ```bash
   sudo dnf install -y certbot python3-certbot-nginx
   sudo certbot --nginx -d www.your-domain.com -d your-domain.com -d api.your-domain.com
   ```
6. Open the AWS security group for ports 80 and 443 only. Port 3000 stays closed; nginx reaches it on 127.0.0.1.

Updating later: Laravel as usual (`git pull`, `composer install`, `php artisan migrate --force`, `config:cache`); website with `bash deploy/deploy.sh`.
Content edits need no deployment at all.

## 10. Security notes

- The API is read-only and public by design; it exposes only active content and no prices, users, or internal ids beyond row ids.
- `/api/revalidate` needs the shared secret (constant-time compare); without it, 401.
- Uploads: jpg, jpeg, png, webp only, size limited; stored under `storage/app/public/site`.
- Contact form: validation, honeypot, per-minute and per-day limits. Message text is escaped everywhere it is displayed.
- Never commit `.env`. Keep `SITE_REVALIDATE_SECRET` long and random.

## 11. Debugging

| Symptom | Check |
|---|---|
| Site shows "Could not reach the Laravel API" | `NEXT_PUBLIC_API_URL` wrong, Laravel not running, or the server cannot reach it. `curl` the URL from the same machine |
| Pages build but photos are broken | `APP_URL` wrong, `storage:link` missing, or the API host is not the one in `NEXT_PUBLIC_API_URL` (Next only loads images from that host) |
| Contact form says "Could not reach the server" | CORS: your site's exact address (with `https://`, no trailing slash) must be in `CORS_ALLOWED_ORIGINS`; then `php artisan config:clear` |
| Admin edit does not show on the site | wait for the next visit; check `SITE_FRONTEND_URL`, that both secrets are identical, and `laravel.log` for "revalidate" |
| Revalidate returns 401 | secrets differ (look for spaces/quotes) |
| Reply shows an error + Resend | mail settings (section 5.3); read the message under the reply |
| After changing `NEXT_PUBLIC_*` nothing changed | they are baked into the build: `npm run build` and restart the service |
| `sudo journalctl -u festiva-site -n 50` | website logs on the server |
