<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <nav class="navbar navbar-expand-lg bg-body-tertiary bg-light bg-opacity-10 shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="/devclub/home">DevClub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"><svg viewBox="0 0 100 80" width="40" height="40">
                        <rect width="100" height="20"></rect>
                        <rect y="30" width="100" height="20"></rect>
                        <rect y="60" width="100" height="20"></rect>
                    </svg></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link active" aria-current="page" href="/devclub/home">Home</a>
                    <a class="nav-link" href="/devclub/student">จัดการสมาชิก</a>
                </div>
            </div>
        </div>
    </nav>
</head>

<body>
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="/devclub/student" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="q" id="search" class="form-control" placeholder="ค้นหานักศึกษา..."
                        value="<?= htmlspecialchars($q ?? '') ?>">
                    <button class="btn btn-primary" type="submit">ค้นหา</button>
                </div>
            </form>
            <div class="mt-2 mb-2"><a href="student/create" class="btn btn-primary">เพิ่มสมาชิก</a> </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light text-uppercase rounded-2 shadow-sm">
                        <tr>
                            <th>ลำดับ</th>
                            <th>ชื่อ-นามสกุล</th>
                            <th>อีเมล</th>
                            <th>ปีการศึกษา</th>
                            <th>สาขา</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody id="activityTable">
                        <?php foreach ($students as $s): ?>
                            <tr>
                                <td><?= htmlspecialchars($s['id']) ?></td>
                                <td><?= htmlspecialchars($s['username']) ?></td>
                                <td><?= htmlspecialchars($s['email']) ?></td>
                                <td><?= htmlspecialchars($s['year']) ?></td>
                                <td><?= htmlspecialchars($s['majorName'] ?? 'N/A') ?></td>
                                <td>
                                    <a href="student/edit/<?= $s['id'] ?>" class="btn btn-sm btn-outline-warning me-1"
                                        title="แก้ไข">แก้ไข
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="student/delete/<?= $s['id'] ?>" method="post" class="d-inline">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('คุณแน่ใจว่าจะลบสมาชิกคนนี้?')" title="ลบ">ลบ
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>