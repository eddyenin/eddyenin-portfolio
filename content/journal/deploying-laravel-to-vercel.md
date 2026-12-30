---
title: Deploying Laravel to Vercel
summary: How this site gets from a pull request to production.
date: 2026-12-30
draft: true
---

This is a sample post. While `draft` is `true` it only shows on your own machine. Rewrite it, or delete the file.

This site is a Laravel app running as a single Vercel function. GitHub Actions tests every pull request and gives it a preview address. Merging to `main` puts it live.

## What had to change

A Vercel function can only write to `/tmp`, so compiled views go there:

```php
putenv('VIEW_COMPILED_PATH=/tmp/storage/framework/views');
```

There is no database and no session, which lets the CDN cache every page.
