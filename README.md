# Zambia
Convention scheduling tool originally developed for Arisia. Now used by several other conventions.
Zambia tracks sessions (events, panels, and anything that needs to be scheduled),
participants, and rooms.

## Features
* Track sessions, rooms, and participants
* Comprehensive conflict checking
* Participants log in to enter availability, provide biography, etc.
* Reports for various departments such as technical services and hotel liaison
* Includes interface to KonOpas/ConClár, free tools for publishing the schedule

## Requirements
* PHP 8.2, 8.3, or 8.4 (with the `xsl` and `mbstring` extensions)
* Apache (Should be able to run on other web servers than can handle PHP and MySQL, but not tested)
* MySQL (Tested on 8.0 & 9.0.1) or MariaDB (Tested on 10.11.13)
* SMTP connection for use as mail relay (only if you want to send email from Zambia)
  * Note, many hosts limit use of their mail relays in ways not compatible with Zambia
* Google reCAPTCHA account (If you want to allow users to reset their own passwords via email)

## Built In Dependencies
These libraries are included in the repo and should just work if you leave as is
* Client Side
  * Bootstrap 4.6.2 / 5.3.8
  * Choices 9.0.0
  * Croppie 2.6.5
  * DataTables 2.3.8
  * JQuery 3.7.1
  * Tabulator 6.5.3
* Server Side (managed with Composer in `webpages/external/composer-packages`; see the `composer.json` there)
  * Symfony Mailer 7.4
  * Guzzle 7.17

## CDN-based Dependencies
These libraries have licenses which preclude them being distributed with Zambia, so they are loaded from a CDN
* Client Side
  * TinyMCE 8.10.0

## Integrations
Other software which can work with Zambia
* ConClár [(repo)](https://github.com/lostcarpark/conclar) a free tool for publishing the schedule
* conguide [(repo)](https://github.com/pselkirk/conguide), a tool for producing a printable pocket program in InDesign from Zambia, including a schedule grid
* KonOpas [(repo)](https://github.com/dpmott/konopas) a free tool for publishing the schedule
* ConTroll [(site)](https://controll-reg.org) [(repo)](https://github.com/MichaelRafferty/ConTroll), a registration system

## Installation
See [Installation](Install/INSTALL.md)

## Configuration
See [Configuration](Documentation/Configuration.md)<br />
Check out the [wiki](https://github.com/olszowka/Zambia/wiki)

## More Information
Check out the [wiki](https://github.com/olszowka/Zambia/wiki)

Join the Slack team. Create an issue in this repo if you have no other way to reach me to request an invitation.
