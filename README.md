# Portfolio

A Laravel 13 portfolio with no database. Every page also exists as JSON: add `.json` to its address.

## Run it locally

```bash
composer run setup
composer run dev
```

You need PHP 8.3 or newer, Composer and Node 22 or newer.

## Edit the content

| What | Where |
| --- | --- |
| Name, intro, email, links, projects, experience, skills, achievements | `config/portfolio.php` |
| Journal posts | A Markdown file in `content/journal`. The file name becomes the address. |
| Colours and type | The variables at the top of `resources/css/app.css` |

Anything left empty stays off the site. `php artisan portfolio:check` lists what's missing. Posts with `draft: true` only show locally.

The three headline lines are sized to fill the page width. If you change the words, adjust the `font-size` of `.line-1`, `.line-2` and `.line-3`.

## Put it online

```bash
bash scripts/setup.sh portfolio public
```

This needs the [GitHub CLI](https://cli.github.com). It creates the repository and the Vercel project, stores the secrets and pushes `main`. You'll be asked to sign in to both services and paste a Vercel token.

After that:

- **A pull request** runs the tests and gets its own preview address.
- **A push to `main`** runs the tests and goes live if they pass.

To have each release checked once it's live, set the site's address:

```bash
gh variable set PRODUCTION_URL --body "https://your-site.vercel.app"
```

To undo a release, run `npx vercel rollback`.

### Doing it by hand

Add these under Settings, Secrets and variables, Actions on GitHub:

| Secret | Value |
| --- | --- |
| `VERCEL_TOKEN` | From https://vercel.com/account/settings/tokens |
| `VERCEL_ORG_ID` | `orgId` in `.vercel/project.json`, after `npx vercel link` |
| `VERCEL_PROJECT_ID` | `projectId` in the same file |

Add `APP_KEY` on Vercel for production and preview, using the output of `php artisan key:generate --show`.

## How it runs on Vercel

`api/index.php` starts Laravel inside one function, using the community [vercel-php](https://github.com/vercel-community/php) runtime. Vercel doesn't support PHP officially through this route, so check that project before upgrading PHP.

- Only `/tmp` is writable, and it doesn't last. Use outside storage for uploads.
- There are no sessions or cookies, so the CDN caches pages until the next deployment. Restore the middleware in `bootstrap/app.php` before adding a form.
- Queue workers and the scheduler don't run there.
