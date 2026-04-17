<?php

// test
// function arabic_date($date) {
//     return \Carbon\Carbon::parse($date)->translatedFormat('d F Y');
// }


if (!function_exists('set_selected_course_id')) {
    function set_selected_course_id($id)
    {
        session(['selected_course_id' => $id]);
    }
}

if (!function_exists('get_selected_course_id')) {
    function get_selected_course_id()
    {
        return session('selected_course_id');
    }
}

if (!function_exists('formatDuration')) {
    function formatDuration($seconds)
    {
        if (!$seconds) {
            return '00:00';
        }

        $hours   = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs    = $seconds % 60;

        return $hours > 0
            ? sprintf('%02d:%02d:%02d', $hours, $minutes, $secs)
            : sprintf('%02d:%02d', $minutes, $secs);
    }
}

 

