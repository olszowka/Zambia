# Zambia Version 2.3 Release Notes

## Changes since release 2.2

### Bug Fixes
* Edit Session no longer logs "Undefined array key" PHP warnings for `panelistlink` and `captionlink`, and now correctly
  displays existing Panelist Link and Caption Link values. Previously, those fields always appeared blank, so saving the
  session with `PANELIST_LINK` or `CAPTION_LINK` enabled would erase any stored links.
* Create/Edit Session now checks the Duration field and shows a clear message for invalid input instead of failing
  with a database error (e.g. "Incorrect time value: ':30'"). When durations are entered as h:mm, a value with the
  hour left blank such as ":30" is now accepted as 0:30.
* Fix small issues not visible to the user with `EditCustomText.php`.
* Fix mangled variable name in `email_functions.php`.
* Core KonOpas/ConClár extract shouldn't use 2nd title.
* Fix typo in custom text tag name
* Behavior of formatted and plain text descriptions of sessions rationalized.  Edits of plain text when HTML_SESSION enabled will no longer be silently dropped.

### New Features
* On Panel Interests page, add session portion moved to bottom of page
* On Panel Interests page, the ranking-scale instructions and the label above each session's comments box can now
  be customized with Custom Text (page "Panel Interests", tags `ranking_scale` and `comments_label`)
 
### Invisible code cleanup
* Remove redundant calls to fetch custom text and change query to prepared

## Application Notes

1) 

### db_name.php

### Schema Patches

#### 79_panel_interests_custom_text.sql

Just apply this patch as normal. It adds two inactive Custom Text entries for the Panel Interests page, each holding
the page's current built-in text: `ranking_scale`, the ranking-scale instructions at the top of the page, and
`comments_label`, the label above each session's comments box. While an entry is inactive (or missing), the page
shows the built-in default text. To customize either one, edit the entry and make it active.
