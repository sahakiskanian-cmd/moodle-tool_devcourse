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
 * Callbacks for tool_sahak.
 *
 * @package    tool_sahak
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Adds this plugin to the course navigation ("More" menu).
 *
 * @param navigation_node $navigation The navigation node to extend
 * @param stdClass $course The course object
 * @param context $context The course context
 */
function tool_sahak_extend_navigation_course(navigation_node $navigation, stdClass $course, context $context): void {
    if (!has_capability('tool/sahak:view', $context)) {
        return;
    }
    $navigation->add(
        get_string('pluginname', 'tool_sahak'),
        new moodle_url('/admin/tool/sahak/index.php', ['id' => $course->id]),
        navigation_node::TYPE_SETTING,
        get_string('pluginname', 'tool_sahak'),
        'tool_sahak',
        new pix_icon('icon', '', 'tool_sahak')
    );
}
