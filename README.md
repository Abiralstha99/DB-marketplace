# DB Marketplace

A marketplace application for students to buy and sell items such as textbooks
and other course-related goods.

## Planned Core Functionalities

### Students

1. **Create and manage listings**
   - Create listings for items they want to sell.
   - Add a title, description, price, condition, category, and images.
   - Edit or remove their own listings.
   - Mark listings as sold.

2. **Search and browse listings**
   - Browse available listings.
   - Search by keyword.
   - Filter by category, price range, or condition.
   - Sort results by newest or lowest price.

3. **Make and respond to offers**
   - Send offers on listings.
   - Accept, reject, or counter offers as a seller.
   - Track the status of each offer.

4. **Message other users**
   - Send and receive messages about a specific listing.
   - Coordinate pickup or meetup details.

5. **Favorite listings and review sellers**
   - Save listings to a watchlist.
   - After a completed transaction, leave the other user a 1–5 star rating and
     written review.

6. **Report inappropriate content**
   - Report a listing or user that violates marketplace guidelines.

### Administrators

1. **Manage reports**
   - View a queue of listings and users reported by students.
   - Review the report reason and anonymized reporter information where
     appropriate.
   - Dismiss reports, edit or remove listings, or escalate issues.

2. **Manage user accounts**
   - Search for student accounts.
   - View a user's listings, offers, reviews, and report history.
   - Warn, suspend, ban, or reinstate accounts.

3. **View marketplace statistics**
   - View dashboard statistics such as:
     - New listings per week
     - Items sold
     - Open reports

## Project Structure

Every page a browser opens is a PHP file in the project root. Shared code,
templates, static files and database files live in the folders beside them.

```text
DB-marketplace/
├── deals.php                   # My Deals: Buy and Sell tabs for offers and your listings
├── index.php                   # Home page and listing pages (?action=...)
├── login.php                   # Log in form
├── logout.php                  # Log out
├── assets/                     # Static files, linked with relative paths
│   ├── css/style.css
│   └── images/gettysburg-logo.png
├── util/                       # Shared PHP functions, one file per feature
│   ├── auth.php                # Session, login, logout, requireLogin()
│   ├── dashboard.php           # Home page listings, search and category filter
│   ├── listings.php            # Create, edit and delete listings
│   ├── offers.php              # Offer queries for My Deals
│   └── storage.php             # Cloudinary photo upload and delete
├── views/
│   ├── partials/               # header.php and footer.php, used by every page
│   └── users/                  # Page bodies that index.php loads for each action
├── database/
│   ├── migrations/             # Updates for databases made from older schemas
│   ├── db_backup_proj2.sql     # phpMyAdmin export of the team database
│   ├── db_connect.example.php  # Copy to db_connect.php (not committed)
│   ├── erd.dbml                # ER diagram source (paste into dbdiagram.io)
│   ├── schema.sql              # CREATE TABLE statements for the current schema
│   └── seed.sql                # Sample data
├── landing-page-src/
│   └── LandingPage.png         # Landing page design
├── composer.json               # PHP libraries (Cloudinary, phpdotenv)
├── docker-compose.yml          # Local MySQL for development
├── package.json                # npm packages (Bootstrap)
└── README.md
```

### Where new code goes

- **A new page:** either add an `action` to `index.php` with its page body in
  `views/users/` (how the listing pages work), or add a `.php` file in the
  project root that includes the header and footer itself (how `login.php`
  works). Add a link to it in the nav bar in `views/partials/header.php`.
- **Database queries:** a function in `util/`, in the file for that feature.
  Start a new file for a new feature. Each function takes `$db`, the
  connection made in `database/db_connect.php`.
- **Styles and images:** `assets/css/style.css` and `assets/images/`. Link
  them with relative paths such as `assets/css/style.css`, never starting
  with `/`, so the site also works from a subfolder such as `~username/` on
  the class server.
- **Schema changes:** add a dated SQL file to `database/migrations/` (like
  `20261126_cloudinary_listing_images.sql`), then update `database/schema.sql`
  and `database/erd.dbml` to match.

## Local development

Configure `database/db_connect.php` as described below, then open an SSH tunnel
to the database before starting the PHP server. Keep the tunnel running while
using the project:

```sh
ssh -N -L 3307:cray.cs.gettysburg.edu:3306 <username>@cs101.cs.gettysburg.edu
```

Replace `<username>` with your CS account username. In a second terminal, run
the local PHP server from the project root:

```sh
php -S localhost:8000
```

Then open <http://localhost:8000>.

## Database connection

Pages connect to the team database through `database/db_connect.php`. That file
holds a password, so it is in `.gitignore` and each person keeps their own copy:

```sh
cp database/db_connect.example.php database/db_connect.php
```

Then set `$user` and `$pass` in the copy to your class database login. Never put
a real password in the template. The example connects to `127.0.0.1` on port
`3307`; keep these values when using the SSH tunnel above. The tunnel forwards
local port `3307` to the database server's port `3306`.

To use the connection, load the file at the top of a page. It creates `$db`, a
PDO connection:

```php
include_once(__DIR__ . "/database/db_connect.php"); // from a project-root PHP page
```

A fresh clone does not include `db_connect.php`, so every copy that has to run,
such as the one on the class server or the submitted folder, needs this setup
too. The database server may not accept connections from a personal laptop. If
the connection fails or times out, test on the class server.

## Photo uploads (Cloudinary)

`util/storage.php` uploads listing photos to Cloudinary. Posting a listing with
a photo needs two things that are not committed:

1. The PHP libraries listed in `composer.json`. Install
   [Composer](https://getcomposer.org/), then run this from the project root to
   create `vendor/`:

   ```sh
   composer install
   ```

2. A `.env` file in the project root with the team's Cloudinary login. Copy
   the example file, then replace the placeholder with the real value:

   ```sh
   cp .env.example .env
   ```

   ```text
   CLOUDINARY_URL=cloudinary://<api_key>:<api_secret>@<cloud_name>
   ```

`.env` holds a secret, so it is in `.gitignore`. Never commit it. Every other
page, and posting a listing without a photo, works without this setup.

## Local database (Docker)

The class server's database is often unreachable from a laptop, even on campus.
For day-to-day work, run a local copy in Docker. It is MySQL 8.0 (the same
version as the class server) and uses the same database name, `f26_anrt`.
On first start with an empty volume, Docker imports
`database/schema.sql` and then the sample data in `database/seed.sql`.

1. Install and open [Docker Desktop](https://www.docker.com/products/docker-desktop/).
2. Start the database from the project root:

   ```sh
   docker compose up -d
   ```

3. In your `database/db_connect.php`, use the local login from
   `docker-compose.yml`:

   ```php
   $server = "127.0.0.1";
   $port   = 3307;
   $user   = "marketplace";
   $pass   = "marketplace-dev";
   $dsn    = "mysql:host=$server;port=$port;dbname=$dbase";
   ```

4. Run `php -S localhost:8000` and log in with a test account from
   `database/seed.sql` (password `CampusMarket-Test-2026`).

The local database only listens on this computer, so its login is not a secret
and is not your class server login.

To discard your local data and reload the committed schema and sample data:

```sh
docker compose down -v && docker compose up -d
```

`docker compose down` without `-v` stops the database and keeps your data.

Use port 3307 for only one thing at a time: either this container or an SSH
tunnel to the class server.

### Changing the schema

`database/schema.sql` and `database/erd.dbml` define the current schema. SQL migrations
in `database/migrations/` update databases created from earlier versions.

For an existing Docker volume with the legacy image table, start the database
and run this migration once from the project root. It removes the old image
placeholders and preserves existing listings.

```sh
docker compose exec -T db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysql -u "$MYSQL_USER" "$MYSQL_DATABASE"' \
  < database/migrations/20261126_cloudinary_listing_images.sql
```

## Test accounts

After importing `database/seed.sql`, use one of these sample accounts to sign in.
The same password is used for every sample user:

```text
Password: CampusMarket-Test-2026

Admin:     test.dwhitfield@gettysburg.edu
Student:   test.alindqvist@gettysburg.edu
Suspended: test.rbrandt@gettysburg.edu
Banned:    test.dvasquez@gettysburg.edu
```

These credentials are for the sample data only. Never reuse this password for a
real account.
