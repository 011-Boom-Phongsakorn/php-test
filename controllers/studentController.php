<?php
require_once __DIR__ . '/../config/config.php';

class studentController extends Controller
{
    private Student $student;
    private Major $major;

    public function __construct()
    {
        $this->student = new Student();
        $this->major = new Major();
    }

    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');

        if ($q !== '') {
            $students = $this->student->all($q);
        } else {
            $students = $this->student->all(null);
        }

        $this->view("student/index", [
            'students' => $students,
            'q' => $q,
        ]);
        
    }


    public function create(): void
    {
        $errors = [];
        $old = ['username' => '', 'email' => '', 'year' => '', 'majorId' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->sanitize($_POST);

            $errors = $this->validate($old);
            if (!$errors && $this->student->emailExists($old['email'])) {
                $errors['email'] = "อีเมลนี้ถูกใช้แล้ว";
            }

            if (!$errors) {
                $this->student->create($old);
                $this->redirect("student");
            }
        }

        $this->view("student/create", [
            'errors' => $errors,
            'old' => $old,
            'majors' => $this->major->getAll(),
        ]);
    }

    public function edit($id): void
    {
        $id = (int) $id;
        $student = $this->student->find($id);
        if (!$student) {
            http_response_code(404);
            echo "Student not found";
            return;
        }

        $errors = [];
        $old = $student;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->sanitize($_POST);

            $errors = $this->validate($old);
            if (!$errors && $this->student->emailExists($old['email'], $id)) {
                $errors['email'] = "อีเมลนี้ถูกใช้แล้ว";
            }

            if (!$errors) {
                $this->student->update($id, $old);
                $this->redirect("student");
            }
        }

        $this->view("student/edit", [
            'errors' => $errors,
            'old' => $old,
            'id' => $id,
            'majors' => $this->major->getAll(),
        ]);
    }

    public function delete($id): void
    {
        $id = (int) $id;

        // กันการลบด้วย GET (ปลอดภัยกว่า)
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo "Method Not Allowed";
            return;
        }

        $this->student->delete($id);
        $this->redirect("student");
    }

    private function sanitize(array $input): array
    {
        return [
            'username' => trim($input['username'] ?? ''),
            'email' => trim($input['email'] ?? ''),
            'year' => trim($input['year'] ?? ''),
            'majorId' => trim($input['majorId'] ?? ''),
        ];
    }

    private function validate(array $data): array
    {
        $errors = [];

        if ($data['username'] === '' || mb_strlen($data['username']) < 3) {
            $errors['username'] = "กรุณากรอกชื่อ-นามสกุล (อย่างน้อย 3 ตัวอักษร)";
        }

        if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "รูปแบบอีเมลไม่ถูกต้อง";
        }

        // if ($data['majorId'] === '' || !in_array($data['majorId'], $this->majors, true)) {
        //     $errors['majorId'] = "กรุณาเลือกสาขาที่ศึกษา";
        // }

        if ($data['year'] === '' || !ctype_digit((string) $data['year'])) {
            $errors['year'] = "ปีการศึกษาต้องเป็นตัวเลข (พ.ศ.)";
        } else {
            $year = (int) $data['year'];
            if ($year < 2500 || $year > 2700) {
                $errors['year'] = "ปีการศึกษาไม่สมเหตุสมผล (เช่น 2566)";
            }
        }

        return $errors;
    }
}
