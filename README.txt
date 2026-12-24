# Christmas Greetings Website

A responsive Christmas greeting website for Rhadz Dwight A. Bejar, with a glassmorphism design, automatic photo carousel, snowfall, guest message submissions, optional photo uploads, and a public Christmas wall.

## Included
- `index.php` — website interface
- `api.php` — PHP endpoint for saving and displaying visitor messages/photos
- `assets/` — your four uploaded images
- `data/messages.json` — message storage (protected by `.htaccess`)
- `uploads/` — visitor photo uploads (PHP execution blocked by `.htaccess`)

## Run locally
1. Install a PHP-enabled local server such as XAMPP, WAMP, or Laragon.
2. Copy the entire `christmas_greetings_website` folder into the server's web root (for WAMP, usually `C:\wamp64\www\`).
3. Make sure PHP has the `fileinfo` extension enabled. The `mbstring` extension is recommended.
4. Ensure the web server can write to `data/` and `uploads/`.
5. Open `http://localhost/christmas_greetings_website/`.

You can also run PHP's built-in server from this folder with `php -S localhost:8000`, then visit `http://localhost:8000`.

## Publish online
Upload the whole folder to a PHP-enabled hosting account. Keep `data/` and `uploads/` writable by PHP. Use HTTPS. The included `.htaccess` protections are for Apache hosting; configure equivalent access restrictions if your host uses another web server.

## Important before public launch
- Visitor submissions are displayed publicly on the Christmas wall. Tell visitors not to submit private or sensitive information.
- This starter version does not include moderation, spam protection, or an admin dashboard. For a high-traffic public launch, add CAPTCHA/rate limiting and a moderation queue.
- Back up `data/messages.json` and `uploads/` regularly.
- To change your display name or brand text, edit the variables near the top of `index.php`.
