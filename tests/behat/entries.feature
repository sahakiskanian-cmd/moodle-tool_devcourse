@tool @tool_sahak
Feature: Creating, editing and deleting entries
  In order to manage entries
  As a teacher
  I need to be able to add, edit and delete entries

  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email                |
      | teacher1 | Teacher   | 1        | teacher1@example.com |
      | student1 | Student   | 1        | student1@example.com |
    And the following "courses" exist:
      | fullname | shortname | format |
      | Course 1 | C1        | weeks  |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | C1     | editingteacher |
      | student1 | C1     | student        |

  Scenario: Add and edit an entry
    Given I am on the "Course 1" course page logged in as teacher1
    And I navigate to "My first Moodle plugin" in current page administration
    When I follow "New entry"
    And I set the following fields to these values:
      | Name      | test entry 1 |
      | Completed | 0            |
    And I press "Save changes"
    Then the following should exist in the "tool_sahak_overview" table:
      | Name         | Completed |
      | test entry 1 | No        |
    And I click on "Edit" "link" in the "test entry 1" "table_row"
    And I set the following fields to these values:
      | Completed | 1 |
    And I press "Save changes"
    And the following should exist in the "tool_sahak_overview" table:
      | Name         | Completed |
      | test entry 1 | Yes       |

  Scenario: Entry names must be unique in a course
    Given I am on the "Course 1" course page logged in as teacher1
    And I navigate to "My first Moodle plugin" in current page administration
    And I follow "New entry"
    And I set the field "Name" to "test entry 1"
    And I press "Save changes"
    When I follow "New entry"
    And I set the field "Name" to "test entry 1"
    And I press "Save changes"
    Then I should see "Name must be unique in this course"

  Scenario: Delete an entry
    Given I am on the "Course 1" course page logged in as teacher1
    And I navigate to "My first Moodle plugin" in current page administration
    And I follow "New entry"
    And I set the field "Name" to "test entry 1"
    And I press "Save changes"
    And I follow "New entry"
    And I set the field "Name" to "test entry 2"
    And I press "Save changes"
    When I click on "Delete" "link" in the "test entry 1" "table_row"
    Then I should see "test entry 2"
    And I should not see "test entry 1"

  @javascript
  Scenario: Delete an entry after confirmation
    Given I am on the "Course 1" course page logged in as teacher1
    And I navigate to "My first Moodle plugin" in current page administration
    And I follow "New entry"
    And I set the field "Name" to "test entry 1"
    And I press "Save changes"
    And I follow "New entry"
    And I set the field "Name" to "test entry 2"
    And I press "Save changes"
    When I click on "Delete" "link" in the "test entry 1" "table_row"
    And I click on "Cancel" "button" in the "Delete" "dialogue"
    Then I should see "test entry 1"
    And I click on "Delete" "link" in the "test entry 1" "table_row"
    And I should see "Are you sure you want to delete this entry?"
    And I click on "Delete" "button" in the "Delete" "dialogue"
    And I should see "test entry 2"
    And I should not see "test entry 1"

  Scenario: Students can view entries but not edit them
    Given I am on the "Course 1" course page logged in as teacher1
    And I navigate to "My first Moodle plugin" in current page administration
    And I follow "New entry"
    And I set the field "Name" to "test entry 1"
    And I press "Save changes"
    And I log out
    When I am on the "Course 1" course page logged in as student1
    And I navigate to "My first Moodle plugin" in current page administration
    Then I should see "test entry 1"
    And I should not see "New entry"
    And "Edit" "link" should not exist in the "test entry 1" "table_row"
