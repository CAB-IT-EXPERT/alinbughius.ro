<?php
declare(strict_types=1);

function icon(string $name, string $class = ''): string {
    $paths = [
        'arrow' => '<path d="M5 12h14m-5-5 5 5-5 5"/>',
        'diagonal' => '<path d="M6 18 18 6M6 6h12v12"/>',
        'pin' => '<path d="M20 10c0 6-8 11-8 11S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
        'pin-solid' => '<path fill="currentColor" stroke="none" fill-rule="evenodd" d="M12 1a9 9 0 0 0-9 9c0 6.5 9 13 9 13s9-6.5 9-13a9 9 0 0 0-9-9Zm0 5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Z"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'leaf' => '<path fill="currentColor" stroke="none" d="M3 21C1 14 4 6 12 5c5-.5 8-1.5 10-4 0 9-3 17-11 19-3 .7-5 .7-8 1Z"/><path d="M3 21c2-5 6-9 13-13" stroke="#387a32" stroke-width="1.2"/>',
        'phone' => '<path d="m7 3 3 5-3 2c1.5 3 4 5.5 7 7l2-3 5 3c0 3-2 4-4 4C10 20 4 14 3 7c0-2 1-4 4-4Z"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
        'chat' => '<path d="M21 11.5a9 9 0 0 1-13 8L3 21l1.5-5A9 9 0 1 1 21 11.5Z"/><path d="M8 8c1 4 3 6 7 7l1-2-2-1-1 1-2-2 1-1-1-2Z"/>',
        'review' => '<path d="M21 11a9 9 0 0 1-13 8L3 21l1.5-5A9 9 0 1 1 21 11Z"/><path d="m12 6 1.5 3 3.3.5-2.4 2.3.6 3.2-3-1.5L9 15l.6-3.2L7.2 9.5l3.3-.5Z" fill="currentColor" stroke="none"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4m10-4v4M3 11h18m-13 5h2m4 0h2"/>',
        'calendar-check' => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4m10-4v4M3 11h18m-12 5 2 2 4-4"/>',
        'home-heart' => '<path d="m3 10 9-7 9 7M5 9v12h14V9"/><path d="M16 12c-1-1-3-.5-4 1-1-1.5-3-2-4-1s0 3 4 6c4-3 5-5 4-6Z" fill="currentColor" stroke="none"/>',
        'chevron' => '<path d="m9 5 7 7-7 7"/>',
        'home' => '<path d="m3 10 9-7 9 7M5 9v12h14V9m-10 12v-8h6v8"/>',
        'award' => '<circle cx="12" cy="8" r="5"/><path d="m8 12-2 9 6-3 6 3-2-9"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="3"/><path d="m3 6 9 7 9-7"/>',
        'heart' => '<path d="M20 5c-3-3-7-1-8 2-1-3-5-5-8-2s-1 7 8 14c9-7 11-11 8-14Z"/>',
        'lotus' => '<path d="M12 20c-5-1-8-4-8-8 4 0 6 2 8 5 2-3 4-5 8-5 0 4-3 7-8 8Z"/><path d="M12 17c-3-3-4-7 0-12 4 5 3 9 0 12Z"/><path d="M8 16C5 14 3 11 4 7c4 1 6 4 6 8m6 1c3-2 5-5 4-9-4 1-6 4-6 8"/>',
        'stones' => '<ellipse cx="12" cy="18" rx="7" ry="3"/><ellipse cx="12" cy="12" rx="5" ry="3"/><ellipse cx="12" cy="7" rx="3" ry="2"/>',
        'leaf-outline' => '<path d="M20 4C11 4 5 8 5 15c0 3 2 5 5 5 7 0 10-7 10-16Z"/><path d="M4 21c3-6 7-9 12-12"/>',
        'spine' => '<path d="M10 2.2c1.8.8 3.2.9 5 .2l.6 2.3-.9.4.4 1.8-1 .4.2 1.8-1 .4v1.8l-1 .3-.3 1.8-.9.2-.5 1.7-.9.1-.6 1.6-.8.1-.4 1.7.7.5-.3 2c-1.6-.8-3.3-1-5-.6l.3-2 .8-.1.4-1.8-.6-.5.7-1.8.8.1.6-1.7-.5-.6.7-1.7.8.1.5-1.8-.7-.5.4-1.8.9-.1V5l-.7-.4.3-2.4Z"/><path d="m12.4 4.7 2.5.1m-2.7 2.4 2.5.1m-3 2.3 2.3.3m-2.8 2 2.1.5m-2.8 1.9 2 .6m-2.8 1.7 1.9.6m-2.5 1.9 1.7.4"/>',
        'massage-lotus' => '<path d="M12 21C6.5 20.8 3 17.4 2 12.5c4.5-.4 8.3 2.1 10 5.2 1.7-3.1 5.5-5.6 10-5.2-1 4.9-4.5 8.3-10 8.5Z"/><path d="M12 17.7C6.6 12.7 7.8 6.6 12 2c4.2 4.6 5.4 10.7 0 15.7Z"/><path d="M8.2 14.6C5.4 13 3.8 10.1 4 6.1c2.4.3 4.3 1.4 5.3 3m6.5 5.5c2.8-1.6 4.4-4.5 4.2-8.5-2.4.3-4.3 1.4-5.3 3"/>',
        'massage-stones' => '<ellipse cx="12" cy="4.2" rx="3.5" ry="2.3"/><ellipse cx="12" cy="11" rx="5.5" ry="3.2"/><ellipse cx="12" cy="19" rx="8.5" ry="3.4"/>',
        'droplet' => '<path d="M12 2C10 5.4 4.4 10.5 4.4 15.3a7.6 7.6 0 0 0 15.2 0C19.6 10.5 14 5.4 12 2Z"/><path d="M16.5 15.5a4.5 4.5 0 0 1-3.2 4.1"/>',
        'body-outline' => '<path d="M10.5 2c0 1.5-1.5 1.9-3.8 2.5C4.8 5 5.3 9 4.7 11.6L3.5 16m10-14c0 1.5 1.5 1.9 3.8 2.5 1.9.5 1.4 4.5 2 7.1l1.2 4.4M8 7.3c.2 3.1.8 4.5.2 7.1-.6 2.2-2 4.1-1.8 7.6M16 7.3c-.2 3.1-.8 4.5-.2 7.1.6 2.2 2 4.1 1.8 7.6M9.6 19c.8.4 1.5 1.3 2.4 1.3s1.6-.9 2.4-1.3M12 20.3V23"/>',
        'footprints' => '<path d="M7 8c-2-.5-3.8.7-4.1 3-.4 3.1 2.2 5 2.6 7.9.3 2.5 1.2 3.7 2.8 3.1 2.3-.8 1.3-3.8 1.5-6 .1-1.7 2-3.2 1.3-5.2C10.7 9.5 9.6 8.6 7 8Zm10 0c2-.5 3.8.7 4.1 3 .4 3.1-2.2 5-2.6 7.9-.3 2.5-1.2 3.7-2.8 3.1-2.3-.8-1.3-3.8-1.5-6-.1-1.7-2-3.2-1.3-5.2.4-1.3 1.5-2.2 4.1-2.8Z"/><ellipse cx="9" cy="4.4" rx="1.7" ry="2.1"/><ellipse cx="5.4" cy="4.4" rx="1" ry="1.4"/><ellipse cx="2.9" cy="5.6" rx=".8" ry="1.1"/><ellipse cx="1.3" cy="7.6" rx=".6" ry=".8"/><ellipse cx="1.1" cy="10" rx=".5" ry=".7"/><ellipse cx="15" cy="4.4" rx="1.7" ry="2.1"/><ellipse cx="18.6" cy="4.4" rx="1" ry="1.4"/><ellipse cx="21.1" cy="5.6" rx=".8" ry="1.1"/><ellipse cx="22.7" cy="7.6" rx=".6" ry=".8"/><ellipse cx="22.9" cy="10" rx=".5" ry=".7"/>',
        'gift' => '<path d="M3 9h18v4H3zM5 13v8h14v-8M12 9v12"/><path d="M12 9S4 9 5 5c1-4 7 0 7 4Zm0 0s8 0 7-4c-1-4-7 0-7 4Z"/>',
    ];
    return '<svg class="icon ' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? $paths['arrow']) . '</svg>';
}
