## Comments
  - This document is still pretty rough.
  - You really want to read this whole file before doing anything.
  - Please help us improve this document. 

## 0 - Prep work

You need a server with: 
  - apache
     - Zambia might work with other web servers, but hasn't been tested on them.
  - php
     - version 8.2, 8.3, or 8.4
     - needs to have xsl and multibyte libraries installed and enabled
       (I haven't seen these missing in years)
     - the PHP libraries Zambia uses (Symfony Mailer, Guzzle) are included in the repo under
       `webpages/external/composer-packages`, so you do not need to install or run Composer
  - MySQL or MariaDB
    - MySQL versions 8 or 9
    - MariaDB version 10
[(notes)](https://github.com/olszowka/Zambia/wiki/MySQL-Issue----ONLY_FULL_GROUP_BY)
  - a mail relay to accept mail for sending via smtp
       (optional; needed only if you want to send email from Zambia)
Please test them and make sure they work.  

You need to decide on: 
  - database name          (`zambiademo` is used herein)
  - database user name     (`zambiademo` is used herein)
  - database user password (`4fandom` is used herein)
  - web install location   (`/home/petero/zambiademo` is used herein)

## 1 -  Create a database and a user

You need to have root access to the mysql instance to do this.   
If you don't please ask the person who does to do these 4 steps. 

    mysql -u root -p

    mysql> create database zambiademo character set utf8mb4 collate utf8mb4_general_ci;
    Query OK, 1 row affected (0.00 sec)

    mysql> grant all on zambiademo.* to 'zambiademo'@'localhost' 
           identified by '4fandom'; 
    Query OK, 0 rows affected (0.07 sec)

    mysql> grant lock tables on zambiademo.* to 'zambiademo'@'localhost' ;
    Query OK, 0 rows affected (0.00 sec)

    mysql> flush privileges;
    Query OK, 0 rows affected (0.31 sec)

You may want to create multiple MySQL users with each having only the necessary privileges, e.g.

 - administrator — Everything as shown above
 - php user — SELECT, INSERT, UPDATE, DELETE, and LOCK TABLES
 - backup user — SELECT and LOCK TABLES

## 2 -  Setting up the database 

You'll need the account and the database created in step 1. 

    mysql -u zambiademo -p

    mysql> use zambiademo
    Database changed

    mysql> \. EmptyDbase.sql
    Query OK ...   (snipped for sanity)

Now you have an empty database that is ready for use with Zambia.

You may apply additional scripts to add some more data.

 - `SampleDbase.sql`— contains sample configuration data you will likely want to edit.  See #10 below.  While there
 is sample data for many configuration tables that might be close to what many cons will want to use, the "rooms" table
 must be created specifically for each host facility.<br /><br />
 - `DemoDbase.sql`— contains data that would normally come from users actually using Zambia.  In particular, it
 contains two demo users: administrator user with userid 1 and password "demo" and participant user with userid 3 and
 password "demo".

## 3 - Setting up the webpages 

Checking out the html and php code. 

    cd /home/petero/
    git clone https://github.com/olszowka/Zambia.git zambiademo

Configure your webserver to serve the `webpages` directory within the repo as the root of your server/domain.

## 4 - Tweak the configuration to use your database and specify other preferences

You want to copy `db_name_sample.php` to `../db_name.php` and edit it as needed.  In other words, `db_name.php` should be in the parent
directory of Zambia(webpages), a directory which is not served by apache(or your other web server).  The file
`db_functions.php` loads this file, so you may edit the location if necessary.

## 5 -  Check it all out

    http://zambia.dreamhosters.com/ 

or whatever your URL is... 

## 6 - Ah, an account for in zambia so you can log in.  That would be useful.

Zambia may take a feed from the registration system to create and configure users.  There is code in the master
branch for integrating with ConTroll.  You'll want to reach out to the Controll developers to use that.

For creating initial users in order to configure Zambia and create users within it, 
there is a script `add_zambia_users.php` in `scripts` directory to add users.

Usage:

    php -f add_zambia_users.php input_file.csv

The input_file should have field names in first row.  See `add_user_sample_input.csv`.  If there are one or more
columns in `CongoDump` you don't care about, you may skip them entirely including skipping them from the header row.
The other fields are all required. Note, permroleid = 1 corresponds to administrator.

## 7 - Mail relay configuration

If you want to have Zambia send email for password resets and for mailmerges to various groups of users, you
need to arrange for a mail relay serving and configure Zambia to connect to it.  Consult the documentation for your
mail relay service and configure the following constants in `db_name.php`:

 - `SMTP_ADDRESS`
 - `SMTP_PORT`
 - `SMTP_PROTOCOL`
 - `SMTP_USER`
 - `SMTP_PASSWORD`
    
You may leave `SMTP_USER` and/or `SMTP_PASSWORD` blank to skip authentication if that is appropriate for your mail relay.
Likely options for `SMTP_PORT` are "587", "2525", "25", or "465".
Options for `SMTP_PROTOCOL` are "", "SSL", or "TLS".  Blank/Default is no encryption.

## 8 - reCAPTCHA

Because the mechanism for users to reset their own passwords can send email from an unauthenticated user,
that functionality is gated by reCAPTCHA to prevent bots from using it. If you will be allowing users to
reset their own passwords, do the following to configure reCAPTCHA.
 1. If you don't have one, create an account with Google reCAPTCHA. Zambia uses v2.
 2. Configure that account with the URL you'll be using to serve Zambia.
 3. Get the following parameters from the reCAPTCHA admin page and configure in db_name.php
   - `RECAPTCHA_SITE_KEY`
   - `RECAPTCHA_SERVER_KEY`

## 9 - Build Report Menus and Report Hiding

The files which specify the reports also specify the menu tree for the reports.  This mechanism makes it very easy
to rearrange the report menues or rename the reports for your convenience.  The first time you deploy Zambia and
after each time you edit any report configuration, you need to rebuild the report menus.  Zambia users with
administrative privileges will have a menu item under "Admin" called "Build Report Menus" to do this. Those same
users can also temporarily hide an individual report from one report category, or from all of them, via
"Hide from this category" / "Hide from all categories" buttons on the report category pages; hiding a report
rebuilds the report menus automatically.

Both of these write files, so beyond database permissions, the **file/directory permissions on disk** must let the
web server process (the OS user Apache/PHP runs as -- typically `www-data` on Debian/Ubuntu, `apache` on
RHEL/CentOS, or `_www` on macOS) write to:

 - `webpages/ReportMenuBS4Include.php` and `webpages/staffReportsInCategoryInclude.php` -- "Build Report Menus"
   (re)creates these two files, always under these same two names.
 - `webpages/reportsConOverrides/` -- hiding a report creates (the first time that particular report is hidden)
   or edits (thereafter) one file per hidden report in this directory. Because new reports can be hidden for the
   first time at any point, this directory needs to stay writable on an ongoing basis, not just for an initial
   setup step. If it doesn't exist or isn't writable, Zambia refuses to turn report hiding on and tells you so,
   rather than letting individual hide attempts fail silently later.

The simplest setup is to make the whole `webpages/` directory writable by the web server user, e.g.:

    sudo chgrp -R www-data webpages
    sudo chmod -R g+w webpages

If you'd rather not leave all of `webpages/` writable, you can restrict write access to just the two report-menu
files plus `reportsConOverrides/`:

    # with webpages/ still writable by the web server user, create the two files once and run
    # "Build Report Menus" (or just touch them) so they exist:
    touch webpages/ReportMenuBS4Include.php webpages/staffReportsInCategoryInclude.php
    sudo chgrp www-data webpages/ReportMenuBS4Include.php webpages/staffReportsInCategoryInclude.php
    sudo chmod g+w webpages/ReportMenuBS4Include.php webpages/staffReportsInCategoryInclude.php

    # then revoke write access to webpages/ itself
    sudo chmod g-w webpages

Two caveats with the restricted approach:
 - Any later redeploy step that deletes these gitignored generated files (`git clean -fdx`, `rsync --delete`, a
   fresh checkout, etc.) will remove them along with everything else not in git, and "Build Report Menus" will then
   fail until `webpages/` is made writable again (even temporarily) so the files can be recreated.
 - It only helps for `webpages/` itself; `reportsConOverrides/` can't be similarly locked down, since which
   report-specific files exist there isn't known in advance.

Whichever approach you use, if permissions are wrong, "Build Report Menus" fails with an explicit "Build Reports
Failed: invalid file or directory permissions" message rather than partially succeeding, so this is easy to detect
after the fact -- but it's worth setting up correctly during install so the first deploy (step 9) and any later
report changes just work.

## 10 - Configuration from the Zambia administrative UI

There are quite a few mechanisms for configuring Zambia from its administrative UI.  This UI is the "Admin" menu
which appears for all users with administrative privileges.  See [Configuration](../Documentation/Configuration.md)
for more details.

## 11 - Backups are a good thing 

If you are changing php and html files, I suggest you fork Zambia on github and commit your changes to your fork.

If you care about dbase content, see `backup_mysql` and `clean_backups` in the 
scripts directory.  You'll want to run them or something similar.   

## 12 - Wiki

More documentation, particularly about configuration, can be found on the [wiki](https://github.com/olszowka/Zambia/wiki).

## 13 - CDN

Zambia loads TinyMCE 8.10.0 (the rich text editor used for bios, session descriptions, custom text, surveys, etc.)
from the jsdelivr CDN to avoid licensing concerns.  If you need, you can override this in db_name.php to load from
another CDN or your own hosted copy.

The default URL is pinned to an exact version and protected with a Subresource Integrity hash, so what's loaded
can't change unless Zambia is updated.  If the CDN can't be reached, Zambia still works; the affected fields just
appear as plain text boxes instead of rich text editors.

**Privacy.**  Loading a file from a CDN means each user's browser contacts that CDN, which therefore sees the user's
IP address.  Under the EU and UK GDPR an IP address is personal data, and sending it to a third party without telling
users has been found unlawful (e.g. a 2022 German court ruling on embedding Google Fonts).  TinyMCE is only loaded on
pages for logged-in users, and jsDelivr is operated from within the EU, so the risk is low; but if your convention is
subject to GDPR (or to the privacy laws of Canada, Australia, New Zealand, etc.), you should either mention jsDelivr
in your privacy notice or host TinyMCE yourself.  This is not legal advice; consult your own privacy advisor if in
doubt.

**Hosting TinyMCE yourself.**  To avoid any third-party requests (or for an installation without internet access, or
with a strict Content Security Policy):
 1. Download the TinyMCE community edition zip for the same version Zambia uses (currently 8.10.0) from
    `https://download.tiny.cloud/tinymce/community/tinymce_8.10.0.zip`, or get it from the
    [TinyMCE download page](https://www.tiny.cloud/get-tiny/).
 2. Unzip it into `webpages/external/`.  This creates `webpages/external/tinymce/js/tinymce/tinymce.min.js`.
 3. In `db_name.php`, set `TINYMCE_URL` to that file's URL, relative to `webpages/`, e.g.:

        define("TINYMCE_URL", "external/tinymce/js/tinymce/tinymce.min.js");

Notes on self-hosting:
 - TinyMCE is licensed under the GPL (version 2 or later).  By serving your own copy you are distributing it, so
   keep its `license.md` file with it.
 - Your copy isn't checked against the integrity hash, and it isn't updated when you update Zambia.  When a Zambia
   release changes the TinyMCE version (see the version in `tinymce_script_tag()` in `webpages/javascript_functions.php`),
   replace your copy to match.
 - Your copy isn't tracked by git, so a redeploy step that deletes untracked files (`git clean -fdx`,
   `rsync --delete`, a fresh checkout, etc.) will remove it.

Leave `TINYMCE_URL` set to `""` (or don't define it) to use the default CDN.

## 14 - Reaching me

I can be reached via github.

   Have Fun!

&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-- PeterO
