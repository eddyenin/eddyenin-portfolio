#!/usr/bin/env bash
#
# Creates the GitHub repository and the Vercel project, connects them, and
# starts the first deployment. Run once from the project root:
#
#   bash scripts/setup.sh [repository-name] [public|private]
#
set -euo pipefail

name="${1:-portfolio}"
visibility="${2:-public}"
vercel() { npx --yes vercel@69 "$@"; }

[ -f artisan ] || { echo "Run this from the project root."; exit 1; }
case "$visibility" in public|private) ;; *) echo "Visibility must be public or private."; exit 1 ;; esac
for tool in git gh npx php node; do
    command -v "$tool" >/dev/null || { echo "$tool is not installed. On a Mac: brew install $tool"; exit 1; }
done

gh auth status >/dev/null 2>&1 || gh auth login --web --git-protocol https --scopes workflow
# GitHub refuses a push that contains workflow files unless the login allows it.
gh auth status 2>&1 | grep -q workflow || gh auth refresh --hostname github.com --scopes workflow
gh auth setup-git
vercel whoami >/dev/null 2>&1 || vercel login

if ! git rev-parse --verify HEAD >/dev/null 2>&1; then
    echo "Making the first commit"
    [ -d .git ] || git init -q -b main
    git add -A
    git commit -q -m "Laravel portfolio with Vercel deployment"
fi
git branch -M main

echo "Creating the GitHub repository"
if git remote get-url origin >/dev/null 2>&1; then
    echo "  origin already exists, keeping it"
else
    gh repo create "$name" "--$visibility" --source=. --remote=origin
fi

echo "Creating the Vercel project"
if [ ! -f .vercel/project.json ]; then
    vercel project add "$name" || echo "  Couldn't create it. If you already have a project called $name, it will be used."
    vercel link --yes --project "$name"
fi
[ -f .vercel/project.json ] || { echo "The folder isn't linked to Vercel. Run: npx vercel@69 link"; exit 1; }
read_id() { node -p "JSON.parse(require('fs').readFileSync('.vercel/project.json', 'utf8')).$1"; }

echo "Setting APP_KEY on Vercel"
key="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
printf '%s' "$key" | vercel env add APP_KEY --environment production,preview --yes \
    || echo "  Not added. If APP_KEY is already set, that's fine."

echo "Saving the deployment secrets on GitHub"
read_id orgId | tr -d '\n' | gh secret set VERCEL_ORG_ID
read_id projectId | tr -d '\n' | gh secret set VERCEL_PROJECT_ID
echo
echo "Create a token at https://vercel.com/account/settings/tokens"
token=""
while [ -z "$token" ]; do
    read -rsp "Paste the token HERE and press Enter (nothing will show): " token
    echo
    if [ -n "$token" ] && ! vercel whoami --token "$token" >/dev/null 2>&1; then
        echo "Vercel didn't accept that token. Copy it again and retry."
        token=""
    fi
done
printf '%s' "$token" | gh secret set VERCEL_TOKEN
unset token

echo "Pushing to GitHub, which starts the first deployment"
git push -u origin main
echo "Follow it with: gh run watch"
