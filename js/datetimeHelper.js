//
// datetimeHelper.js
// -----------------------------------------------------------
// Helper functions for date/time formatting.
// Author: tagok
// Date: 2025-11-24
// -----------------------------------------------------------

/**
 * Returns current date-time in Asia/Taipei timezone
 * formatted as 'YYYY-MM-DD HH:MM:SS' for MySQL DATETIME
 */
function getDateTime() {
    const now = new Date();
    const options = {
        timeZone: 'Asia/Taipei',
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false
    };

    const parts = new Intl.DateTimeFormat('sv-SE', options).formatToParts(now);

    const y = parts.find(p => p.type === 'year').value;
    const m = parts.find(p => p.type === 'month').value;
    const d = parts.find(p => p.type === 'day').value;
    const h = parts.find(p => p.type === 'hour').value;
    const min = parts.find(p => p.type === 'minute').value;
    const s = parts.find(p => p.type === 'second').value;

    return `${y}-${m}-${d} ${h}:${min}:${s}`;
}

  