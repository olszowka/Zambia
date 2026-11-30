# Zambia Version 2.3 Release Notes

## Changes since release 2.2

### Bug Fixes
* On Send Email to Participants, going back from the verify step to edit the email no longer empties the Body box
* processEmailQueue.php no longer crashes on a queued message that has a CC address
* On Send Email to Participants, an invalid recipient address is now skipped instead of still being sent (or queued)
  to the CC address

### New Features
* PHP 8.4 is now supported and tested, in addition to 8.2 and 8.3
* On Panel Interests page, add session portion moved to bottom of page
* On Panel Interests page, the ranking-scale instructions and the label above each session's comments box can now
  be customized with Custom Text (page "Panel Interests", tags `ranking_scale` and `comments_label`)
 
### Invisible code cleanup
* Remove redundant calls to fetch custom text and change query to prepared
* Replace Swift Mailer 5.4.8 (abandoned upstream, and noisy with deprecation warnings on PHP 8.4) with Symfony
  Mailer 7.4
* Upgrade Guzzle 7.8.1 to 7.17.0. Guzzle and Symfony Mailer now live together in
  `webpages/external/composer-packages/`, managed with Composer

## Application Notes

1) The `webpages/external/swiftmailer-5.4.8` and `webpages/external/guzzlehttp-guzzle-7.8.1` directories have been
   replaced by `webpages/external/composer-packages`. If you deploy by copying files rather than with git, delete the
   two old directories. No changes to the `SMTP_*` settings in `db_name.php` are needed: `SMTP_PROTOCOL` keeps its
   meaning ("SSL" = implicit TLS, usually port 465; "TLS" = STARTTLS, required; blank = no encryption).

### db_name.php

### Schema Patches

#### 79_panel_interests_custom_text.sql

Just apply this patch as normal. It adds two inactive Custom Text entries for the Panel Interests page, each holding
the page's current built-in text: `ranking_scale`, the ranking-scale instructions at the top of the page, and
`comments_label`, the label above each session's comments box. While an entry is inactive (or missing), the page
shows the built-in default text. To customize either one, edit the entry and make it active.
