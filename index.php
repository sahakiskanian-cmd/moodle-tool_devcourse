<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Main page of tool_sahak.
 *
 * @package    tool_sahak
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../config.php');

$courseid = required_param('id', PARAM_INT);

$url = new moodle_url('/admin/tool/sahak/index.php', ['id' => $courseid]);
$PAGE->set_url($url);

require_login($courseid);
$context = context_course::instance($courseid);
require_capability('tool/sahak:view', $context);

$PAGE->set_pagelayout('report');
$PAGE->set_title(get_string('helloworld', 'tool_sahak'));
$PAGE->set_heading(get_string('pluginname', 'tool_sahak'));

// Delete an entry if requested.
if ($deleteid = optional_param('delete', 0, PARAM_INT)) {
    require_sesskey();
    require_capability('tool/sahak:edit', $context);
    $DB->get_record('tool_sahak', ['id' => $deleteid, 'courseid' => $courseid], 'id', MUST_EXIST);
    $DB->delete_records('tool_sahak', ['id' => $deleteid]);
    redirect($url);
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('helloworld', 'tool_sahak'));
echo html_writer::div(get_string('youareviewing', 'tool_sahak', $courseid));

$course = $DB->get_record_sql(
    'SELECT id, shortname, fullname FROM {course} WHERE id = :id',
    ['id' => $courseid],
    MUST_EXIST
);
echo html_writer::div(format_string($course->fullname, true, ['context' => $context]));

// Display the entries of this course.
$table = new \tool_sahak\table\entries('tool_sahak', $courseid, $url);
$table->out(20, false);

// Link to add a new entry.
if (has_capability('tool/sahak:edit', $context)) {
    $newurl = new moodle_url('/admin/tool/sahak/edit.php', ['courseid' => $courseid]);
    echo html_writer::div(html_writer::link($newurl, get_string('newentry', 'tool_sahak')));
}

echo $OUTPUT->footer();
