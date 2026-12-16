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
    $entry = \tool_sahak\api::retrieve($id);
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

$form = new \tool_sahak\form\entry($url, ['context' => $context]);
$entry = file_prepare_standard_editor(
    $entry,
    'description',
    \tool_sahak\api::editor_options($context),
    $context,
    'tool_sahak',
    \tool_sahak\api::FILEAREA,
    $id ?: null
);
$form->set_data($entry);

$returnurl = new moodle_url('/admin/tool/sahak/index.php', ['id' => $courseid]);
if ($form->is_cancelled()) {
    redirect($returnurl);
} else if ($data = $form->get_data()) {
    // Use the id and course checked above, never the posted ones: they could point to another course.
    $data->id = $id;
    $data->courseid = $courseid;
    if ($id) {
        \tool_sahak\api::update($data);
    } else {
        \tool_sahak\api::insert($data);
    }
    redirect($returnurl);
}

echo $OUTPUT->header();
echo $OUTPUT->heading($title);
$form->display();
echo $OUTPUT->footer();
