<?php

namespace App\Utilities;

use Carbon\Carbon;

class ReminderHelper
{
    /**
     * Get template type from day offset.
     *
     * Day offset convention: negative = before due, 0 = on due, positive = overdue
     * Example: -7 = 7 days before due, 0 = on due date, 7 = 7 days overdue
     *
     * @param int $dayOffset The offset in days (negative = before, positive = after)
     * @return string The template type: 'before_due', 'on_due', or 'overdue'
     */
    public static function getTemplateTypeFromOffset(int $dayOffset): string
    {
        if ($dayOffset < 0) {
            return 'before_due';
        } elseif ($dayOffset === 0) {
            return 'on_due';
        } else {
            return 'overdue';
        }
    }

    /**
     * Get template type from days difference (until due date).
     *
     * Days difference convention: positive = before due, 0 = on due, negative = overdue
     * Example: 7 = 7 days until due, 0 = today is due date, -7 = 7 days past due
     *
     * @param int $daysDifference The number of days difference (positive = until due, negative = past due)
     * @return string The template type: 'before_due', 'on_due', or 'overdue'
     */
    public static function getTemplateTypeFromDifference(int $daysDifference): string
    {
        if ($daysDifference > 0) {
            return 'before_due';
        } elseif ($daysDifference === 0) {
            return 'on_due';
        } else {
            return 'overdue';
        }
    }

    /**
     * Calculate day offset from today to due date.
     *
     * Returns negative for days before due, 0 for today, positive for days overdue.
     *
     * @param Carbon $dueDate The invoice due date
     * @param Carbon|null $referenceDate The reference date (defaults to today)
     * @return int The day offset
     */
    public static function calculateDayOffset(Carbon $dueDate, ?Carbon $referenceDate = null): int
    {
        $referenceDate = $referenceDate ?? Carbon::today();
        $daysUntilDue = $referenceDate->diffInDays($dueDate, false);

        return -$daysUntilDue; // Negate so negative = before, positive = after
    }

    /**
     * Get template type for an invoice based on its due date.
     *
     * @param Carbon $dueDate The invoice due date
     * @param Carbon|null $referenceDate The reference date (defaults to today)
     * @return string The template type: 'before_due', 'on_due', or 'overdue'
     */
    public static function getTemplateTypeForInvoice(Carbon $dueDate, ?Carbon $referenceDate = null): string
    {
        $dayOffset = self::calculateDayOffset($dueDate, $referenceDate);
        return self::getTemplateTypeFromOffset($dayOffset);
    }
}
