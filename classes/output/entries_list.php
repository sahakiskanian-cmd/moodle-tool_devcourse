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

namespace tool_sahak\output;

use context_course;
use core\output\renderable;
use core\output\renderer_base;
use core\output\templatable;
use moodle_url;
use stdClass;

/**
 * The list of entries of a course, shown on the main page.
 *
 * @package    tool_sahak
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class entries_list implements renderable, templatable {
    /**
     * Constructor.
     *
     * @param stdClass $course The course
     * @param moodle_url $url Url of the page, used for paging the table
     */
    public function __construct(
        /** @var stdClass The course */
        protected stdClass $course,
        /** @var moodle_url Url of the page */
        protected moodle_url $url,
    ) {
    }

    /**
     * Export data for the mustache template.
     *
     * @param renderer_base $output
     * @return array
     */
    public function export_for_template(renderer_base $output): array {
        $context = context_course::instance($this->course->id);

        // The table prints its own HTML, capture it.
        $table = new \tool_sahak\table\entries('tool_sahak', $this->course->id, $this->url);
        ob_start();
        $table->out(20, false);
        $tablehtml = ob_get_clean();

        $data = [
            'courseid' => $this->course->id,
            'coursename' => format_string($this->course->fullname, true, ['context' => $context]),
            'contents' => $tablehtml,
        ];
        if (has_capability('tool/sahak:edit', $context)) {
            $data['addlink'] = (new moodle_url('/admin/tool/sahak/edit.php', ['courseid' => $this->course->id]))->out(false);
        }
        return $data;
    }
}
