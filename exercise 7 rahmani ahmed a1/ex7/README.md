# TD 3 - Exercise 7: AJAX use case

## Use case: automatic saving of attendance (no reload, no "Save" button)

### Description
On the session page, as soon as the professor ticks or unticks "Present" or
"Participated" for a student, the new state is sent to the server in the background
with AJAX (`save_attendance.php`). A small indicator in the student's row shows
"Saving...", then "Saved ✓", or an error message if the server cannot be reached.

### What it brings to the user (the professor)
- **No data loss:** every click is already saved, even if the professor closes the tab
  or the connection drops at the end of the session.
- **No page reload:** the professor keeps their place in a long table, as well as the
  current search and sort.
- **Immediate feedback per student:** saved / error, so the professor knows exactly
  what was recorded.
- **Lighter exchanges:** one small request per change instead of re-sending the whole page.

### Files
- `index.html`: session page (attendance table).
- `ex7.js`: the jQuery code of the use case.
- `save_attendance.php`: server side, receives the data and answers in JSON.
- `style.css`: basic styling.
