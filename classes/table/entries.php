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

namespace tool_sahak\table;

use context_course;
use core_table\sql_table;
use moodle_url;
use stdClass;

/**
 * Table listing the entries of one course.
 *
 * @package    tool_sahak
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class entries extends sql_table {
    /** @var context_course */
    protected $context;

    /**
     * Constructor.
     *
     * @param string $uniqueid Unique id of the table
     * @param int $courseid Course whose entries are listed
     * @param moodle_url $baseurl Url of the page the table is shown on
     */
    public function __construct(string $uniqueid, int $courseid, moodle_url $baseurl) {
        parent::__construct($uniqueid);

        $this->set_attribute('id', 'tool_sahak_overview');
        $this->context = context_course::instance($courseid);

        $columns = ['name', 'description', 'completed', 'priority', 'timecreated', 'timemodified'];
        $headers = [
            get_string('name', 'tool_sahak'),
            get_string('description', 'tool_sahak'),
            get_string('completed', 'tool_sahak'),
            get_string('priority', 'tool_sahak'),
            get_string('timecreated', 'tool_sahak'),
            get_string('timemodified', 'tool_sahak'),
        ];
        if (has_capability('tool/sahak:edit', $this->context)) {
            $columns[] = 'edit';
            $headers[] = '';
        }
        $this->define_columns($columns);
        $this->define_headers($headers);
        $this->pageable(true);
        $this->collapsible(false);
        $this->sortable(false);
        $this->is_downloadable(false);
        $this->define_baseurl($baseurl);

        $this->set_sql(
            'id, name, description, descriptionformat, completed, priority, timecreated, timemodified',
            '{tool_sahak}',
            'courseid = :courseid',
            ['courseid' => $courseid]
        );
    }

    /**
     * Displays column name.
     *
     * @param stdClass $row
     * @return string
     */
    protected function col_name($row) {
        return format_string($row->name, true, ['context' => $this->context]);
    }

    /**
     * Displays column description, with embedded files.
     *
     * @param stdClass $row
     * @return string
     */
    protected function col_description($row) {
        $description = file_rewrite_pluginfile_urls(
            $row->description ?? '',
            'pluginfile.php',
            $this->context->id,
            'tool_sahak',
            \tool_sahak\api::FILEAREA,
            $row->id
        );
        return format_text($description, $row->descriptionformat, ['context' => $this->context]);
    }

    /**
     * Displays column completed.
     *
     * @param stdClass $row
     * @return string
     */
    protected function col_completed($row) {
        return $row->completed ? get_string('yes') : get_string('no');
    }

    /**
     * Displays column priority.
     *
     * @param stdClass $row
     * @return string
     */
    protected function col_priority($row) {
        return $row->priority ? get_string('yes') : get_string('no');
    }

    /**
     * Displays column timecreated.
     *
     * @param stdClass $row
     * @return string
     */
    protected function col_timecreated($row) {
        return userdate($row->timecreated, get_string('strftimedatetime'));
    }

    /**
     * Displays column timemodified.
     *
     * @param stdClass $row
     * @return string
     */
    protected function col_timemodified($row) {
        return userdate($row->timemodified, get_string('strftimedatetime'));
    }

    /**
     * Displays column edit.
     *
     * @param stdClass $row
     * @return string
     */
    protected function col_edit($row) {
        $editurl = new moodle_url('/admin/tool/sahak/edit.php', ['id' => $row->id]);
        $deleteurl = new moodle_url(
            '/admin/tool/sahak/index.php',
            ['id' => $this->context->instanceid, 'delete' => $row->id, 'sesskey' => sesskey()]
        );
        return \html_writer::link($editurl, get_string('edit')) . '<br>' .
            \html_writer::link(
                $deleteurl,
                get_string('delete'),
                ['data-action' => 'tool_sahak-delete', 'data-entryid' => $row->id]
            );
    }
}
