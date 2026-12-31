# Project Vault features and roadmap

[Back to the project guide](README.md) · Reviewed 31 December 2026

The first section describes features implemented in the repository. The roadmap proposes a development order. It does not set release dates or confirm a production rollout.

## Available now

| Area | What users can do |
| --- | --- |
| Dashboard | See parent, website and role totals, login coverage, frontend and backend link coverage, and the latest backend status distribution. |
| Navigation | Collapse the sidebar, browse parent folders with website counts, use the sticky header and switch between light and dark themes. |
| Website list | Switch between grid and list views, search by website, domain, branch or role, filter by health and login availability, and sort by name, login count or earliest expiry. |
| Preferences | Keep theme, desktop sidebar and layout choices in the current browser. Use keyboard shortcuts and the mobile navigation drawer. |
| Project organization | Group websites under parents, save notes and GitHub links, and track domain and hosting renewals at both levels. |
| Website details | Open a read-only page with the eye icon. View domains, previous Vercel links, backend URLs, platforms, repositories, branches, notes, roles and expiry badges. Copy or open saved links. |
| Editing | Admins can edit websites and parent projects, manage role logins and delete websites. Version checks reject stale changes. |
| Credentials | Store encrypted project data and hashed account passwords. Admins can copy individual credentials and temporarily reveal saved passwords. |
| Access control | Sign in as the owner or a single read-only viewer. Admins can block and unblock the viewer. The server checks permissions on protected requests. |
| Notifications | Open the bell for expiry reminders and failed backend checks in the current dashboard scope. Follow an alert to a record or check history. |
| Backend monitoring | Check or wake eligible services, inspect the last 10 results per website, see response times and failures, and optionally wake a backend when opening its frontend. |
| Scheduling | Configure up to four wake times per parent on selected weekdays in India time. Exclude individual websites and check the worker heartbeat. |

## Current limits

- **Monitoring** uses supported HTTPS Render subdomains and the configured Abasthan host. The default health path is `/api/v1/health`. A saved result describes the last check. It cannot establish continuous uptime.
- **Renewals** use manually entered dates. Notifications appear inside the dashboard and do not send email or messages.
- **Access** covers the whole vault. The viewer can read notes and role names. The server withholds role login identifiers and passwords. The [permission table](README.md#access) describes each action.
- **Deployment history** currently uses a labeled note for a previous Vercel URL. There is no deployment timeline or provider sync.

## Proposed roadmap

### 1. Protect access and make recovery reliable

- [ ] Add two-factor authentication and recovery codes for administrators.
- [ ] Lock inactive sessions without treating background health polling as user activity.
- [ ] Record sign-ins, access changes, credential reveals and destructive actions in an audit log without storing secret values.
- [ ] Add encrypted backups and a tested restore process. Document how to recover the application key separately.
- [ ] Add a recycle bin with a recovery period and explicit permanent deletion.
- [ ] Add a password generator and weak or reused password warnings.

### 2. Expand account management

- [ ] Let admins invite, reset, disable and remove multiple viewer accounts.
- [ ] Assign access by parent project and separate permissions for notes, deployments and credentials.
- [ ] Show active sessions and allow admins to revoke individual sessions.
- [ ] Add expiring, revocable sharing for selected credentials with an access history.

### 3. Improve monitoring and alerts

- [ ] Run scheduled availability checks independently of wake requests. Track downtime, recovery and incident duration.
- [ ] Chart historical uptime and response times over selectable date ranges.
- [ ] Support multiple approved health endpoints per website.
- [ ] Detect SSL certificate expiry and look up domain renewal dates where supported. Retain manual overrides.
- [ ] Add email and Telegram notifications with delivery preferences, duplicate suppression and recovery messages.

### 4. Organize projects and deployments

- [ ] Add project status, tags, favorites and separate development, staging and production environments.
- [ ] Store previous deployment URLs in dedicated fields and keep a dated release history.
- [ ] Integrate GitHub and Render for repository and deployment status.
- [ ] Add protected API key, environment variable and database connection records with separate permissions.
- [ ] Add client contacts, tasks, bug tracking, project documentation and attachments.
- [ ] Track renewal costs and summarize infrastructure expenses by month and project.

### 5. Improve usability and scale

- [ ] Add cross-project search and saved filters.
- [ ] Reduce full-vault reads and decryption during monitoring and dashboard refreshes.
- [ ] Add browser tests for mobile navigation, keyboard access, theme contrast, clipboard behavior and viewer permissions.
- [ ] Explore an installable web app that keeps sensitive vault data out of offline caches.

When a feature ships, move it into **Available now**, revise the relevant limitation and update the [project guide](README.md) if the workflow changes.
