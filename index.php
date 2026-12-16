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
    $entry = \tool_sahak\api::retrieve($deleteid, $courseid);
    \tool_sahak\api::delete($entry->id);
    redirect($url);
}

$course = $DB->get_record_sql(
    'SELECT id, shortname, fullname FROM {course} WHERE id = :id',
    ['id' => $courseid],
    MUST_EXIST
);

/** @var \tool_sahak\output\renderer $output */
$output = $PAGE->get_renderer('tool_sahak');
echo $output->header();
echo $output->render(new \tool_sahak\output\entries_list($course, $url));
echo $output->footer();
