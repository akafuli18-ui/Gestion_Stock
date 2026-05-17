<?php
class User
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function login(string $username, string $password): bool
    {
        $stmt = $this->db->getPdo()->prepare('SELECT * FROM users WHERE username = ? AND status = 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            $_SESSION['user'] = $user;
            return true;
        }

        return false;
    }

    public function isAuthenticated(): bool
    {
        return !empty($_SESSION['user']);
    }

    public function requireAuth(): array
    {
        if (!$this->isAuthenticated()) {
            header('Location: index.php');
            exit;
        }

        return $_SESSION['user'];
    }

    public function isAdmin(): bool
    {
        return $this->isAuthenticated() && ($_SESSION['user']['role'] ?? '') === 'admin';
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_destroy();
    }

    public function all(): array
    {
        $stmt = $this->db->getPdo()->query('SELECT id, fullname, email, username, role, status, created_at FROM users ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->getPdo()->prepare('SELECT id, fullname, email, username, role, status FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->getPdo()->prepare('INSERT INTO users (fullname, email, username, password, role, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        return $stmt->execute([
            $data['fullname'],
            $data['email'],
            $data['username'],
            $hash,
            $data['role'],
            $data['status'] ? 1 : 0,
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $params = [
            $data['fullname'],
            $data['email'],
            $data['username'],
            $data['role'],
            $data['status'] ? 1 : 0,
            $id,
        ];

        if (!empty($data['password'])) {
            $sql = 'UPDATE users SET fullname = ?, email = ?, username = ?, password = ?, role = ?, status = ? WHERE id = ?';
            $params = [
                $data['fullname'],
                $data['email'],
                $data['username'],
                password_hash($data['password'], PASSWORD_DEFAULT),
                $data['role'],
                $data['status'] ? 1 : 0,
                $id,
            ];
        } else {
            $sql = 'UPDATE users SET fullname = ?, email = ?, username = ?, role = ?, status = ? WHERE id = ?';
        }

        $stmt = $this->db->getPdo()->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->getPdo()->prepare('DELETE FROM users WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function ensureAdmin(): void
    {
        $stmt = $this->db->getPdo()->query('SELECT COUNT(*) AS total FROM users');
        $count = (int) $stmt->fetchColumn();

        if ($count === 0) {
            $hash = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $this->db->getPdo()->prepare('INSERT INTO users (fullname, email, username, password, role, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
            $stmt->execute([
                'Administrateur',
                'admin@localhost',
                'admin',
                $hash,
                'admin',
                1,
            ]);
        }
    }
}
