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
org="$(read_id orgId)"
project="$(read_id projectId)"
address="https://api.vercel.com/v9/projects/$project"
case "$org" in team_*) address="$address?teamId=$org" ;; esac

token=""
while [ -z "$token" ]; do
    read -rsp "Paste the token HERE and press Enter (nothing will show): " token
    echo
    # Drop anything copied along with the token, such as spaces or a time.
    token="$(printf '%s' "$token" | tr -d '[:space:][:cntrl:]')"
    case "$token" in *vcp_*) token="vcp_${token#*vcp_}" ;; esac
    token="${token%%[^A-Za-z0-9_-]*}"
    [ -n "$token" ] || { echo "Nothing was pasted. Try again."; continue; }

    # The header goes in on standard input, so the token isn't in the process list.
    code="$(printf 'header = "Authorization: Bearer %s"\n' "$token" | curl -s -o /dev/null -w '%{http_code}' -K - "$address" || true)"
    case "$code" in
        200) echo "Vercel accepted the token." ;;
        000) echo "Couldn't reach Vercel. Check your connection and try again."; token="" ;;
        404) echo "The token works, but it can't see this project (404). Create one with your full account as its scope."; token="" ;;
        *) echo "Vercel answered $code. Read ${#token} characters, starting with ${token:0:4}. Create a new token with your full account as its scope."; token="" ;;
    esac
done
printf '%s' "$token" | gh secret set VERCEL_TOKEN
unset token

echo "Pushing to GitHub, which starts the first deployment"
git push -u origin main
echo "Follow it with: gh run watch"
