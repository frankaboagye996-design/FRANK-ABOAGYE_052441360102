<?php
define('STUDENTS_FILE',      __DIR__ . '/../data/students.json');
define('REGISTRATIONS_FILE', __DIR__ . '/../data/registrations.json');
define('UPLOADS_DIR',        __DIR__ . '/../uploads/');

function load_data($file) {
    if (!file_exists($file)) return [];
    return json_decode(file_get_contents($file), true) ?? [];
}

function save_data($file, $data) {
    if (!is_dir(dirname($file))) mkdir(dirname($file), 0755, true);
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

function clean($val) {
    return htmlspecialchars(trim($val));
}

function get_courses() {
    return [
        ['code' => 'CS101',   'name' => 'Introduction to Computer Science', 'credits' => 3, 'lecturer' => 'Dr. K. Asante',     'schedule' => 'Mon / Wed  8:00–9:30am',   'color' => '#94a3b8'],
        ['code' => 'CS201',   'name' => 'Web Development',                  'credits' => 3, 'lecturer' => 'Dr. E. Mensah',     'schedule' => 'Tue / Thu 10:00–11:30am',  'color' => '#86a789'],
        ['code' => 'CS203',   'name' => 'Database Systems',                 'credits' => 3, 'lecturer' => 'Dr. A. Owusu',      'schedule' => 'Mon / Fri  1:00–2:30pm',   'color' => '#7ba3c0'],
        ['code' => 'CS205',   'name' => 'Data Structures & Algorithms',     'credits' => 3, 'lecturer' => 'Prof. J. Boateng',  'schedule' => 'Wed / Fri  8:00–9:30am',   'color' => '#b8a0c8'],
        ['code' => 'CS301',   'name' => 'Operating Systems',                'credits' => 3, 'lecturer' => 'Dr. S. Acheampong', 'schedule' => 'Tue / Thu  2:00–3:30pm',   'color' => '#c4a882'],
        ['code' => 'MATH101', 'name' => 'Calculus for Computing',           'credits' => 3, 'lecturer' => 'Dr. Frimpong',      'schedule' => 'Tue / Thu  8:00–9:30am',   'color' => '#c08080'],
        ['code' => 'COMM101', 'name' => 'Technical Communication',          'credits' => 2, 'lecturer' => 'Ms. Sarpong',       'schedule' => 'Fri       10:00am–12:00pm', 'color' => '#80b0a0'],
    ];
}
