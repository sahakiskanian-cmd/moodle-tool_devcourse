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

/**
 * Serves the files embedded in entry descriptions.
 *
 * @param stdClass $course The course object
 * @param stdClass|null $cm Course module (not used)
 * @param context $context The context of the file
 * @param string $filearea The file area
 * @param array $args Extra arguments (itemid, path, filename)
 * @param bool $forcedownload Whether or not to force download
 * @param array $options Additional options affecting the file serving
 * @return bool false if the file is not found, does not return otherwise
 */
function tool_sahak_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    if ($context->contextlevel != CONTEXT_COURSE || $filearea !== \tool_sahak\api::FILEAREA) {
        return false;
    }

    require_login($course);
    require_capability('tool/sahak:view', $context);

    // The entry must belong to this course.
    $itemid = (int)array_shift($args);
    if (!\tool_sahak\api::retrieve($itemid, $course->id, IGNORE_MISSING)) {
        return false;
    }

    $filename = array_pop($args);
    $filepath = $args ? '/' . implode('/', $args) . '/' : '/';

    $fs = get_file_storage();
    $file = $fs->get_file($context->id, 'tool_sahak', $filearea, $itemid, $filepath, $filename);
    if (!$file || $file->is_directory()) {
        return false;
    }

    send_stored_file($file, null, 0, $forcedownload, $options);
}
