# WEB 250 — asgn13: Bird photographs from an API

This project starts from the completed Assignment 12 tutorial, not a new architecture. Bird and Member CRUD, PDO, Composer, session login, personalized navigation, and role checks remain in place. Only the individual `public/bird.php` page calls the new API. No new database columns or paid service required.

## Setup

1. Place this folder inside `web250` under your MAMP/XAMPP document root. Start Apache and MySQL. Open the project folder in VS Code.
2. Run `composer install` here (not in `public`). Copy `.env.example` to `.env`, or copy your working asgn12 `.env`. Verify the host, port, database and account. Never commit `.env` or passwords.
3. Use your existing compatible birds/members schema. `sql/reference_schema.sql` is a reference; for a new empty test DB select it first in phpMyAdmin, import the schema, and optionally `sql/demo_birds.sql` once. Do not import sample rows into your course database without checking for duplicates.
4. Ensure Apache PHP has `curl`, `pdo_mysql`, and `json` available. `private/photo_cache/` must exist and be writable by PHP (not world-writable). The archive includes `.gitignore` so Git preserves the directory.
5. With your normal port 55000, browse to `http://localhost:55000/web250/asgn13/public/index.php` (replace asgn13 with the folder name, adjust port/path). Sign in with your existing test accounts; session name is now `WEB250_ASGN13`. For a new test DB, register a normal member and separate admin, then promote only the intended account using phpMyAdmin (see schema comments).
6. Follow the assignment tutorial. If a webhost cannot run Composer, install dependencies locally with the host-compatible PHP version and transfer `vendor/` privately. Configure the host's .env separately.

## Safe deployment

Use Apache (MAMP/XAMPP) with private files outside the public document root where possible. With the course's existing `/web250/asgn13/public/` layout, Apache must honor the supplied `.htaccess` restrictions: deny `.env`, `private/` (including cache), and `sql/`; do not use PHP's built-in server with the entire project as its document root. Check denied routes in a browser without exposing real credentials. Never upload sandbox folders, tests, or instructor materials. Keep real `.env`, `vendor/`, and cache contents out of Git. The production webhost needs outbound HTTPS, a working CA certificate bundle, and the PHP cURL extension. Never disable TLS verification.

## API design

One GET to iNaturalist for a scientific name on a detail page, small result limit, exact taxon match, only CC0 or CC BY photos from the documented open-data domain. Credit and original photo/license link appear beside the image. The app stores only photo metadata in a private file cache (24 hours for a hit, 15 minutes for no suitable result, 1 minute for network failure). A shared lock and one-second gate limit requests per installation. No bulk lookup, no API call from the bird list or navigation. The browser retrieves the selected image separately. If missing or unavailable, normal bird details and permissions remain intact. A photo may later be removed; alt text and the source link remain available, and the metadata expires.

### Student README questions

#### 1. Why use scientific names and http_build_query() instead of concatenating raw input?

Scientific names provide a unique identifier for each bird species and reduce ambiguity that can occur with common names. Using scientific names improves the accuracy of API search results.

http_build_query() safely URL-encodes query parameters and creates a properly formatted query string. This prevents errors caused by spaces or special characters and avoids manually concatenating values into a URL.

#### 2. What does json_decode($body, true) do, and why is results a nested array?

json_decode($body, true) converts a JSON response into a PHP associative array. This allows the application to access API data using array notation.

The results element is a nested array because the API returns multiple observations. Each observation contains additional arrays that store information such as taxon details, photos, licenses, and attribution data.

#### 3. Why check the photo license rather than the observation license?

The observation and photograph may have different licenses. The application must verify that the photograph itself is licensed for reuse. Checking the photo license ensures the displayed image meets the assignment requirements and respects the photographer's license terms.

#### 4. Why use a separate API service and a cache? What is the difference between api and cache on screen?

Using a separate API service keeps external API logic separate from page display and database code. This improves organization, maintainability, and testing.

The cache stores photo metadata locally so the application does not need to contact the API every time a bird page is viewed. This improves performance and reduces unnecessary requests.

api indicates photo information was retrieved directly from the iNaturalist API.
cache indicates photo information was loaded from the local cache instead of making a new API request.