# DB Marketplace

A marketplace application for students to buy and sell items such as textbooks
and other course-related goods.

## Planned features

- **Students** can create and manage listings, browse and filter items, exchange
  offers, save favorites, leave reviews, and report content.
- **Administrators** can review reports, moderate listings and accounts, and
  view marketplace statistics.

## Stretch goals

- **Buyer–seller messaging**. Start a private conversation from a listing to
  ask questions or discuss pickup.
- **In-app notifications**. Alert users when they receive a message or an offer,
  or when an offer they made changes status.

## Project structure

```text
DB-marketplace/
├── index.php                    # Dashboard, listing details, and listing management
├── admin.php                    # Admin dashboard, reports, and user management
├── deals.php                    # My Deals and offer handling
├── login.php                    # Sign-in form and authentication
├── logout.php                   # Sign out
├── views/
│   ├── partials/                # Shared header and footer
│   └── users/
│       ├── dashboard.php        # Browse and search listings
│       ├── listing_detail.php   # Individual listing and offer form
│       └── listings.php         # Add and edit listing form
├── util/                        # Shared auth, admin, listing, offer, and storage logic
├── assets/                      # Stylesheet and Gettysburg logo
├── database/
│   ├── db_connect.example.php   # Template for the local PDO configuration
│   ├── schema.sql               # Current MySQL schema
│   ├── seed.sql                 # Sample data for fresh installs
│   ├── erd.dbml                 # Database diagram source
│   ├── migrations/              # Updates for existing databases
│   └── db_backup_proj2.sql      # Historical database export
├── landing-page-src/            # Landing page design reference
├── docker-compose.yml           # Local MySQL service
├── composer.json                # PHP dependencies
└── package.json                 # Frontend dependency manifest
```

## Run locally

Use PHP with the PDO MySQL extension. From the project root, create the local
database configuration if you do not already have one.

```sh
cp database/db_connect.example.php database/db_connect.php
```

Both options use host `127.0.0.1`, port `3307`, and database `f26_anrt`.
Set `$user` and `$pass` in your ignored `database/db_connect.php` file
for the option you choose.

### Option A — Docker

Start Docker and run:

```sh
docker compose up -d
```

Use the `MYSQL_USER` and `MYSQL_PASSWORD` values from
[docker-compose.yml](docker-compose.yml). On first start with an empty volume,
MySQL imports [schema.sql](database/schema.sql) and [seed.sql](database/seed.sql).
Run `docker compose down` to stop the local database while keeping your data.

### Option B — Gettysburg SSH tunnel

Replace `YOUR_CS_USERNAME` with your Gettysburg CS username and keep the
terminal running while you use the app.

```sh
ssh -N -L 3307:cray.cs.gettysburg.edu:3306 YOUR_CS_USERNAME@cs101.cs.gettysburg.edu
```

Use your assigned class MySQL credentials in `database/db_connect.php`.
The tunnel forwards local port `3307` to MySQL on `cray.cs.gettysburg.edu`.

> [!NOTE]
> Docker and the SSH tunnel both use local port `3307`. Run one at a time.

### Start the app

From the project root, run the PHP server in a separate terminal.

```sh
php -S localhost:8000
```

Open [http://localhost:8000](http://localhost:8000) and sign in with a
[test account](#test-accounts) for your database.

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

## Database migrations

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

### Professor demo

Use the passwords set for these accounts, shared separately.

| Role | Email |
| --- | --- |
| Admin | `admin@gettysburg.edu` |
| Student | `alex@gettysburg.edu` |

### Fresh Docker database

On a fresh import of `database/seed.sql`, the seeded admin and student use the
sample password `CampusMarket-Test-2026`.

```text
Admin:     test.dwhitfield@gettysburg.edu
Student:   test.alindqvist@gettysburg.edu
Suspended: test.rbrandt@gettysburg.edu
Banned:    test.dvasquez@gettysburg.edu
```

These credentials are for the sample data only. Never reuse this password for a
real account.
