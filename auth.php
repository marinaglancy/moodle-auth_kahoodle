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
 * Main class for the Kahoodle quick auth authentication plugin
 *
 * Documentation: {@link https://docs.moodle.org/dev/Authentication_plugins}
 *
 * @package    auth_kahoodle
 * @copyright  Marina Glancy
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/authlib.php');

/**
 * Authentication plugin auth_kahoodle
 *
 * @package    auth_kahoodle
 * @copyright  Marina Glancy
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class auth_plugin_kahoodle extends auth_plugin_base {

    /**
     * Constructor.
     */
    public function __construct() {
        $this->authtype = 'kahoodle';
    }

    public function create_fake_user(string $name) {
        global $CFG, $DB;
        require_once("$CFG->dirroot/user/lib.php");
        $user = new stdClass();
        $user->email      = $this->generate_random_email();
        $user->username   = $this->generate_random_username();
        $user->firstname  = $name;
        $user->lastname   = '.';
        $user->confirmed  = 1;
        $user->auth       = $this->authtype;
        $user->mnethostid = $CFG->mnet_localhost_id;
        $userid = user_create_user($user, false, true);
        $newuser = $DB->get_record('user', ['id' => $userid]);
        complete_user_login($newuser);
    }

    protected function generate_random_username() {
        return strtolower('kahoodle_'.random_string(20));
        // TODO check unique
    }

    protected function generate_random_email() {
        return 'kahoodle_'.random_string(20).'@example.invalid';
        // TODO check unique
    }
}
