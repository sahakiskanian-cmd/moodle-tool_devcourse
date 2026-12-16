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

namespace tool_sahak\external;

use context_course;
use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use moodle_url;
use tool_sahak\output\entries_list;

/**
 * Web service tool_sahak_get_entries_list: data for the template tool_sahak/entries_list.
 *
 * @package    tool_sahak
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class get_entries_list extends external_api {
    /**
     * Describes the parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Course id'),
        ]);
    }

    /**
     * Return the data to render the list of entries of a course.
     *
     * @param int $courseid
     * @return array
     */
    public static function execute(int $courseid): array {
        global $PAGE;
        ['courseid' => $courseid] = self::validate_parameters(self::execute_parameters(), ['courseid' => $courseid]);

        $context = context_course::instance($courseid);
        self::validate_context($context);
        require_capability('tool/sahak:view', $context);

        $course = get_course($courseid);
        $url = new moodle_url('/admin/tool/sahak/index.php', ['id' => $courseid]);
        $PAGE->set_url($url);
        $output = $PAGE->get_renderer('tool_sahak');
        return (new entries_list($course, $url))->export_for_template($output);
    }

    /**
     * Describes the return value.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'courseid' => new external_value(PARAM_INT, 'Course id'),
            'coursename' => new external_value(PARAM_RAW, 'Formatted course name'),
            'contents' => new external_value(PARAM_RAW, 'HTML of the table of entries'),
            'addlink' => new external_value(PARAM_URL, 'Url to add a new entry', VALUE_OPTIONAL),
        ]);
    }
}
