# Myexam tools (local_myexam)

A public live sessions timetable and a contact page for myexam.ly. Works with any theme. The Myexam theme (theme_myexam) adds a home screen card, a link on the visitor landing page and footer links.

Requires Moodle 5.0 and the core BigBlueButton activity, which must be enabled.

## How live sessions work
1. Each course that has live sessions gets one BigBlueButton activity. This is a normal Moodle activity: teachers run the class there, and students find the recordings there.
2. A manager or admin adds the sessions to the timetable at `/local/myexam/schedule.php`. For each session they enter:
   - the course and its room
   - the title
   - the teacher (optional)
   - the date and time
   - the length
   - an optional weekly repeat of up to 16 weeks, saved all together or not at all

   They can change or delete any session.
3. The timetable at `/local/myexam/live.php` is public, so it can be shared on WhatsApp and Facebook. It shows the next four weeks grouped by day, with:
   - a search box
   - curriculum filters (local curriculum, IGCSE, A-Level)
   - "live now" and "starting soon" labels
4. Clicking a session opens its BigBlueButton activity. Moodle asks visitors to log in first, then the activity decides who may join.

Only sessions whose course and activity are both visible are shown. Nothing is created or changed in the courses: the timetable only points to the rooms.

**Permission:** `local/myexam:manageschedule`, given to managers by default (admins have every permission).

**Public page:** the timetable is public only when forcelogin is off and the "Public timetable" setting is on. Otherwise it needs login.

## Contact page: `/local/myexam/contact.php`
- Needs login. Visitors who are not logged in can write only when all three are true:
  - forcelogin is off
  - reCAPTCHA keys are set
  - the "Let visitors write" setting is on

  They must then answer the reCAPTCHA.
- Limited per IP address and for the whole site, per hour, counted in a database table. A scheduled task removes the counts after a week.
- Fields are cleaned so they cannot add fake lines to the e-mail. The message comes after a separator.
- Sent to the site support address, or to the address set in the settings.

## Privacy
The privacy provider declares:
- the contact counts table
- who last changed each timetable session
- the e-mail sent out of Moodle

## Settings
*Site administration › Plugins › Local plugins › Myexam tools*
