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

/**
 * Tests for the observer of tool_sahak.
 *
 * @package    tool_sahak
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(observer::class)]
final class observer_test extends \advanced_testcase {
    /**
     * Test that deleting a course deletes its entries.
     */
    public function test_course_deleted(): void {
        global $DB;
        $this->resetAfterTest();
        $course1 = $this->getDataGenerator()->create_course();
        $course2 = $this->getDataGenerator()->create_course();
        api::insert((object)['courseid' => $course1->id, 'name' => 'testname1']);
        api::insert((object)['courseid' => $course2->id, 'name' => 'testname2']);

        delete_course($course1, false);

        $this->assertEquals(0, $DB->count_records('tool_sahak', ['courseid' => $course1->id]));
        $this->assertEquals(1, $DB->count_records('tool_sahak', ['courseid' => $course2->id]));
    }
}
