# Changelog

All notable changes to this project are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/)
and the project adheres to [Semantic Versioning](https://semver.org/).

## 0.4.0 - 2026-12-11

### Added
- An .ics file can be dropped anywhere on the page: it opens the new appointment form, filled from the file.
- The link to cancel or reschedule an appointment on the booking platform is kept as a link of the appointment ("Cancel or reschedule" in its details, until it has taken place) instead of being buried in the notes.
- The practical information of a Doctolib event (floor, lift, access code…) is offered for the notes of the place, with only the lines the place does not know yet; without a place, or if unchecked, it goes to the notes of the appointment.
- The calendar import splits a Doctolib description the same way: the link to cancel or reschedule becomes the link of the appointment, and the practical information stays in its notes.
- The event of an appointment in the Vitalog calendar carries its link to cancel or reschedule (`URL`), so the Calendar app shows it too.
- An .ics file whose event is already in Vitalog but with another date or duration offers to move the existing appointment.

## 0.3.0 - 2026-11-20

### Added
- New appointment from an .ics file (the attachment of a booking platform such as Doctolib): the form is filled with the date, the duration, the notes and the practitioner recognised in the title, word by word, without accents, case or title ("Rendez-vous chez Mme Léa Fontaine" finds "Léa Fontaine-Morel"). A title that only names the practitioner gives the reason of the last appointment with them. The place is found by name or address, else it is the practitioner's usual place, else the address of the file can become a new place in one click. The same event is never imported twice.
- The calendar import also recognises the practitioner (and their reason and usual place) the same way.
- Icons: each appointment shows an icon (tooth, heart, eye, lungs…) in the list and in its details, and each practitioner in the Practitioners page and in the practitioner filter. It comes from the practitioner's specialty, recognised in French and English ("Chirurgien-dentiste", "Kinésithérapeute", "Cardiologist"…), or else from the reason or the place ("Prise de sang", "Laboratoire…"). The practitioner form offers 23 icons to pick another one.

### Changed
- A single "Appointments" list replaces the "Upcoming", "Past" and "All" views, in one order, most recent first: upcoming appointments at the top, a "Today" divider, then past ones; the next appointment, just above the divider, is highlighted. Upcoming and past are now a "Period" filter, next to the label and practitioner filters; old links to the former views still work.

## 0.2.1 - 2026-11-05

### Changed
- Appointment details on a phone: no more in-place editing (pencil and "Add…" buttons), which was unusable on a small screen; the "Edit" button opens the full form, and empty fields show a dash. The details also use the full width, with each piece of information under a small heading.
- Notifications ("Appointment deleted", import result…) use Nextcloud's new accessible toasts, shown at the bottom of the page.

## 0.2.0 - 2026-11-03

First release on the Nextcloud App Store, signed with the app's certificate.

### Changed
- Calendar: instead of writing events into a calendar you link, Vitalog now provides its own read-only "Vitalog" calendar, generated from your appointments (like Deck's boards), in your time zone and with a reminder the day before. There is nothing to link or unlink any more, and renaming a practitioner, a place or a label shows up right away. Events already written into a linked calendar by an earlier version are left there untouched.
- Calendar import is now a one-shot action from the settings (past events included, already imported events skipped); events added to a calendar afterwards are no longer imported automatically.
- When picking a practitioner for an appointment, the ones with the most recent appointment (by its date) come first; those without any follow by name.
- The practitioners page groups them by specialty (regardless of case), those without one last.

### Fixed
- The appointment list can be scrolled again on a narrow screen (Nextcloud's mobile styles let it grow past the screen).

### Added
- The Vitalog calendar is named "🩺 Vitalog" and green by default; its name and colour (among the colours of the labels) are set in the settings. Renaming it or changing its colour in the Calendar app changes the settings too. On upgrade, a name or colour already set in the Calendar app is kept.
- A practitioner can have a usual place. Picking them for an appointment fills an empty place with it (in the form, also when the place came from the previously picked practitioner); a place picked by hand is never replaced. On upgrade, practitioners whose appointments were all at one place get it as their usual place.
- The appointment list shows a heading at each change of year, kept at the top while scrolling.
- The title (reason) of an appointment can be edited straight from its details.
- Practical information on places (intercom, door code, floor…), shown in the appointment details.
- An optional price on appointments, set or changed straight from the details like the notes. It is stored in cents without a currency.
- The practitioner, place and notes of an appointment can be set or changed straight from its details, without opening the edit dialog.
- The specialty of a practitioner is picked among the ones already used, or typed to add a new one.
- Searching the appointment list and the selects ignores accents and case ("helene" finds "Hélène").
- The labels of an appointment can be added, created and removed from its details.
- The label color is picked with Nextcloud's color picker (the one of the Calendar app), with any color allowed; the label text turns black or white to stay readable.

## 0.1.0

First release.

### Added
- Appointments with date, duration, reason, notes, practitioner and place; "upcoming" and "past" depend only on the date.
- Practitioners and places, created once or on the fly, reused everywhere.
- Optional link of a practitioner to a card of the Contacts app, with a "Vitalog appointments" action in the contacts menu.
- Labels (optional colour) that group appointments across practitioners and places, with a label and a practitioner filter.
- Documents attached from the user's Nextcloud files.
- Calendar mirroring with a reminder the day before. A calendar is linked in the settings and cannot be changed without unlinking it
  first; unlinking keeps or deletes the events, and linking the same calendar again finds them again. Only creating, changing or
  deleting an appointment writes to the calendar. Optional import of events added to the calendar, and one-shot import of the events
  already in it, when linking. Labels are written as event categories.
- The view, selection and filters live in the URL: browser back / forward, reload and shared links work.
- `occ vitalog:purge` erases all the data the app stored, to be run before removing it.
- English and French interface.
