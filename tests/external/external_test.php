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

use core_external\external_api;
use tool_sahak\api;

/**
 * Tests for the web services of tool_sahak.
 *
 * @package    tool_sahak
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(delete_entry::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(get_entries_list::class)]
final class external_test extends \advanced_testcase {
    /**
     * Test that a teacher can delete an entry.
     */
    public function test_delete_entry(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $teacher = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher');
        $id = api::insert((object)['courseid' => $course->id, 'name' => 'testname1']);
        $this->setUser($teacher);

        delete_entry::execute($id);

        $this->assertFalse(api::retrieve($id, 0, IGNORE_MISSING));
    }

    /**
     * Test that a student can not delete an entry.
     */
    public function test_delete_entry_no_permission(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $id = api::insert((object)['courseid' => $course->id, 'name' => 'testname1']);
        $this->setUser($student);

        try {
            delete_entry::execute($id);
            $this->fail('Exception expected');
        } catch (\required_capability_exception $e) {
            $this->assertNotEmpty(api::retrieve($id, 0, IGNORE_MISSING));
        }
    }

    /**
     * Test getting the data for the list of entries.
     */
    public function test_get_entries_list(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course(['fullname' => 'Course 1']);
        $teacher = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher');
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        api::insert((object)['courseid' => $course->id, 'name' => 'testname1']);

        $this->setUser($teacher);
        $result = get_entries_list::execute($course->id);
        $result = external_api::clean_returnvalue(get_entries_list::execute_returns(), $result);
        $this->assertEquals($course->id, $result['courseid']);
        $this->assertEquals('Course 1', $result['coursename']);
        $this->assertStringContainsString('testname1', $result['contents']);
        $this->assertArrayHasKey('addlink', $result);

        // Students see the list but not the link to add an entry.
        $this->setUser($student);
        $result = get_entries_list::execute($course->id);
        $result = external_api::clean_returnvalue(get_entries_list::execute_returns(), $result);
        $this->assertStringContainsString('testname1', $result['contents']);
        $this->assertArrayNotHasKey('addlink', $result);
    }
}
