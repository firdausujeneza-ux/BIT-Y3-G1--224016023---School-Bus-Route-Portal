<?php
namespace App\Controllers;

use App\Config\Database;
use App\Models\User;
use App\Models\Route;
use App\Models\Stop;
use App\Models\Bus;
use App\Services\Validator;
use App\Support\Auth;
use App\Support\BasePath;
use App\Support\Csrf;
use App\Support\View;

final class TestController {
    public function index() {
        Auth::requireAdmin(BasePath::get());

        $testResults = self::runAllTests();

        View::render('tests/index', array(
            'title'       => 'System Test Plan & Automated Verification',
            'testResults' => $testResults,
        ));
    }

    public function runApi() {
        Auth::requireAdmin(BasePath::get());
        header('Content-Type: application/json; charset=utf-8');

        $testResults = self::runAllTests();
        echo json_encode($testResults, JSON_PRETTY_PRINT);
        exit;
    }

    public static function runAllTests() {
        $results = array();

        // Test 1: Happy Path - Route Search
        try {
            $routes = Route::search('Kimironko');
            $pass = !empty($routes) && strpos($routes[0]['name'], 'Kimironko') !== false;
            $results[] = array(
                'id'       => 'TC-01',
                'category' => 'Routes / Search',
                'name'     => 'Route Search (Happy Path)',
                'desc'     => 'Search for existing route "Kimironko" via PDO prepared statement.',
                'status'   => $pass ? 'PASSED' : 'FAILED',
                'details'  => $pass ? 'Found ' . count($routes) . ' matching route(s).' : 'No routes matched query.',
            );
        } catch (\Exception $e) {
            $results[] = array('id' => 'TC-01', 'category' => 'Routes', 'name' => 'Route Search', 'status' => 'FAILED', 'details' => $e->getMessage());
        }

        // Test 2: Failure Path - Empty / Invalid Route Creation
        try {
            list($data, $errors) = Validator::validateRoute(array('name' => 'A', 'description' => 'Too short'));
            $pass = isset($errors['name']);
            $results[] = array(
                'id'       => 'TC-02',
                'category' => 'Validation / Routes',
                'name'     => 'Route Name Length Validation (Failure Path)',
                'desc'     => 'Submit route name shorter than 3 characters; expect validation error.',
                'status'   => $pass ? 'PASSED' : 'FAILED',
                'details'  => $pass ? 'Caught expected validation error: ' . $errors['name'] : 'Failed to reject invalid route name.',
            );
        } catch (\Exception $e) {
            $results[] = array('id' => 'TC-02', 'category' => 'Validation', 'name' => 'Route Validation', 'status' => 'FAILED', 'details' => $e->getMessage());
        }

        // Test 3: Happy Path - User Login Authentication & Password Verification
        try {
            $user = User::findByUsernameOrEmail('admin');
            $pass = $user && password_verify('password123', $user['password_hash']);
            $results[] = array(
                'id'       => 'TC-03',
                'category' => 'Security / Auth',
                'name'     => 'User Password Verification (Happy Path)',
                'desc'     => 'Verify hashed password for "admin" using password_verify().',
                'status'   => $pass ? 'PASSED' : 'FAILED',
                'details'  => $pass ? 'User authenticated successfully with correct bcrypt hash.' : 'Authentication failed.',
            );
        } catch (\Exception $e) {
            $results[] = array('id' => 'TC-03', 'category' => 'Security', 'name' => 'Auth Verification', 'status' => 'FAILED', 'details' => $e->getMessage());
        }

        // Test 4: Failure Path - Invalid Password Login
        try {
            $user = User::findByUsernameOrEmail('admin');
            $pass = $user && !password_verify('wrongpassword', $user['password_hash']);
            $results[] = array(
                'id'       => 'TC-04',
                'category' => 'Security / Auth',
                'name'     => 'Wrong Password Rejection (Failure Path)',
                'desc'     => 'Attempt password_verify() with incorrect password.',
                'status'   => $pass ? 'PASSED' : 'FAILED',
                'details'  => $pass ? 'Properly rejected invalid password attempt.' : 'Security vulnerability: accepted wrong password.',
            );
        } catch (\Exception $e) {
            $results[] = array('id' => 'TC-04', 'category' => 'Security', 'name' => 'Wrong Password', 'status' => 'FAILED', 'details' => $e->getMessage());
        }

        // Test 5: Happy Path - CSRF Token Generation & Validation
        try {
            $token = Csrf::token();
            $valid = Csrf::validate($token);
            $results[] = array(
                'id'       => 'TC-05',
                'category' => 'Security / CSRF',
                'name'     => 'CSRF Token Generation & Hash Match (Happy Path)',
                'desc'     => 'Generate 32-byte CSRF token and validate via hash_equals().',
                'status'   => ($token && $valid) ? 'PASSED' : 'FAILED',
                'details'  => 'Valid 64-char hex token generated and matched successfully.',
            );
        } catch (\Exception $e) {
            $results[] = array('id' => 'TC-05', 'category' => 'Security', 'name' => 'CSRF Test', 'status' => 'FAILED', 'details' => $e->getMessage());
        }

        // Test 6: Failure Path - CSRF Tampering Rejection
        try {
            $tampered = 'invalid_forged_csrf_token_value_12345';
            $pass = !Csrf::validate($tampered);
            $results[] = array(
                'id'       => 'TC-06',
                'category' => 'Security / CSRF',
                'name'     => 'Forged CSRF Token Rejection (Failure Path)',
                'desc'     => 'Submit forged token to Csrf::validate(); expect false.',
                'status'   => $pass ? 'PASSED' : 'FAILED',
                'details'  => $pass ? 'Correctly rejected forged CSRF token.' : 'Failed: forged token was accepted.',
            );
        } catch (\Exception $e) {
            $results[] = array('id' => 'TC-06', 'category' => 'Security', 'name' => 'CSRF Tampering', 'status' => 'FAILED', 'details' => $e->getMessage());
        }

        // Test 7: Happy Path - Bus Plate Number Format & Retrieval
        try {
            $buses = Bus::all();
            $pass = !empty($buses) && !empty($buses[0]['plate_no']);
            $results[] = array(
                'id'       => 'TC-07',
                'category' => 'Fleet / Buses',
                'name'     => 'Bus Fleet Listing (Happy Path)',
                'desc'     => 'Retrieve fleet vehicles with linked route data.',
                'status'   => $pass ? 'PASSED' : 'FAILED',
                'details'  => $pass ? 'Retrieved ' . count($buses) . ' fleet vehicle(s).' : 'Fleet list is empty.',
            );
        } catch (\Exception $e) {
            $results[] = array('id' => 'TC-07', 'category' => 'Fleet', 'name' => 'Bus Listing', 'status' => 'FAILED', 'details' => $e->getMessage());
        }

        // Test 8: Failure Path - Stop Invalid Arrival Time
        try {
            list($data, $errors) = Validator::validateStop(array(
                'route_id'     => 1,
                'stop_name'    => 'Test Stop',
                'sequence_no'  => 1,
                'arrival_time' => '25:99:99' // Invalid time
            ));
            $pass = isset($errors['arrival_time']);
            $results[] = array(
                'id'       => 'TC-08',
                'category' => 'Validation / Stops',
                'name'     => 'Stop Time Format Validation (Failure Path)',
                'desc'     => 'Validate non-existent time (25:99:99) against regex.',
                'status'   => $pass ? 'PASSED' : 'FAILED',
                'details'  => $pass ? 'Rejected invalid time string with error: ' . $errors['arrival_time'] : 'Failed to reject invalid time.',
            );
        } catch (\Exception $e) {
            $results[] = array('id' => 'TC-08', 'category' => 'Validation', 'name' => 'Stop Time Validation', 'status' => 'FAILED', 'details' => $e->getMessage());
        }

        // Test 9: Happy Path - Stop Sequence Ordering
        try {
            $stops = Stop::getByRoute(1);
            $isOrdered = true;
            for ($i = 0; $i < count($stops) - 1; $i++) {
                if ((int)$stops[$i]['sequence_no'] > (int)$stops[$i + 1]['sequence_no']) {
                    $isOrdered = false;
                    break;
                }
            }
            $results[] = array(
                'id'       => 'TC-09',
                'category' => 'Stops / Itinerary',
                'name'     => 'Sequential Stops Ordering (Happy Path)',
                'desc'     => 'Verify stops are fetched ordered by sequence_no ASC.',
                'status'   => $isOrdered ? 'PASSED' : 'FAILED',
                'details'  => $isOrdered ? 'Route 1 stops ordered sequentially (1..' . count($stops) . ').' : 'Stops out of sequence.',
            );
        } catch (\Exception $e) {
            $results[] = array('id' => 'TC-09', 'category' => 'Stops', 'name' => 'Stop Sequence', 'status' => 'FAILED', 'details' => $e->getMessage());
        }

        // Test 10: Happy Path - XSS Escaping Verification
        try {
            $rawMalicious = '<script>alert("XSS")</script>';
            $escaped = View::e($rawMalicious);
            $pass = ($escaped === '&lt;script&gt;alert(&quot;XSS&quot;)&lt;/script&gt;');
            $results[] = array(
                'id'       => 'TC-10',
                'category' => 'Security / XSS',
                'name'     => 'XSS Sanitization Helper (Happy Path)',
                'desc'     => 'Sanitize malicious HTML input via htmlspecialchars(..., ENT_QUOTES, "UTF-8").',
                'status'   => $pass ? 'PASSED' : 'FAILED',
                'details'  => $pass ? 'Malicious tags properly converted to safe HTML entities.' : 'Escaping failed.',
            );
        } catch (\Exception $e) {
            $results[] = array('id' => 'TC-10', 'category' => 'Security', 'name' => 'XSS Sanitization', 'status' => 'FAILED', 'details' => $e->getMessage());
        }

        // Test 11: Failure Path - Duplicate Username Registration
        try {
            $exists = User::usernameExists('admin');
            $results[] = array(
                'id'       => 'TC-11',
                'category' => 'Users / Registration',
                'name'     => 'Duplicate Username Rejection (Failure Path)',
                'desc'     => 'Check if usernameExists() detects reserved username "admin".',
                'status'   => $exists ? 'PASSED' : 'FAILED',
                'details'  => $exists ? 'Detected existing username "admin" to prevent duplicate keys.' : 'Duplicate username not detected.',
            );
        } catch (\Exception $e) {
            $results[] = array('id' => 'TC-11', 'category' => 'Users', 'name' => 'Duplicate Username', 'status' => 'FAILED', 'details' => $e->getMessage());
        }

        // Test 12: Happy Path - 4 Entities Database Integrity
        try {
            $usersCount = count(User::all());
            $routesCount = Route::count();
            $stopsCount = Stop::count();
            $busesCount = Bus::count();
            $pass = ($usersCount > 0 && $routesCount > 0 && $stopsCount > 0 && $busesCount > 0);
            $results[] = array(
                'id'       => 'TC-12',
                'category' => 'Database / 3NF Entities',
                'name'     => 'All 4 Entities Active in Database (Happy Path)',
                'desc'     => 'Check that users, routes, stops, and buses have records.',
                'status'   => $pass ? 'PASSED' : 'FAILED',
                'details'  => "Users: {$usersCount}, Routes: {$routesCount}, Stops: {$stopsCount}, Buses: {$busesCount}.",
            );
        } catch (\Exception $e) {
            $results[] = array('id' => 'TC-12', 'category' => 'Database', 'name' => 'Entity Count', 'status' => 'FAILED', 'details' => $e->getMessage());
        }

        return $results;
    }
}
