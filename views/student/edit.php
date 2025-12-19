<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Member</title>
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

    <h1 class="text-5 text-center">แก้ไขสมาชิก</h1>
    <form class="m-5" method="post">
        <div class="mb-3">
            <label for="username" class="form-label">ชื่อ-นามสกุล</label>
            <input type="text" class="form-control" id="username" name="username" aria-describedby="username"
                value="<?= htmlspecialchars($old['username'] ?? '') ?>">
            <?php if (isset($errors['username'])): ?>
                <div class="form-text text-danger"><?= $errors['username'] ?></div>
            <?php endif; ?>
        </div>
        <label for="email" class="form-label">อีเมล</label>
        <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp"
            value="<?= htmlspecialchars($old['email'] ?? '') ?>">
        <?php if (isset($errors['email'])): ?>
            <div class="form-text text-danger"><?= $errors['email'] ?></div>
        <?php endif; ?>
        </div>

        <div class="mt-3">
            <label for="year" class="form-label">ชั้นปี</label>
            <select class="form-select" id="year" name="year" aria-label="year">
                <option selected>เลือกชั้นปี</option>
                <option value="2568" <?= ($old['year'] ?? '') == '2568' ? 'selected' : '' ?>>ปี 2568</option>
                <option value="2567" <?= ($old['year'] ?? '') == '2567' ? 'selected' : '' ?>>ปี 2567</option>
                <option value="2566" <?= ($old['year'] ?? '') == '2566' ? 'selected' : '' ?>>ปี 2566</option>
                <option value="2565" <?= ($old['year'] ?? '') == '2565' ? 'selected' : '' ?>>ปี 2565</option>
            </select>
            <?php if (isset($errors['year'])): ?>
                <div class="form-text text-danger"><?= $errors['year'] ?></div>
            <?php endif; ?>
        </div>

        <div class="mt-3">
            <label for="majorId" class="form-label">สาขา</label>
            <select class="form-select" id="majorId" name="majorId" aria-label="majorId">
                <option selected>เลือกสาขา</option>
                <?php foreach ($majors as $major): ?>
                    <option value="<?= $major['majorId'] ?>" <?= ($old['majorId'] ?? '') == $major['majorId'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($major['majorName']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['majorId'])): ?>
                <div class="form-text text-danger"><?= $errors['majorId'] ?></div>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary mt-5">Update</button>

    </form>
</body>

</html>