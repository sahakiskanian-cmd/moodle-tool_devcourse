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

namespace tool_sahak;

use coding_exception;
use stdClass;

/**
 * API to work with the entries of tool_sahak.
 *
 * @package    tool_sahak
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class api {
    /** @var string[] Fields that can be set when inserting or updating an entry. */
    protected const EDITABLE_FIELDS = ['name', 'completed', 'priority'];

    /**
     * Retrieve an entry.
     *
     * @param int $id Entry id
     * @param int $courseid Optional course id, the entry must belong to this course
     * @param int $strictness MUST_EXIST or IGNORE_MISSING
     * @return stdClass|false
     */
    public static function retrieve(int $id, int $courseid = 0, int $strictness = MUST_EXIST) {
        global $DB;
        $params = ['id' => $id];
        if ($courseid) {
            $params['courseid'] = $courseid;
        }
        return $DB->get_record('tool_sahak', $params, '*', $strictness);
    }

    /**
     * Insert an entry.
     *
     * @param stdClass $data Must contain courseid and name
     * @return int Id of the new entry
     */
    public static function insert(stdClass $data): int {
        global $DB;
        if (empty($data->courseid)) {
            throw new coding_exception('Object data must contain property courseid');
        }
        $record = self::filter_fields($data);
        $record['courseid'] = $data->courseid;
        $record['timecreated'] = $record['timemodified'] = time();
        return $DB->insert_record('tool_sahak', $record);
    }

    /**
     * Update an entry. Only name, completed and priority can be changed.
     *
     * @param stdClass $data Must contain id
     */
    public static function update(stdClass $data): void {
        global $DB;
        if (empty($data->id)) {
            throw new coding_exception('Object data must contain property id');
        }
        $record = self::filter_fields($data);
        $record['id'] = $data->id;
        $record['timemodified'] = time();
        $DB->update_record('tool_sahak', $record);
    }

    /**
     * Delete an entry. Does nothing if it does not exist.
     *
     * @param int $id Entry id
     */
    public static function delete(int $id): void {
        global $DB;
        $DB->delete_records('tool_sahak', ['id' => $id]);
    }

    /**
     * Keep only the fields that can be inserted or updated.
     *
     * @param stdClass $data
     * @return array
     */
    protected static function filter_fields(stdClass $data): array {
        return array_intersect_key((array)$data, array_flip(static::EDITABLE_FIELDS));
    }
}
