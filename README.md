# moodle-tool_sahak

Admin tool plugin written while following the Moodle Academy "Moodle development" course.
Each course section is released as a new version and tagged (`v1.0`, `v1.1`, …).

## Installation

Place this folder at `public/admin/tool/sahak` in your Moodle (5.3+) code and run the upgrade,
either by logging in as admin or with:

    php admin/cli/upgrade.php

## Changelog

* 1.0 - Plugin skeleton: version.php, language file, icons, README and GitHub Actions workflow.
* 1.1 - "Hello world" page (index.php).
* 1.2 - Page uses the theme header and footer and reads the course id parameter.
* 1.3 - Link to the plugin in the course navigation (lib.php callback).
* 1.4 - Display the course name using the Data manipulation API ($DB).
* 1.5 - Database table tool_sahak (install.xml + upgrade steps) and a table of entries (core_table\sql_table).
* 1.6 - Capabilities tool/sahak:view and tool/sahak:edit; the page requires login and runs in the course context.
* 1.7 - Form to add and edit entries (Forms API), with unique name validation.
* 1.8 - Delete entries (protected with sesskey and capability check).
* 1.9 - Behat acceptance tests for adding, editing and deleting entries.
* 2.0 - All database access moved to \tool_sahak\api, covered by PHPUnit tests.
* 2.1 - Description with rich text editor and embedded files (File API, pluginfile callback).
* 2.2 - Output API: renderable/templatable class, plugin renderer and mustache template.
* 2.3 - JavaScript (AMD module) asks for confirmation before deleting an entry.
* 2.4 - Events entry_created, entry_updated, entry_deleted; observer removes entries of deleted courses.
* 2.5 - Web services tool_sahak_delete_entry and tool_sahak_get_entries_list; entries are deleted with AJAX
  and the list is re-rendered from the template in JavaScript.
* 2.6 - Privacy API: null provider, the plugin stores no personal data.
