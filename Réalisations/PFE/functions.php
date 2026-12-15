<?php

function get_attendance_data()
{
    $file = __DIR__ . '/data/data.json';
    $content = file_get_contents($file);

    if ($content === false) {
        throw new RuntimeException('Unable to read the attendance data file.');
    }

    $data = json_decode($content, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new RuntimeException('Unable to decode the attendance data file: ' . json_last_error_msg());
    }

    if (!is_array($data)) {
        throw new RuntimeException('The attendance data file must contain a JSON object.');
    }

    return $data;
}
