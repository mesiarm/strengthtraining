#!/usr/bin/env bash
# Run from the project root (Git Bash): bash deploy/deploy.sh
set -euo pipefail

SERVER=root@2.28.79.172
KEY=$HOME/.ssh/id_hetzner
APP=/var/www/trening.mesiarm.sk

npm run build

# Tracked and new files (never .env or the local database) plus the built assets.
{ git ls-files -co --exclude-standard | while read -r f; do [ -e "$f" ] && echo "$f"; done; find public/build -type f; } |
    tar -czf - -T - |
    ssh -i "$KEY" "$SERVER" "mkdir -p $APP && cd $APP && rm -rf app config database lang resources routes public/build && tar -xzf - && bash deploy/server-setup.sh"
