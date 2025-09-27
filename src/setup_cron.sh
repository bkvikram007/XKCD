#!/bin/bash

# Absolute path to PHP and cron.php
PHP_PATH=$(which php)
CRON_FILE=$(realpath cron.php)

CRON_JOB="0 9 * * * $PHP_PATH $CRON_FILE"

# Avoid duplicates
( crontab -l 2>/dev/null | grep -v -F "$CRON_FILE" ; echo "$CRON_JOB" ) | crontab -

echo "✅ CRON job scheduled: XKCD comic will be sent every day at 9:00 AM"
