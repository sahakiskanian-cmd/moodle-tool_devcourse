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
 * Add or edit an entry.
 *
 * @package    tool_sahak
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../config.php');

$id = optional_param('id', 0, PARAM_INT);
if ($id) {
    // Editing an existing entry.
    $entry = $DB->get_record('tool_sahak', ['id' => $id], '*', MUST_EXIST);
    $courseid = $entry->courseid;
    $urlparams = ['id' => $id];
    $title = get_string('editentry', 'tool_sahak');
} else {
    // Adding a new entry, the course is required.
    $courseid = required_param('courseid', PARAM_INT);
    $entry = (object)['courseid' => $courseid];
    $urlparams = ['courseid' => $courseid];
    $title = get_string('newentry', 'tool_sahak');
}

$url = new moodle_url('/admin/tool/sahak/edit.php', $urlparams);
$PAGE->set_url($url);

require_login($courseid);
$context = context_course::instance($courseid);
require_capability('tool/sahak:edit', $context);

$PAGE->set_pagelayout('report');
$PAGE->set_title($title);
$PAGE->set_heading(get_string('pluginname', 'tool_sahak'));

$form = new \tool_sahak\form\entry($url);
$form->set_data($entry);

$returnurl = new moodle_url('/admin/tool/sahak/index.php', ['id' => $courseid]);
if ($form->is_cancelled()) {
    redirect($returnurl);
} else if ($data = $form->get_data()) {
    $record = [
        'name' => $data->name,
        'completed' => $data->completed,
        'priority' => $data->priority,
        'timemodified' => time(),
    ];
    // Use the id checked above, never the posted one: it could point to another course's entry.
    if ($id) {
        $record['id'] = $id;
        $DB->update_record('tool_sahak', $record);
    } else {
        $record['courseid'] = $courseid;
        $record['timecreated'] = $record['timemodified'];
        $DB->insert_record('tool_sahak', $record);
    }
    redirect($returnurl);
}

echo $OUTPUT->header();
echo $OUTPUT->heading($title);
$form->display();
echo $OUTPUT->footer();
