#!/usr/bin/env bash
# Second half of the first run of bin/local-up: settings, extensions, configuration, test data.
set -euo pipefail
cd "$(dirname "$0")/.."
run() { docker compose -f local/docker-compose.yml exec -T -u www-data -e HOME=/tmp web "$@"; }

echo "Settings: development mode, Goonj's extensions folder, email to the stand-in..."
run cv api4 Setting.set +v environment=Development
run cv api4 Setting.set '{"values":{"extensionsDir":"/var/www/html/wp-content/civi-extensions","extensionsURL":"http://localhost:8080/wp-content/civi-extensions"}}'
# Email goes to the Mailpit stand-in over SMTP (outBound_option 0 = SMTP).
run cv api4 Setting.set '{"values":{"mailing_backend":{"outBound_option":"0","smtpServer":"mail","smtpPort":"1025","smtpAuth":"0"}}}'
# Payments: CiviCRM's own Dummy processor, in test and live mode, so no real card or Razorpay call.
run cv api4 PaymentProcessor.create '{"values":{"name":"Dummy","payment_processor_type_id:name":"Dummy","is_test":0,"domain_id":1,"user_name":"dummy","is_active":1}}' >/dev/null
# No calls home: CiviCRM's version pingback job, extensions feed and News dashlet are off.
run cv api4 Job.update '{"where":[["api_action","=","version_check"]],"values":{"is_active":false}}' >/dev/null
run cv api4 Dashboard.update '{"where":[["name","=","blog"]],"values":{"is_active":false}}' >/dev/null
# Goonj's own theme and block plugin. Wordfence, WP Mail SMTP and Sentry stay off: they call out.
run wp theme activate goonj-crm >/dev/null
run wp plugin activate goonj-blocks user-role-editor user-switching >/dev/null
# Goonj's theme sends everyone to the home page to sign in, and production keeps that
# page in its database. Here the home page is WordPress's own sign-in form.
home=$(run wp post create --post_type=page --post_status=publish --post_title='Sign in' --post_name=sign-in \
  --post_content='<!-- wp:loginout {"displayLoginAsForm":true} /-->' --porcelain)
run wp option update show_on_front page >/dev/null
run wp option update page_on_front "$home" >/dev/null
# Pretty links, as production has them: Goonj's Razorpay payment page sends donors to
# /civicrm/contribute/transact/ when they have paid. WordPress's standard .htaccess
# (git ignores it) lets Apache hand those addresses to WordPress.
run wp rewrite structure '/%postname%/' >/dev/null
cat > .htaccess <<'HTACCESS'
# BEGIN WordPress (local copy, written by local/setup.sh)
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteBase /
RewriteRule ^index\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.php [L]
</IfModule>
# END WordPress
HTACCESS
# The WordPress page CiviCRM's public pages hang off.
run wp post create --post_type=page --post_status=publish --post_title=CiviCRM --post_name=civicrm --post_content='[civicrm]' >/dev/null
run cv api4 Setting.set '{"values":{"wpBasePage":"civicrm"}}' >/dev/null
run cv flush

echo "Extensions (core ones production uses, then Goonj's folder)..."
run cv ext:enable search_kit org.civicrm.afform org.civicrm.afform_admin civi_campaign civi_contribute civi_event civi_mail civi_report \
  civicrm_admin_ui civicrm_search_ui civiimport financialacls message_admin authx
run cv ext:enable de.systopia.eck de.systopia.xcm org.civicoop.civirules org.civicoop.emailapi cityselector \
  com.cividesk.apikey net.ourpowerbase.qrcodecheckin uk.co.vedaconsulting.mosaico theisland dashboardrefresh
run cv ext:enable com.coloredcow.civirazorpay civiglific goonjcustom
# Production's configuration: an extension mounted only into this copy (local/README.md).
run cv ext:enable goonj_local_config
# The configuration deployed with the code, when local/.env names its folder (README).
if run test -f wp-content/civi-extensions/goonj_config/info.xml; then run cv ext:enable goonj_config; fi

echo "Configuration from code (managed entities)..."
run cv flush
run cv api4 Managed.reconcile >/dev/null
run cv scr local/scripts/local-missing-columns.php

echo "Production's other configuration (production-snapshot.json, in the private configuration folder)..."
run cv scr local/scripts/local-apply-snapshot.php 2>&1 | grep -v Deprecation
run cv scr local/scripts/local-apply-contribution-pages.php 2>&1 | grep -v Deprecation
run cv scr local/scripts/local-apply-cities.php 2>&1 | grep -v Deprecation
echo "Production's back office: menus, searches, forms, groups, access rules (about 35 minutes the first time)..."
run cv scr local/scripts/local-apply-backoffice.php 2>&1 | grep -v Deprecation
run cv scr local/scripts/local-razorpay-test.php 2>&1 | grep -v Deprecation
# The snapshot carries production's settings; keep this copy's own.
run cv api4 Setting.set '{"values":{"environment":"Development","mailing_backend":{"outBound_option":"0","smtpServer":"mail","smtpPort":"1025","smtpAuth":"0"}}}' >/dev/null
run cv flush

echo "Test data (no real people)..."
run cv scr local/scripts/local-test-data.php
