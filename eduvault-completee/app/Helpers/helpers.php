<?php

if (!function_exists('grade_label')) {
    /**
     * Convert a numeric score to letter grade.
     */
    function grade_label(float $score): string
    {
        return match(true) {
            $score >= 90 => 'A',
            $score >= 80 => 'B',
            $score >= 70 => 'C',
            $score >= 60 => 'D',
            default      => 'F',
        };
    }
}

if (!function_exists('grade_color')) {
    /**
     * Return CSS badge color class for a grade score.
     */
    function grade_color(float $score): string
    {
        return match(true) {
            $score >= 90 => 'green',
            $score >= 80 => 'blue',
            $score >= 70 => 'amber',
            default      => 'red',
        };
    }
}

if (!function_exists('attendance_color')) {
    /**
     * Return badge color for an attendance percentage.
     */
    function attendance_color(float $pct): string
    {
        return match(true) {
            $pct >= 90 => 'green',
            $pct >= 75 => 'blue',
            $pct >= 60 => 'amber',
            default    => 'red',
        };
    }
}

if (!function_exists('avatar_color')) {
    /**
     * Return a consistent avatar colour class from an ID.
     */
    function avatar_color(int $id): string
    {
        return 'av-' . ($id % 10);
    }
}

if (!function_exists('status_badge_color')) {
    function status_badge_color(string $status): string
    {
        return match($status) {
            'Active'   => 'green',
            'On Leave' => 'amber',
            default    => 'gray',
        };
    }
}
