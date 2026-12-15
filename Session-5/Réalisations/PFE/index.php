<?php
require 'functions.php';

$data = get_attendance_data();
$student = $data['student'];
$attendanceScore = $data['attendanceScore'];
$currentSession = $data['currentSession'];
$calendarDays = $data['calendarDays'];
$attendanceHistory = $data['attendanceHistory'];

require('student-page.php');
?>