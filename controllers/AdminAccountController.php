<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../dal/AdminAccountDAL.php';

class AdminAccountController
{
    private AdminAccountDAL $accounts;

    public function __construct()
    {
        global $pdo;
        $this->accounts = new AdminAccountDAL($pdo);
    }

    public function handle(): void
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        }

        $accounts = $this->accounts->getAll();
        $editAccount = !empty($_GET['edit']) ? $this->accounts->getById((int)$_GET['edit']) : null;
        require __DIR__ . '/../views/admin/admin_accounts.php';
    }

    private function handlePost(): void
    {
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
            $this->redirect('error', 'Your session expired. Please try again.');
        }

        $action = $_POST['account_action'] ?? '';
        try {
            if ($action === 'delete') {
                $this->deleteAccount((int)($_POST['id'] ?? 0));
                $this->redirect('success', 'Administrator account deleted.');
            }
            if ($action === 'create' || $action === 'update') {
                $id = $action === 'update' ? (int)($_POST['id'] ?? 0) : 0;
                $data = $this->validatedData($id, $action === 'create');
                if ($action === 'create') {
                    $this->accounts->create($data, password_hash($data['password'], PASSWORD_DEFAULT));
                    $this->redirect('success', 'Administrator account created.');
                }

                $account = $this->accounts->getById($id);
                if (!$account) throw new InvalidArgumentException('Administrator account not found.');
                if ($id === (int)$_SESSION['user_id'] && $data['status'] !== 'ACTIVE') {
                    throw new DomainException('You cannot disable the account you are currently using.');
                }
                if ($account['status'] === 'ACTIVE' && $data['status'] === 'DISABLED' && $this->accounts->activeCount() <= 1) {
                    throw new DomainException('At least one active administrator account is required.');
                }
                $hash = $data['password'] !== '' ? password_hash($data['password'], PASSWORD_DEFAULT) : null;
                $this->accounts->update($id, $data, $hash);
                if ($id === (int)$_SESSION['user_id']) {
                    $_SESSION['user_name'] = $data['full_name'];
                }
                $this->redirect('success', $hash ? 'Account details and password updated.' : 'Account details updated.');
            }
            throw new InvalidArgumentException('Unknown account action.');
        } catch (PDOException $e) {
            $code = (int)($e->errorInfo[1] ?? 0);
            $message = $code === 1062 ? 'That email address is already in use.' : ($code === 1451 ? 'This account is connected to existing records. Disable it instead of deleting it.' : 'The account change could not be saved.');
            $this->redirect('error', $message);
        } catch (Throwable $e) {
            $this->redirect('error', $e->getMessage());
        }
    }

    private function validatedData(int $id, bool $passwordRequired): array
    {
        $name = trim(preg_replace('/\s+/', ' ', (string)($_POST['full_name'] ?? '')));
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $mobile = trim((string)($_POST['mobile'] ?? ''));
        $country = trim((string)($_POST['country'] ?? ''));
        $status = strtoupper((string)($_POST['status'] ?? 'ACTIVE'));
        $password = (string)($_POST['password'] ?? '');
        $confirmation = (string)($_POST['confirm_password'] ?? '');

        if ($name === '' || strlen($name) > 255) throw new InvalidArgumentException('Enter the administrator name.');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) throw new InvalidArgumentException('Enter a valid email address.');
        if ($this->accounts->emailBelongsToAnother($email, $id)) throw new InvalidArgumentException('That email address is already in use.');
        if (!in_array($status, ['ACTIVE', 'DISABLED'], true)) throw new InvalidArgumentException('Choose a valid account status.');
        if ($passwordRequired && $password === '') throw new InvalidArgumentException('Enter a password for the new administrator.');
        if ($password !== '' && strlen($password) < 8) throw new InvalidArgumentException('Passwords must contain at least 8 characters.');
        if ($password !== $confirmation) throw new InvalidArgumentException('Password confirmation does not match.');
        if (strlen($mobile) > 50 || strlen($country) > 100) throw new InvalidArgumentException('Phone or country is too long.');

        return compact('name', 'email', 'mobile', 'country', 'status', 'password') + ['full_name' => $name];
    }

    private function deleteAccount(int $id): void
    {
        $account = $this->accounts->getById($id);
        if (!$account) throw new InvalidArgumentException('Administrator account not found.');
        if ($id === (int)$_SESSION['user_id']) throw new DomainException('You cannot delete the account you are currently using.');
        if ($account['status'] === 'ACTIVE' && $this->accounts->activeCount() <= 1) throw new DomainException('At least one active administrator account is required.');
        $this->accounts->delete($id);
    }

    private function redirect(string $type, string $message): void
    {
        header('Location: admin_accounts.php?' . http_build_query([$type => $message]));
        exit;
    }
}
