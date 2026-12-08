# Festiva Website: Deployment Guide

Deploy the headless Next.js 15 website on the **same Amazon Linux EC2 server** that already runs the Laravel 10 backend.

This guide covers both storage modes. Follow **5A** if images are stored on the server's local disk, or **5B** if they are stored on **S3**. Every error we hit during the first deployment is listed in [Troubleshooting](#10-troubleshooting) with its fix.

> **Placeholders.** Replace these everywhere: `YOUR_SERVER_IP`, `your-domain.com`, `YOUR_BUCKET`, `YOUR_REGION`, and `/var/www/festiva` (the Laravel folder).

---

## 1. How it fits together

```
Browser ──► Nginx :80   ──► PHP-FPM ──► Laravel (API + admin)
        └─► Nginx :8080 ──► Next.js on 127.0.0.1:3000 (the website)

Next.js ──► NEXT_PUBLIC_API_URL /api/v1/site/...      reads all website content
Laravel ──► http://127.0.0.1:3000/api/revalidate      refreshes the website after admin edits
Browser ──► Laravel (contact form) and image host     needs CORS and public image URLs
```

The website has no database. All content comes from Laravel, so **Laravel must be working first**.

---

## 2. Choose your public addresses

|               | Option A: IP + port (testing) | Option B: domain (launch)                                                   |
| ------------- | ----------------------------- | --------------------------------------------------------------------------- |
| Laravel (API) | `http://YOUR_SERVER_IP`       | `https://api.your-domain.com`                                               |
| Website       | `http://YOUR_SERVER_IP:8080`  | `https://your-domain.com`                                                   |
| HTTPS         | No                            | Yes (certbot)                                                               |
| DNS needed    | No                            | A records for `your-domain.com`, `www` and `api` pointing to the Elastic IP |

Below, **API URL** and **SITE URL** mean the values from your chosen column. Option A is fine for testing, but browsers show "Not secure" and form data is not encrypted, so use Option B for a public launch.

---

## 3. Prerequisites

- Amazon Linux 2023 (commands use `dnf`; on Amazon Linux 2 use `yum`).
- 1 GB RAM or more. On 1 GB, add swap (step 6.1) or the build is killed.
- Laravel already running and reachable in a browser.
- AWS **security group** inbound rules: 22 (SSH), 80, 443 (Option B), and **8080** (Option A).
  **Never open 3000.** Next.js only listens on localhost, and Nginx is the only public entry.
- Node.js **18.18 or newer** (this guide uses Node 20).

---

## 4. Step 1: Backend (Laravel) must serve the website API

### 4.1 Deploy the headless backend code

The routes, controllers, models and migrations for the website API must be on the server, not only on your PC. Use `git pull`, or upload with `scp`. Then:

```bash
cd /var/www/festiva
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan db:seed --class=SiteSeeder --force     # default website content
php artisan optimize:clear
```

Back up the database before seeding if the server holds real data. Check that the seeder uses `updateOrCreate()`. With plain `create()`, running it twice duplicates the content.

### 4.2 Verify the API (must return 200 with JSON)

```bash
php artisan route:list --path=api/v1/site
curl -i http://YOUR_SERVER_IP/api/v1/site/settings     # or https://api.your-domain.com/...
```

Do not continue until this returns `HTTP/1.1 200 OK`. `npm run build` calls this API to prerender pages, so a 404 or 500 here stops the build.

### 4.3 Laravel `.env` variables

Generate one shared secret:

```bash
php -r "echo bin2hex(random_bytes(32));"
```

Add to `/var/www/festiva/.env`:

```dotenv
APP_URL=<API URL>                           # e.g. http://YOUR_SERVER_IP

# Laravel calls Next.js on the same machine (keep 127.0.0.1:3000)
SITE_FRONTEND_URL=http://127.0.0.1:3000

# Same value as REVALIDATE_SECRET in the Next.js env file
SITE_REVALIDATE_SECRET=<the generated secret>

# Public address of the website (used by the "Open the website" button)
SITE_PUBLIC_URL=<SITE URL>                  # e.g. http://YOUR_SERVER_IP:8080

# Browser origins allowed to call the API. Exact match: scheme + host + port, no trailing slash
CORS_ALLOWED_ORIGINS=<SITE URL>             # Option B: https://your-domain.com,https://www.your-domain.com
```

Apply it:

```bash
php artisan config:clear && php artisan config:cache
```

---

## 5. Step 2: Choose where images are stored

Pick **one** of the two paths below. In both, `MEDIA_DISK` in Laravel's `.env` decides which disk is used.

### 5A. Local storage (files on the server)

Simplest option. Files live on the EC2 disk, so back them up, and they are lost if the instance is replaced.

**Laravel `.env`:**

```dotenv
MEDIA_DISK=public
APP_URL=<API URL>          # image URLs are built from this, so it must be the real address
```

**Commands:**

```bash
cd /var/www/festiva
php artisan storage:link
sudo chmod -R 775 storage bootstrap/cache
# make sure the user PHP-FPM runs as can write to storage/ (often nginx or apache):
# sudo chown -R ec2-user:nginx storage bootstrap/cache
php artisan config:clear && php artisan config:cache
```

**What to expect:**

- Image URLs look like `<API URL>/storage/site/...`.
- Next.js already allows that host, because `next.config.ts` allows the host in `NEXT_PUBLIC_API_URL`. No extra image host is needed.
- Images uploaded on your PC exist only on your PC. **Upload them again in the production admin.**
- If rows were created while `MEDIA_DISK=s3`, they still point to S3. Re-upload those images too.

### 5B. S3 storage

Files live in an S3 bucket, so they survive a server rebuild and can be served from AWS.

**1. Install the S3 driver:**

```bash
cd /var/www/festiva
composer require league/flysystem-aws-s3-v3 "^3.0"
```

**2. `config/filesystems.php`**: add the `media_disk` line and both S3 disks:

```php
'media_disk' => env('MEDIA_DISK', 'public'),

'disks' => [
    // ...existing disks (local, public)

    's3' => [ // private files (bills, invoices)
        'driver' => 's3',
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION'),
        'bucket' => env('AWS_BUCKET'),
        'url' => env('AWS_URL'),
        'endpoint' => env('AWS_ENDPOINT'),
        'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
        'throw' => false,
    ],

    's3_public' => [ // same bucket, public images (website content, logo, photos)
        'driver' => 's3',
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION'),
        'bucket' => env('AWS_BUCKET'),
        'visibility' => 'public',
        'throw' => true,
    ],
],
```

If you skip `s3_public` on the server, the API fails with `Disk [s3_public] does not have a configured driver`.

**3. Laravel `.env`:**

```dotenv
MEDIA_DISK=s3
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=YOUR_REGION          # must be the bucket's region
AWS_BUCKET=YOUR_BUCKET
```

Then `php artisan config:clear && php artisan config:cache`.

**4. Make only the website images public.** In the S3 console, open the bucket, then **Permissions**:

1. **Block public access**: click Edit and untick **only the two "bucket policy" options**. Leave the two ACL options ticked. Save.
2. **Bucket policy**:

```json
{
    "Version": "2012-10-17",
    "Statement": [
        {
            "Sid": "PublicReadWebsiteImages",
            "Effect": "Allow",
            "Principal": "*",
            "Action": "s3:GetObject",
            "Resource": "arn:aws:s3:::YOUR_BUCKET/site/*"
        }
    ]
}
```

Keep the `/site/*` prefix. Opening the whole bucket would make private files such as expense bills readable by URL.

**5. Test one image:** open an image URL from the API in a browser tab. It should display. If you see an XML `AccessDenied` page, step 4 is not finished.

**6. Allow the S3 host in Next.js:** see `next.config.ts` in step 6.5. Without it, images stay blank even though the S3 URL works.

**Notes for S3:**

- Image URLs look like `https://YOUR_BUCKET.s3.YOUR_REGION.amazonaws.com/site/...`.
- If uploads fail with `AccessControlListNotSupported`, your bucket has ACLs disabled. Remove the `'visibility' => 'public'` line from `s3_public` and rely on the bucket policy.
- Spatie stores the disk name on every media row. Switching `MEDIA_DISK` later does not move old files.

---

## 6. Step 3: Install and build the website

### 6.1 Add swap (only on 1 GB servers)

```bash
sudo fallocate -l 2G /swapfile && sudo chmod 600 /swapfile
sudo mkswap /swapfile && sudo swapon /swapfile
echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab
```

### 6.2 Install Node with nvm

```bash
sudo dnf install -y git
curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.40.1/install.sh | bash
source ~/.bashrc
nvm install 20
node -v && which node       # write down the path, you need it in step 7.1
```

Node and Next.js are separate things: Next.js 15 is installed inside the project, and Node 20 is the runtime it needs (18.18 or newer).

### 6.3 Get the code

```bash
sudo mkdir -p /var/www/festiva-site
sudo chown ec2-user:ec2-user /var/www/festiva-site
git clone https://github.com/jshibu86/Event-Mangement-Website-nextjs15.git /var/www/festiva-site
cd /var/www/festiva-site
```

For a private repository, use a personal access token or a deploy key.

### 6.4 Next.js environment file

Create `/var/www/festiva-site/.env.production` (Next.js also reads a plain `.env`; use one file, not both with different values):

```dotenv
NEXT_PUBLIC_API_URL=<API URL>            # no trailing slash, no /api or /public
NEXT_PUBLIC_SITE_URL=<SITE URL>          # must include :8080 for Option A
REVALIDATE_SECRET=<same secret as SITE_REVALIDATE_SECRET in Laravel>
```

`NEXT_PUBLIC_*` values are baked in at build time, so **rebuild after changing them**.

Check that both secrets match without printing them:

```bash
grep '^SITE_REVALIDATE_SECRET' /var/www/festiva/.env | cut -d= -f2 | sha256sum
grep '^REVALIDATE_SECRET' /var/www/festiva-site/.env.production | cut -d= -f2 | sha256sum
```

The two hashes must be identical.

### 6.5 `next.config.ts` (allow image hosts)

Next.js only optimizes images from hosts listed here. Replace the whole file with this version:

```ts
import type { NextConfig } from "next";

const api = process.env.NEXT_PUBLIC_API_URL
    ? new URL(process.env.NEXT_PUBLIC_API_URL)
    : null;

const nextConfig: NextConfig = {
    poweredByHeader: false,
    images: {
        remotePatterns: [
            // Laravel address from NEXT_PUBLIC_API_URL (needed for local storage)
            ...(api
                ? [
                      {
                          protocol: api.protocol.replace(":", "") as
                              "http" | "https",
                          hostname: api.hostname,
                          port: api.port,
                          pathname: "/**",
                      },
                  ]
                : []),

            // S3 bucket (needed only for S3 storage, safe to leave in otherwise)
            {
                protocol: "https" as const,
                hostname: "YOUR_BUCKET.s3.YOUR_REGION.amazonaws.com",
                pathname: "/**",
            },
        ],
    },
};

export default nextConfig;
```

- **Local storage:** the first entry covers your images. Delete the S3 entry, or leave it.
- **S3 storage:** keep both entries and fill in the real bucket and region. The `const api = ...` line must stay above `nextConfig`, or the build fails with `api is not defined`.
- A new image host later (for example CloudFront) needs another entry and a rebuild.

### 6.6 Build

```bash
cd /var/www/festiva-site
npm ci
npm run build
```

Don't run `npm audit fix --force`. It can upgrade packages across major versions and break the build.

---

## 7. Step 4: Run it permanently

### 7.1 systemd service

Create `/etc/systemd/system/festiva-site.service`. Replace the node path with the output of `which node`:

```ini
[Unit]
Description=Festiva website (Next.js)
After=network.target

[Service]
Type=simple
User=ec2-user
WorkingDirectory=/var/www/festiva-site
Environment=NODE_ENV=production
ExecStart=/home/ec2-user/.nvm/versions/node/v20.20.2/bin/node node_modules/next/dist/bin/next start -p 3000 -H 127.0.0.1
Restart=always
RestartSec=5

[Install]
WantedBy=multi-user.target
```

```bash
sudo systemctl daemon-reload
sudo systemctl enable --now festiva-site
sudo systemctl status festiva-site --no-pager
curl -I http://127.0.0.1:3000          # expect 200 OK
```

### 7.2 Nginx

**Option A (IP + port)**: create `/etc/nginx/conf.d/festiva-site.conf`:

```nginx
server {
    listen 8080;
    server_name _;

    location / {
        proxy_pass http://127.0.0.1:3000;
        proxy_http_version 1.1;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";
    }
}
```

**Option B (domain)**: same file, but use `listen 80;` and `server_name your-domain.com www.your-domain.com;`.

```bash
sudo nginx -t && sudo systemctl reload nginx
curl -I http://127.0.0.1:8080          # Option A: expect 200 OK
```

### 7.3 Security group (Option A)

In the AWS console (check the region), go to EC2, then your instance, then the **Security** tab, then the security group, then **Edit inbound rules**. Add **Custom TCP, port 8080, source `0.0.0.0/0`**. Do not add port 3000.

### 7.4 HTTPS (Option B)

```bash
sudo dnf install -y certbot python3-certbot-nginx
sudo certbot --nginx -d your-domain.com -d www.your-domain.com
sudo certbot --nginx -d api.your-domain.com      # if the API has no certificate yet
```

After HTTPS works, make sure the `.env` values in steps 4.3 and 6.4 use `https://`, then rebuild.

---

## 8. Step 5: Verify

1. Open the **SITE URL**. Pages and images should load.
2. Submit the contact form with the browser console open (F12). There must be no CORS error.
3. Edit something under **Website** in the Laravel admin. Reload the site. It should update within seconds.
4. Reboot test (optional): `sudo reboot`, wait a minute, then reload. The service is enabled, so the site should return by itself.

Manual refresh of the website's cached content (reads the secret from the file, so it is never typed or pasted):

```bash
cd /var/www/festiva-site
SECRET=$(grep '^REVALIDATE_SECRET' .env.production | cut -d= -f2)
curl -s -X POST http://127.0.0.1:3000/api/revalidate \
  -H "X-Revalidate-Secret: $SECRET" \
  -H "Content-Type: application/json" \
  -d '{"tags":["settings","services","reviews","events"]}'
# expected: {"revalidated":["settings","services","reviews","events"]}
```

---

## 9. Updating later

**Website code:**

```bash
cd /var/www/festiva-site
git pull && npm ci && npm run build
sudo systemctl restart festiva-site
```

**Laravel code:**

```bash
cd /var/www/festiva
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear && php artisan config:cache
```

`optimize:clear` removes the config cache, so always run `config:cache` after it.

---

## 10. Troubleshooting

### Build: `Laravel API answered 404 for /settings`

**Cause:** the website API route does not exist on the server, or `NEXT_PUBLIC_API_URL` is wrong.
**Fix:**

```bash
cat /var/www/festiva-site/.env.production
curl -i http://YOUR_SERVER_IP/api/v1/site/settings
cd /var/www/festiva && php artisan route:list --path=api/v1/site
```

- Laravel's own HTML "404 Not Found" page means the backend code is not deployed. Do step 4.1.
- Nginx's 404 page means Nginx is not passing requests to Laravel (check `try_files $uri $uri/ /index.php?$query_string;` and the `root`).
- `npm run build` again after the `curl` returns 200.

### API returns 500: `Disk [s3_public] does not have a configured driver`

**Cause:** the server's `config/filesystems.php` has no `s3_public` disk, or the config cache is old.
**Fix:** add both S3 disks (step 5B), or use `MEDIA_DISK=public` (step 5A). Then `php artisan config:clear && php artisan config:cache`.

### Images blank: Network tab shows `/_next/image?url=...` returning 400, or `curl` shows `"url" parameter is not allowed`

**Cause:** the image host is not in `images.remotePatterns`.
**Fix:** add the host in `next.config.ts` (step 6.5), then `npm run build` and `sudo systemctl restart festiva-site`. Test:

```bash
curl -I "http://127.0.0.1:3000/_next/image?url=<URL-encoded image URL>&w=48&q=75"
```

It must return `200` with `content-type: image/...`.

### Images blank: the API returns `http://localhost/...` image URLs

**Cause:** `APP_URL` in Laravel's `.env` is wrong.
**Fix:** set `APP_URL` to the real API URL, then `php artisan config:cache`, then refresh the website cache (step 8).

### Images blank: local storage URL returns 404

**Fix:** run `php artisan storage:link`, check `ls -l public/storage`, and re-upload images that were uploaded on another machine.

### Images blank: S3 URL shows XML `AccessDenied`

**Cause:** the bucket does not allow public reads for the folder.
**Fix:** step 5B part 4. Make sure the bucket policy `Resource` matches the folder, for example `.../site/*`.

### Build error: `ReferenceError: api is not defined`

**Cause:** the `const api = ...` line was deleted from `next.config.ts` when editing.
**Fix:** use the full file from step 6.5. After a failed build the website won't start (`curl` to port 3000 is refused), so rebuild and restart.

### Browser times out on `http://YOUR_SERVER_IP:8080`, but `curl http://127.0.0.1:8080` works on the server

**Cause:** the security group does not allow port 8080.
**Fix:** step 7.3. Check the console region, and make sure you edited the security group attached to the instance. Test from Windows with `Test-NetConnection YOUR_SERVER_IP -Port 8080`.

### `502 Bad Gateway`

**Cause:** Next.js is not running on port 3000.
**Fix:**

```bash
sudo systemctl status festiva-site --no-pager
sudo journalctl -u festiva-site -n 50
sudo ss -tlnp | grep -E ':8080|:3000'
```

The service uses `-H 127.0.0.1 -p 3000`. If the build did not finish, run `npm run build` first.

### `nginx: [warn] conflicting server name "_" on 0.0.0.0:80, ignored`

**Cause:** two port-80 server blocks both use `server_name _`. It is harmless, and Nginx keeps working. To remove the warning, give the Laravel block a real `server_name`.

### Contact form fails with a CORS error

**Cause:** `CORS_ALLOWED_ORIGINS` does not match the browser origin exactly.
**Fix:** use the scheme, host and port the visitor sees, for example `http://YOUR_SERVER_IP:8080`, with no trailing slash. For a domain, include both `https://your-domain.com` and `https://www.your-domain.com`. Then `php artisan config:cache`.

### Admin edits do not appear on the website

**Cause:** the secrets do not match, or Laravel cannot reach Next.js.
**Fix:**

- Compare the two `sha256sum` hashes (step 6.4).
- `SITE_FRONTEND_URL` must be `http://127.0.0.1:3000` (not the public address).
- Check `storage/logs/laravel.log` for a failed refresh call, then `curl -I http://127.0.0.1:3000`.
- Pages also refresh by themselves after 1 hour.

### Changed `NEXT_PUBLIC_*` values but nothing changed

**Cause:** those values are baked in at build time.
**Fix:** `npm run build`, then `sudo systemctl restart festiva-site`.

### Build stops with `Killed`

**Cause:** out of memory. **Fix:** add swap (step 6.1), then build again.

### `Could not resolve host: YOUR_ELASTIC_IP`

**Cause:** the placeholder was typed literally. Use the real IP or domain.

### Uploading an image in the admin gives `413 Request Entity Too Large`

**Cause:** Nginx's default upload limit is about 1 MB.
**Fix:** in Laravel's Nginx server block add `client_max_body_size 10M;`, and set `upload_max_filesize` and `post_max_size` in `php.ini` to at least `10M`. Then restart PHP-FPM and reload Nginx.

### Uploading to S3 fails with `AccessControlListNotSupported`

**Fix:** remove `'visibility' => 'public'` from the `s3_public` disk (step 5B).

---

## 11. Security checklist

- Generate a **new secret** for production and never paste it in chats, tickets or Git. Rotate it if it was shared: update `REVALIDATE_SECRET` and `SITE_REVALIDATE_SECRET`, run `php artisan config:cache`, then `sudo systemctl restart festiva-site`.
- Keep port **3000 closed**. Only Nginx talks to Next.js.
- With S3, make only `site/*` public. Keep bills and other private files on the private `s3` disk.
- Use an IAM user with access to that one bucket only, not your root account keys.
- Keep `.env` files out of Git.
- Use HTTPS (Option B) before sharing the site publicly.

---

## 12. Command cheat sheet

```bash
# Website
sudo systemctl status festiva-site --no-pager
sudo systemctl restart festiva-site
sudo journalctl -u festiva-site -n 50
curl -I http://127.0.0.1:3000
curl -I http://127.0.0.1:8080

# Laravel
cd /var/www/festiva
php artisan config:clear && php artisan config:cache
php artisan route:list --path=api/v1/site
tail -50 storage/logs/laravel.log

# Nginx
sudo nginx -t && sudo systemctl reload nginx
sudo nginx -T | grep -nE "listen|server_name"
```
