# Project Vault

Project Vault keeps related websites, deployment links, role logins, renewal dates and backend health results together. It uses Laravel 13, Blade and MongoDB.

See [Features and roadmap](FEATURES.md) for the current feature list, limitations and proposed work.

## Using the vault

1. Choose **New parent** to group related websites. Select the parent in the sidebar to see its websites, renewal reminders and monitoring schedule.
2. Choose **Add website** to save frontend and backend URLs, hosting platforms, Git branches, repositories, expiry dates and notes. Save the website before adding role logins.
3. Use the **eye** to read website details and the **pencil** to edit them. Expand the key button to see roles. Admins can copy a login or password without displaying the password.
4. Open the **bell** for overdue renewals, renewals due within 30 days and failed backend checks. Select a backend status to see its recent history.

To show an earlier Vercel deployment alongside the live domain, put the previous URL on its own line in website notes using this format.

```text
Previous Vercel URL: https://example-store.vercel.app
```

The live domain comes from the frontend URL field. The previous deployment link comes from the labeled note. Editing or removing that line changes what appears on the details page.

## Access

| Capability | Super admin | Viewer |
| --- | --- | --- |
| Browse projects, website details, notes and role names | Yes | Yes |
| Search, filter, sort and view recorded health results | Yes | Yes |
| See saved login identifiers or reveal and copy passwords | Yes | No |
| Create, edit or delete records | Yes | No |
| Run backend checks, wake services or edit schedules | Yes | No |
| Block or unblock the viewer | Yes | No |

**Notes are visible to viewers.** Keep passwords in the dedicated password fields. Website URLs and notes can be read by anyone with viewer access.

On the dashboard, an admin can open **Viewer access** in the sidebar to see the existing viewer's email and status. Choose **Block viewer** to deny new sign-ins and revoke existing sessions on their next request. Blocking cannot erase information already displayed. **Unblock viewer** allows a fresh sign-in with the existing password.

The vault currently supports one owner and one viewer. The access control appears only when a viewer account exists. There is no viewer creation screen yet.

## Keyboard shortcuts

| Key | Action |
| --- | --- |
| `B` | Toggle navigation |
| `T` | Switch light and dark themes |
| `?` | Show available shortcuts |
| `Esc` | Close a dialog or the mobile menu |
| `/` | Focus website search on the dashboard |
| `G` / `L` | Switch between grid and list layouts |
| `N` | Open dashboard notifications |

## Local setup

Use PHP 8.4 with the MongoDB extension, Composer and a reachable MongoDB server. For a fresh checkout, install dependencies and create a local environment file if one does not exist.

```sh
composer install
test -f .env || cp .env.example .env
```

Set `MONGODB_URI` and `MONGODB_DATABASE` in `.env`. The example configuration points to local MongoDB on port 27017. Check the target database before creating accounts.

**For a new, empty vault only**, generate an application key and create the first admin. Replace the example email and enter the password at the hidden prompt.

```sh
php artisan key:generate --no-interaction
php artisan vault:create-admin admin@example.test
```

For an existing vault, restore its original `APP_KEY`. Replacing it can make encrypted records unreadable. Keep the key backed up separately from the database and keep credentials out of Git. The MongoDB owner takes precedence over the legacy owner password file.

Start the web server and scheduler in separate terminals.

```sh
php artisan serve --host=127.0.0.1 --port=8018 --no-interaction
```

```sh
php artisan schedule:work --no-interaction
```

Open the address printed by the web server. The scheduler processes backend checks and scheduled wakes. The optional [local launcher](start-local) runs both processes. If local MongoDB is offline, the launcher expects a machine-local executable at `storage/app/private/mongod`, which Git does not include.

## Tests

Use an isolated MongoDB test server. The feature tests create and drop randomly named test databases. Set `VAULT_TEST_URI` to override the default local connection.

```sh
php artisan test --compact --no-interaction
```

## Render deployment

[render.yaml](render.yaml) defines the Docker service. [start-render](start-render) starts Apache and the Laravel scheduler together. Configure `APP_KEY`, `MONGODB_URI` and `MONGODB_DATABASE` in the service environment. The health check uses `/up`. Scheduled work requires a running worker and pauses when the service sleeps.
