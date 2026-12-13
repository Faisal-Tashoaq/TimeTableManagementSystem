
<?php

require_once __DIR__ . '/includes/bootstrap.php';

ob_start();

try {

    $user = require_login();
    $method = $_SERVER['REQUEST_METHOD'];
    $data = request_data();

    $entity = (string)($_GET['entity'] ?? $data['entity'] ?? '');
    $action = (string)($_GET['action'] ?? $data['action'] ?? 'list');


    /* ADMIN ACCESS */
    function admin_only(array $user): void {
        if ($user['role'] !== 'admin') {
            json_response([
                'success' => false,
                'message' => 'Administrator access required.'
            ], 403);
        }
    }


    /* GET LOGGED-IN USER */
    if ($entity === 'me' && $action === 'get') {
        json_response([
            'success' => true,
            'data' => $user
        ]);
    }


    /* UPDATE PROFILE */
    if ($entity === 'profile' && $action === 'update' && $method === 'POST') {

        $name = clean_string($data, 'full_name', 150);
        $email = trim((string)($data['email'] ?? ''));
        $phone = trim((string)($data['phone'] ?? ''));

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            json_response([
                'success' => false,
                'message' => 'Invalid email address.'
            ], 422);
        }

        $stmt = $pdo->prepare(
            'UPDATE users SET full_name=?,email=?,phone=? WHERE id=?'
        );

        $stmt->execute([
            $name,
            $email ?: null,
            $phone ?: null,
            $user['id']
        ]);

        $_SESSION['user']['full_name'] = $name;
        $_SESSION['user']['email'] = $email;
        $_SESSION['user']['phone'] = $phone;

        json_response([
            'success' => true,
            'user' => $_SESSION['user']
        ]);
    }


    /* CHANGE PASSWORD */
    if ($entity === 'profile' && $action === 'password' && $method === 'POST') {

        $current = (string)($data['current_password'] ?? '');
        $new = (string)($data['new_password'] ?? '');

        if (strlen($new) < 10) {
            json_response([
                'success' => false,
                'message' => 'New password must be at least 10 characters.'
            ], 422);
        }

        $stmt = $pdo->prepare(
            'SELECT password_hash FROM users WHERE id=?'
        );

        $stmt->execute([$user['id']]);
        $hash = $stmt->fetchColumn();

        if (!$hash || !password_verify($current, $hash)) {
            json_response([
                'success' => false,
                'message' => 'Current password is incorrect.'
            ], 401);
        }

        $stmt = $pdo->prepare(
            'UPDATE users SET password_hash=? WHERE id=?'
        );

        $stmt->execute([
            password_hash($new, PASSWORD_DEFAULT),
            $user['id']
        ]);

        json_response([
            'success' => true,
            'message' => 'Password changed successfully.'
        ]);
    }


    /* LIST TIMETABLE */
    if (
        $entity === 'timetable' &&
        in_array($action, ['list', 'my-list', 'department-list'], true)
    ) {

        if (
            in_array($action, ['my-list', 'department-list'], true) &&
            $user['role'] !== 'staff'
        ) {
            json_response([
                'success' => false,
                'message' => 'Staff access required.'
            ], 403);
        }

        $sql = "SELECT
                    t.id,
                    t.day,
                    t.start_time,
                    t.end_time,
                    s.subject_code,
                    s.subject_name,
                    CONCAT(s.subject_code,' - ',s.subject_name) AS subject,
                    u.full_name AS teacher_name,
                    tr.teacher_code,
                    CONCAT(u.full_name,' (',tr.teacher_code,')') AS teacher,
                    c.id AS class_id,
                    c.department,
                    c.semester,
                    c.section,
                    CONCAT(c.department,' Semester ',c.semester,' - ',c.section) AS class_name,
                    r.id AS classroom_id,
                    r.room_name,
                    r.building,
                    CONCAT(r.room_name,' (',r.building,')') AS classroom
                FROM timetable t
                JOIN subjects s ON s.id = t.subject_id
                JOIN teachers tr ON tr.id = t.teacher_id
                JOIN users u ON u.id = tr.user_id
                JOIN classes c ON c.id = t.class_id
                JOIN classrooms r ON r.id = t.classroom_id";

        $params = [];

        if (
            $action === 'my-list' ||
            ($action === 'list' && $user['role'] === 'staff')
        ) {

            /* MY TIMETABLE */
            // Only lectures assigned to the logged-in teacher.

            $sql .= " WHERE tr.user_id = ?";

            $params[] = $user['id'];

        } elseif ($action === 'department-list') {

            /* DEPARTMENT MASTER TIMETABLE */
            // Show all teachers' lectures in the logged-in
            // teacher's department.
            // Includes every semester, section and assigned class.

            $sql .= " WHERE EXISTS (
                        SELECT 1
                        FROM teachers my_department
                        WHERE my_department.user_id = ?
                        AND my_department.department = c.department
                      )";

            $params[] = $user['id'];

        } elseif ($user['role'] === 'student') {

            /* STUDENT TIMETABLE */
            // Only the logged-in student's assigned class.

            $sql .= " JOIN students st
                      ON st.class_id = c.id
                      AND st.user_id = ?";

            $params[] = $user['id'];
        }

        $sql .= " ORDER BY
                    c.semester,
                    c.section,
                    FIELD(t.day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'),
                    t.start_time,
                    u.full_name";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        json_response([
            'success' => true,
            'data' => $stmt->fetchAll()
        ]);
    }


    /* SAVE TIMETABLE */
    if ($entity === 'timetable' && $action === 'save' && $method === 'POST') {

        admin_only($user);

        $id = (int)($data['id'] ?? 0);
        $day = clean_string($data, 'day', 12);
        $subject = (int)($data['subject_id'] ?? 0);
        $teacher = (int)($data['teacher_id'] ?? 0);
        $class = (int)($data['class_id'] ?? 0);
        $room = (int)($data['classroom_id'] ?? 0);
        $start = (string)($data['start_time'] ?? '');
        $end = (string)($data['end_time'] ?? '');

        $validDays = [
            'Monday','Tuesday','Wednesday',
            'Thursday','Friday','Saturday'
        ];

        if (
            !in_array($day, $validDays, true) ||
            !$subject || !$teacher || !$class || !$room ||
            !preg_match('/^\d{2}:\d{2}$/', $start) ||
            !preg_match('/^\d{2}:\d{2}$/', $end) ||
            $end <= $start
        ) {
            json_response([
                'success' => false,
                'message' => 'Check the selected timetable details and time range.'
            ], 422);
        }

        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM timetable
             WHERE day=?
             AND id<>?
             AND start_time < ?
             AND end_time > ?
             AND (
                teacher_id=? OR
                class_id=? OR
                classroom_id=?
             )"
        );

        $stmt->execute([
            $day,$id,$end,$start,
            $teacher,$class,$room
        ]);

        if ((int)$stmt->fetchColumn() > 0) {
            json_response([
                'success' => false,
                'message' => 'Conflict: teacher, class or classroom is already scheduled during this time.'
            ], 409);
        }

        if ($id) {

            $stmt = $pdo->prepare(
                'UPDATE timetable
                 SET day=?,subject_id=?,teacher_id=?,class_id=?,
                     classroom_id=?,start_time=?,end_time=?
                 WHERE id=?'
            );

            $stmt->execute([
                $day,$subject,$teacher,$class,
                $room,$start,$end,$id
            ]);

        } else {

            $stmt = $pdo->prepare(
                'INSERT INTO timetable
                 (day,subject_id,teacher_id,class_id,classroom_id,start_time,end_time)
                 VALUES(?,?,?,?,?,?,?)'
            );

            $stmt->execute([
                $day,$subject,$teacher,$class,
                $room,$start,$end
            ]);
        }

        json_response([
            'success' => true,
            'message' => 'Timetable saved.'
        ]);
    }


    /* DELETE TIMETABLE ENTRY */
    if ($entity === 'timetable' && $action === 'delete' && $method === 'POST') {

        admin_only($user);

        $id = (int)($data['id'] ?? 0);

        $stmt = $pdo->prepare('DELETE FROM timetable WHERE id=?');
        $stmt->execute([$id]);

        json_response([
            'success' => true,
            'message' => 'Timetable entry deleted.'
        ]);
    }


    /* ENTITY CONFIGURATION */
    $tables = [

        'teachers' => [
            'list' => "SELECT
                t.id,
                t.teacher_code AS id_code,
                t.teacher_code AS teacher_id,
                u.full_name AS name,
                u.email,u.phone,
                t.department,
                u.id AS user_id
                FROM teachers t
                JOIN users u ON u.id=t.user_id
                ORDER BY u.full_name"
        ],

        'students' => [
            'list' => "SELECT
                s.id,s.roll_no,
                u.full_name AS name,
                s.batch,s.class_id,
                u.email,u.phone
                FROM students s
                LEFT JOIN users u ON u.id=s.user_id
                ORDER BY u.full_name"
        ],

        'subjects' => [
            'list' => "SELECT
                id,
                subject_code AS code,
                subject_name AS name,
                semester
                FROM subjects
                ORDER BY semester,subject_code"
        ],

        'classes' => [
            'list' => "SELECT
                id,department,semester,section
                FROM classes
                ORDER BY department,semester,section"
        ],

        'classrooms' => [
            'list' => "SELECT
                id,
                room_name AS roomName,
                building,
                room_type AS roomType,
                capacity
                FROM classrooms
                ORDER BY building,room_name"
        ]
    ];


    /* LIST ENTITIES */
    if (isset($tables[$entity]) && $action === 'list') {

        if (
            $user['role'] !== 'admin' &&
            !in_array($entity, ['classes','subjects','classrooms'], true)
        ) {
            json_response([
                'success' => false,
                'message' => 'Not allowed.'
            ], 403);
        }

        $rows = $pdo->query($tables[$entity]['list'])->fetchAll();

        json_response([
            'success' => true,
            'data' => $rows
        ]);
    }


    /* SAVE OR DELETE ENTITIES */
    if (
        isset($tables[$entity]) &&
        in_array($action, ['save','delete'], true)
    ) {

        admin_only($user);

        if ($method !== 'POST') {
            json_response([
                'success' => false,
                'message' => 'POST required.'
            ], 405);
        }

        $id = (int)($data['id'] ?? 0);


        /* DELETE RECORDS */
        if ($action === 'delete') {

            if ($id < 1) {
                json_response([
                    'success' => false,
                    'message' => 'Invalid record ID.'
                ], 422);
            }


            /* DELETE TEACHER */
            if ($entity === 'teachers') {

                $stmt = $pdo->prepare(
                    'SELECT user_id FROM teachers WHERE id=?'
                );

                $stmt->execute([$id]);
                $userId = $stmt->fetchColumn();

                if (!$userId) {
                    json_response([
                        'success' => false,
                        'message' => 'Teacher not found.'
                    ], 404);
                }

                $stmt = $pdo->prepare(
                    'SELECT COUNT(*) FROM timetable WHERE teacher_id=?'
                );

                $stmt->execute([$id]);

                if ((int)$stmt->fetchColumn() > 0) {
                    json_response([
                        'success' => false,
                        'message' => 'Cannot delete this teacher because timetable entries are assigned to them. Remove or reassign those entries first.'
                    ], 409);
                }

                $pdo->beginTransaction();

                try {

                    $stmt = $pdo->prepare(
                        'DELETE FROM teachers WHERE id=?'
                    );
                    $stmt->execute([$id]);

                    $stmt = $pdo->prepare(
                        'DELETE FROM users WHERE id=?'
                    );
                    $stmt->execute([$userId]);

                    $pdo->commit();

                } catch (Throwable $e) {

                    $pdo->rollBack();
                    throw $e;
                }

                json_response([
                    'success' => true,
                    'message' => 'Teacher and linked login account deleted successfully.'
                ]);
            }


            /* DELETE STUDENT AND LINKED LOGIN */
            if ($entity === 'students') {

                $stmt = $pdo->prepare(
                    'SELECT user_id FROM students WHERE id=?'
                );

                $stmt->execute([$id]);
                $userId = $stmt->fetchColumn();

                if (!$userId) {
                    json_response([
                        'success' => false,
                        'message' => 'Student not found.'
                    ], 404);
                }

                $pdo->beginTransaction();

                try {

                    $stmt = $pdo->prepare(
                        'DELETE FROM students WHERE id=?'
                    );
                    $stmt->execute([$id]);

                    $stmt = $pdo->prepare(
                        'DELETE FROM users WHERE id=?'
                    );
                    $stmt->execute([$userId]);

                    $pdo->commit();

                } catch (Throwable $e) {

                    $pdo->rollBack();
                    throw $e;
                }

                json_response([
                    'success' => true,
                    'message' => 'Student and linked login account deleted successfully.'
                ]);
            }


            /* DELETE CLASS - CHECK USAGE FIRST */
            if ($entity === 'classes') {

                $stmt = $pdo->prepare(
                    'SELECT COUNT(*) FROM timetable WHERE class_id=?'
                );

                $stmt->execute([$id]);

                if ((int)$stmt->fetchColumn() > 0) {
                    json_response([
                        'success' => false,
                        'message' => 'Cannot delete this class because timetable entries are assigned to it. Delete or reassign those timetable entries first.'
                    ], 409);
                }

                $stmt = $pdo->prepare(
                    'SELECT COUNT(*) FROM students WHERE class_id=?'
                );

                $stmt->execute([$id]);

                if ((int)$stmt->fetchColumn() > 0) {
                    json_response([
                        'success' => false,
                        'message' => 'Cannot delete this class because students are assigned to it. Reassign those students first.'
                    ], 409);
                }
            }


            /* DELETE CLASSROOM - CHECK TIMETABLE */
            if ($entity === 'classrooms') {

                $stmt = $pdo->prepare(
                    'SELECT COUNT(*) FROM timetable WHERE classroom_id=?'
                );

                $stmt->execute([$id]);

                if ((int)$stmt->fetchColumn() > 0) {
                    json_response([
                        'success' => false,
                        'message' => 'Cannot delete this classroom because timetable entries are assigned to it. Delete or reassign those entries first.'
                    ], 409);
                }
            }


            /* DELETE SUBJECT - CHECK TIMETABLE */
            if ($entity === 'subjects') {

                $stmt = $pdo->prepare(
                    'SELECT COUNT(*) FROM timetable WHERE subject_id=?'
                );

                $stmt->execute([$id]);

                if ((int)$stmt->fetchColumn() > 0) {
                    json_response([
                        'success' => false,
                        'message' => 'Cannot delete this subject because it is used in the timetable. Delete or reassign those entries first.'
                    ], 409);
                }
            }


            /* NORMAL DELETE */
            $deleteTables = [
                'subjects' => 'subjects',
                'classes' => 'classes',
                'classrooms' => 'classrooms'
            ];

            if (!isset($deleteTables[$entity])) {
                json_response([
                    'success' => false,
                    'message' => 'Invalid delete request.'
                ], 400);
            }

            $stmt = $pdo->prepare(
                "DELETE FROM {$deleteTables[$entity]} WHERE id=?"
            );

            $stmt->execute([$id]);

            json_response([
                'success' => true,
                'message' => 'Record deleted successfully.'
            ]);
        }


        /* SAVE SUBJECT */
        if ($entity === 'subjects') {

            $code = clean_string($data, 'code', 40);
            $name = clean_string($data, 'name', 180);
            $sem = (int)($data['semester'] ?? 0);

            if ($code === '' || $name === '' || $sem < 1 || $sem > 8) {
                json_response([
                    'success' => false,
                    'message' => 'Enter a valid subject code, name and semester between 1 and 8.'
                ], 422);
            }

            if ($id) {

                $st = $pdo->prepare(
                    'UPDATE subjects SET subject_code=?,subject_name=?,semester=? WHERE id=?'
                );

                $st->execute([$code,$name,$sem,$id]);

            } else {

                $st = $pdo->prepare(
                    'INSERT INTO subjects(subject_code,subject_name,semester) VALUES(?,?,?)'
                );

                $st->execute([$code,$name,$sem]);
            }
        }


        /* SAVE CLASS */
        elseif ($entity === 'classes') {

            $dep = clean_string($data, 'department', 100);
            $sem = (int)($data['semester'] ?? 0);
            $sec = clean_string($data, 'section', 20);

            if ($dep === '' || $sec === '' || $sem < 1 || $sem > 8) {
                json_response([
                    'success' => false,
                    'message' => 'Enter a department, section and valid semester between 1 and 8.'
                ], 422);
            }

            if ($id) {

                $st = $pdo->prepare(
                    'UPDATE classes SET department=?,semester=?,section=? WHERE id=?'
                );

                $st->execute([$dep,$sem,$sec,$id]);

            } else {

                $st = $pdo->prepare(
                    'INSERT INTO classes(department,semester,section) VALUES(?,?,?)'
                );

                $st->execute([$dep,$sem,$sec]);
            }
        }


        /* SAVE CLASSROOM */
        elseif ($entity === 'classrooms') {

            $room = clean_string($data, 'roomName', 80);
            $building = clean_string($data, 'building', 100);
            $type = clean_string($data, 'roomType', 30);
            $capacity = (int)($data['capacity'] ?? 0);

            $validTypes = [
                'Classroom',
                'Laboratory',
                'Seminar Hall'
            ];

            if (
                $room === '' ||
                $building === '' ||
                !in_array($type, $validTypes, true) ||
                $capacity < 1
            ) {
                json_response([
                    'success' => false,
                    'message' => 'Enter a valid room name, building, room type and capacity.'
                ], 422);
            }

            if ($id) {

                $st = $pdo->prepare(
                    'UPDATE classrooms
                     SET room_name=?,building=?,room_type=?,capacity=?
                     WHERE id=?'
                );

                $st->execute([
                    $room,$building,$type,$capacity,$id
                ]);

            } else {

                $st = $pdo->prepare(
                    'INSERT INTO classrooms(room_name,building,room_type,capacity)
                     VALUES(?,?,?,?)'
                );

                $st->execute([
                    $room,$building,$type,$capacity
                ]);
            }
        }


        /* SAVE TEACHER */
        elseif ($entity === 'teachers') {

            $name = clean_string($data, 'name', 150);
            $code = clean_string($data, 'teacherId', 40);
            $dep = clean_string($data, 'department', 100);
            $email = trim((string)($data['email'] ?? ''));
            $phone = trim((string)($data['phone'] ?? ''));

            if ($name === '' || $code === '' || $dep === '') {
                json_response([
                    'success' => false,
                    'message' => 'Teacher name, ID and department are required.'
                ], 422);
            }

            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                json_response([
                    'success' => false,
                    'message' => 'Invalid email.'
                ], 422);
            }

            if ($id) {

                $st = $pdo->prepare(
                    'SELECT user_id FROM teachers WHERE id=?'
                );

                $st->execute([$id]);
                $uid = $st->fetchColumn();

                if (!$uid) {
                    json_response([
                        'success' => false,
                        'message' => 'Teacher account not found.'
                    ], 404);
                }

                $st = $pdo->prepare(
                    'UPDATE users SET full_name=?,email=?,phone=? WHERE id=?'
                );

                $st->execute([
                    $name,$email ?: null,$phone ?: null,$uid
                ]);

                $st = $pdo->prepare(
                    'UPDATE teachers SET teacher_code=?,department=? WHERE id=?'
                );

                $st->execute([$code,$dep,$id]);

            } else {

                $defaultPassword = 'staffbgsbu@12';

                $pdo->beginTransaction();

                try {

                    $st = $pdo->prepare(
                        "INSERT INTO users
                         (role,username,password_hash,full_name,email,phone)
                         VALUES('staff',?,?,?,?,?)"
                    );

                    $st->execute([
                        $code,
                        password_hash($defaultPassword, PASSWORD_DEFAULT),
                        $name,
                        $email ?: null,
                        $phone ?: null
                    ]);

                    $uid = (int)$pdo->lastInsertId();

                    $st = $pdo->prepare(
                        'INSERT INTO teachers(user_id,teacher_code,department)
                         VALUES(?,?,?)'
                    );

                    $st->execute([$uid,$code,$dep]);

                    $pdo->commit();

                } catch (Throwable $e) {

                    $pdo->rollBack();
                    throw $e;
                }

                json_response([
                    'success' => true,
                    'message' => 'Teacher created successfully.',
                    'initial_password' => $defaultPassword
                ]);
            }
        }


        /* SAVE STUDENT */
        elseif ($entity === 'students') {

            $name = clean_string($data, 'name', 150);
            $roll = clean_string($data, 'rollNo', 60);
            $batch = clean_string($data, 'batch', 40);
            $classId = (int)($data['class_id'] ?? 0);

            if ($name === '' || $roll === '' || $batch === '') {
                json_response([
                    'success' => false,
                    'message' => 'Student name, roll number and batch are required.'
                ], 422);
            }

            if ($id) {

                $st = $pdo->prepare(
                    'SELECT user_id FROM students WHERE id=?'
                );

                $st->execute([$id]);
                $uid = $st->fetchColumn();

                if (!$uid) {
                    json_response([
                        'success' => false,
                        'message' => 'Student account not found.'
                    ], 404);
                }

                $st = $pdo->prepare(
                    'UPDATE users SET full_name=? WHERE id=?'
                );

                $st->execute([$name,$uid]);

                $st = $pdo->prepare(
                    'UPDATE students SET roll_no=?,batch=?,class_id=? WHERE id=?'
                );

                $st->execute([
                    $roll,$batch,$classId ?: null,$id
                ]);

            } else {

                $defaultPassword = 'bgsbu@123';

                $pdo->beginTransaction();

                try {

                    $st = $pdo->prepare(
                        "INSERT INTO users
                         (role,username,password_hash,full_name)
                         VALUES('student',?,?,?)"
                    );

                    $st->execute([
                        $roll,
                        password_hash($defaultPassword, PASSWORD_DEFAULT),
                        $name
                    ]);

                    $uid = (int)$pdo->lastInsertId();

                    $st = $pdo->prepare(
                        'INSERT INTO students(user_id,roll_no,batch,class_id)
                         VALUES(?,?,?,?)'
                    );

                    $st->execute([
                        $uid,$roll,$batch,$classId ?: null
                    ]);

                    $pdo->commit();

                } catch (Throwable $e) {

                    $pdo->rollBack();
                    throw $e;
                }

                json_response([
                    'success' => true,
                    'message' => 'Student registered successfully.',
                    'initial_password' => $defaultPassword
                ]);
            }
        }


        json_response([
            'success' => true,
            'message' => 'Record saved successfully.'
        ]);
    }


    /* UNKNOWN REQUEST */
    json_response([
        'success' => false,
        'message' => 'Unknown API request.'
    ], 404);


} catch (Throwable $e) {

    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    if (ob_get_level() > 0) {
        ob_clean();
    }

    error_log('API ERROR: ' . $e->getMessage());

    $message = 'A server or database error occurred. Check the PHP error log.';

    if ($e instanceof PDOException) {

        $code = (string)$e->getCode();

        if ($code === '23000') {
            $message = 'Duplicate record or database relationship error. Check whether this ID, username or code already exists, or whether the record is being used elsewhere.';
        }
    }

    http_response_code(500);

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'success' => false,
        'message' => $message
    ]);

    exit;
}
