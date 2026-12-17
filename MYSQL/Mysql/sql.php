<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$error = null;
$rows = [];

try {
    $mysqli = new mysqli("localhost", "root", "");
    $mysqli->set_charset("utf8mb4");

    $mysqli->query("CREATE DATABASE IF NOT EXISTS THOITRANG");
    $mysqli->select_db("THOITRANG");

    $mysqli->query("
        CREATE TABLE IF NOT EXISTS THOITRANG (
            id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
            img VARCHAR(100) NOT NULL,
            names VARCHAR(50) NOT NULL,
            price VARCHAR(30) NOT NULL
        )
    ");

    $mysqli->query("
        CREATE TABLE IF NOT EXISTS persons (
            id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
            first_name VARCHAR(50) NOT NULL,
            last_name VARCHAR(50) NOT NULL,
            email VARCHAR(100) NOT NULL
        )
    ");

    $mysqli->query("
        INSERT IGNORE INTO persons (id, first_name, last_name, email)
        VALUES
            (1, 'Peter', 'Parker', 'peterparker@mail.com'),
            (2, 'John', 'Rambo', 'johnrambo@mail.com'),
            (3, 'Clark', 'Kent', 'clarkkent@mail.com'),
            (4, 'John', 'Carter', 'johncarter@mail.com'),
            (5, 'Harry', 'Potter', 'harrypotter@mail.com'),
            (6, 'vo cong', 'dinh', 'dinhvcvm@gmail.com'),
            (7, 'Minh_Tram', 'Nguyen', 'minhtramvm@gmail.com'),
            (8, 'Hermione', 'Granger', 'hermionegranger@mail.com'),
            (9, 'Ron', 'Weasley', 'ronweasley@mail.com'),
            (15, 'Thanh Van', 'Nguyen', 'dinhvcvm111@gmail.com'),
            (16, 'Thanh Van', 'Nguyen', 'dinhvcvm111111@gmail.com')
    ");

    $result = $mysqli->query("
        SELECT id, first_name, last_name, email
        FROM persons
        ORDER BY id
    ");
    $rows = $result->fetch_all(MYSQLI_ASSOC);
    $mysqli->close();
} catch (Throwable $e) {
    $error = $e->getMessage();
}

function escapeHtml($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Danh sách người dùng</title>
    <style>
        :root {
            color-scheme: light;
            --primary: #635bff;
            --primary-dark: #4338ca;
            --text: #182230;
            --muted: #667085;
            --line: #eaecf0;
            --surface: #ffffff;
            --background: #f7f8fc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            padding: 48px 20px;
            background:
                radial-gradient(circle at 10% 0%, rgba(99, 91, 255, 0.16), transparent 30%),
                radial-gradient(circle at 90% 10%, rgba(45, 212, 191, 0.12), transparent 24%),
                var(--background);
            color: var(--text);
            font-family: Inter, ui-sans-serif, "Segoe UI", Arial, sans-serif;
        }

        .page {
            width: min(1100px, 100%);
            margin: 0 auto;
        }

        .hero {
            position: relative;
            overflow: hidden;
            margin-bottom: 28px;
            padding: 38px 42px;
            border-radius: 24px;
            background: linear-gradient(125deg, #302b63 0%, #635bff 55%, #7c3aed 100%);
            color: #fff;
            box-shadow: 0 24px 60px rgba(49, 46, 129, 0.24);
        }

        .hero::after {
            content: "";
            position: absolute;
            right: -70px;
            bottom: -110px;
            width: 270px;
            height: 270px;
            border: 45px solid rgba(255, 255, 255, 0.08);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 32px;
        }

        .eyebrow {
            margin: 0 0 8px;
            color: #c7d2fe;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: clamp(2rem, 5vw, 3.25rem);
            line-height: 1.05;
            letter-spacing: -0.045em;
        }

        .subtitle {
            margin: 10px 0 0;
            max-width: 620px;
            color: #d9d7ff;
            line-height: 1.65;
        }

        .hero-stat {
            flex: 0 0 auto;
            min-width: 150px;
            padding: 18px 22px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(12px);
        }

        .hero-stat strong {
            display: block;
            font-size: 2.1rem;
            line-height: 1;
        }

        .hero-stat span {
            display: block;
            margin-top: 8px;
            color: #dddafe;
            font-size: 0.82rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .card {
            overflow: hidden;
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 22px;
            background: var(--surface);
            box-shadow: 0 24px 70px rgba(15, 23, 42, 0.10);
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 22px 26px;
            border-bottom: 1px solid var(--line);
        }

        .toolbar-title {
            font-size: 1.05rem;
            font-weight: 750;
        }

        .toolbar-title span {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 0.82rem;
            font-weight: 400;
        }

        .search {
            display: flex;
            align-items: center;
            width: min(320px, 100%);
            padding: 0 14px;
            border: 1px solid #d0d5dd;
            border-radius: 12px;
            background: #fff;
            transition: border-color 160ms ease, box-shadow 160ms ease;
        }

        .search:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(99, 91, 255, 0.12);
        }

        .search svg {
            flex: 0 0 auto;
            color: #98a2b3;
        }

        .search input {
            width: 100%;
            padding: 11px 10px;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--text);
            font: inherit;
            font-size: 0.9rem;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 17px 24px;
            text-align: left;
            white-space: nowrap;
        }

        th {
            border-bottom: 1px solid var(--line);
            background: #f9fafb;
            color: #475569;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        td {
            border-bottom: 1px solid var(--line);
            font-size: 0.95rem;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        tbody tr {
            transition: background-color 160ms ease, transform 160ms ease;
        }

        tbody tr:hover {
            background: #f7f7ff;
        }

        .id {
            display: inline-flex;
            min-width: 34px;
            justify-content: center;
            padding: 5px 9px;
            border-radius: 9px;
            background: #eef2ff;
            color: var(--primary-dark);
            font-weight: 700;
        }

        .person {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            display: inline-flex;
            width: 38px;
            height: 38px;
            flex: 0 0 auto;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: linear-gradient(135deg, #e0e7ff, #ede9fe);
            color: var(--primary-dark);
            font-size: 0.82rem;
            font-weight: 800;
        }

        .name {
            font-weight: 700;
        }

        .email {
            color: #475467;
        }

        .alert {
            padding: 18px 20px;
            border: 1px solid #fecaca;
            border-radius: 12px;
            background: #fef2f2;
            color: #991b1b;
        }

        .empty-search {
            display: none;
            padding: 32px;
            color: var(--muted);
            text-align: center;
        }

        @media (max-width: 620px) {
            body {
                padding: 28px 14px;
            }

            .hero {
                padding: 30px 24px;
            }

            .hero-content {
                align-items: flex-start;
                flex-direction: column;
            }

            .toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .search {
                width: 100%;
            }

            th,
            td {
                padding: 15px 16px;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <header class="hero">
            <div class="hero-content">
                <div>
                    <p class="eyebrow">MySQL Dashboard</p>
                    <h1>Danh sách người dùng</h1>
                    <p class="subtitle">Quản lý và theo dõi dữ liệu người dùng được đồng bộ trực tiếp từ cơ sở dữ liệu MySQL.</p>
                </div>
                <?php if (!$error): ?>
                    <div class="hero-stat">
                        <strong><?= count($rows) ?></strong>
                        <span>Tổng bản ghi</span>
                    </div>
                <?php endif; ?>
            </div>
        </header>

        <section class="card" aria-label="Danh sách người dùng">
            <?php if ($error): ?>
                <div class="alert">Không thể tải dữ liệu: <?= escapeHtml($error) ?></div>
            <?php elseif (empty($rows)): ?>
                <div class="alert">Chưa có dữ liệu trong bảng persons.</div>
            <?php else: ?>
                <div class="toolbar">
                    <div class="toolbar-title">
                        Người dùng
                        <span>Danh sách dữ liệu mới nhất</span>
                    </div>
                    <label class="search">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"></circle>
                            <path d="M20 20L16.5 16.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        </svg>
                        <input id="user-search" type="search" placeholder="Tìm theo tên hoặc email..." aria-label="Tìm người dùng">
                    </label>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>First name</th>
                                <th>Last name</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rows as $row): ?>
                                <tr>
                                    <td><span class="id"><?= escapeHtml($row["id"]) ?></span></td>
                                    <td>
                                        <div class="person">
                                            <span class="avatar"><?= escapeHtml(substr($row["first_name"], 0, 1) . substr($row["last_name"], 0, 1)) ?></span>
                                            <span class="name"><?= escapeHtml($row["first_name"]) ?></span>
                                        </div>
                                    </td>
                                    <td class="name"><?= escapeHtml($row["last_name"]) ?></td>
                                    <td class="email"><?= escapeHtml($row["email"]) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="empty-search" id="empty-search">Không tìm thấy người dùng phù hợp.</div>
            <?php endif; ?>
        </section>
    </main>

    <script>
        const searchInput = document.getElementById("user-search");
        const tableRows = Array.from(document.querySelectorAll("tbody tr"));
        const emptySearch = document.getElementById("empty-search");

        if (searchInput) {
            searchInput.addEventListener("input", () => {
                const query = searchInput.value.trim().toLowerCase();
                let visibleCount = 0;

                tableRows.forEach((row) => {
                    const matches = row.textContent.toLowerCase().includes(query);
                    row.style.display = matches ? "" : "none";
                    visibleCount += matches ? 1 : 0;
                });

                if (emptySearch) {
                    emptySearch.style.display = visibleCount === 0 ? "block" : "none";
                }
            });
        }
    </script>
</body>
</html>
