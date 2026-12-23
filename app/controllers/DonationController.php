<?php
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../models/Donation.php';
class DonationController
{
    private Donation $donations;
    private array $categories = ['Zakat', 'Sadaqah', 'Fitrana', 'General Charity'];
    private array $methods = ['Cash', 'Bank Transfer', 'Mobile Banking', 'Other'];
    public function __construct()
    {
        $this->donations = new Donation(db());
    }
    private function validate(): array
    {
        $d = ['amount' => trim((string) ($_POST['amount'] ?? '')), 'category' => (string) ($_POST['category'] ?? ''), 'payment_method' => (string) ($_POST['payment_method'] ?? ''), 'reference' => trim((string) ($_POST['reference'] ?? '')), 'anonymous' => isset($_POST['anonymous']) ? 1 : 0, 'note' => trim((string) ($_POST['note'] ?? ''))];
        $errors = [];
        if (!is_numeric($d['amount']) || (float) $d['amount'] <= 0 || (float) $d['amount'] > 100000000)
            $errors[] = 'Enter a donation amount greater than 0.';
        if (!in_array($d['category'], $this->categories, true))
            $errors[] = 'Select a valid donation category.';
        if (!in_array($d['payment_method'], $this->methods, true))
            $errors[] = 'Select a valid payment method.';
        if (strlen($d['reference']) > 100 || strlen($d['note']) > 500)
            $errors[] = 'Reference or note is too long.';
        $d['amount'] = (float) $d['amount'];
        return [$d, $errors];
    }
    public function create(): array
    {
        $data = ['amount' => '', 'category' => 'Zakat', 'payment_method' => 'Cash', 'reference' => '', 'anonymous' => 0, 'note' => ''];
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            [$data, $errors] = $this->validate();
            if (!$errors) {
                $id = $this->donations->create($data + ['donor_id' => (int) $_SESSION['user']['id']]);
                flash('success', "Donation #{$id} submitted. It is pending verification.");
                redirect('history.php');
            }
        }
        return compact('data', 'errors');
    }
    public function history(): array
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $rows = $this->donations->forDonor((int) $_SESSION['user']['id'], $q);
        return compact('q', 'rows');
    }
    public function edit(): array
    {
        $id = (int) ($_GET['id'] ?? 0);
        $donor = (int) $_SESSION['user']['id'];
        $record = $this->donations->findOwned($id, $donor);
        if (!$record) {
            http_response_code(404);
            exit('Donation not found.');
        }
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            [$data, $errors] = $this->validate();
            if (!$errors) {
                $this->donations->updateOwned($id, $donor, $data);
                flash('success', 'Donation updated if it was still pending.');
                redirect('history.php');
            }
            $record = array_merge($record, $data);
        }
        return compact('record', 'errors');
    }
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }
        csrf_check();
        $this->donations->deleteOwned((int) ($_POST['id'] ?? 0), (int) $_SESSION['user']['id']);
        flash('success', 'Donation deleted if it was still pending.');
        redirect('history.php');
    }
    public function api(): never
    {
        header('Content-Type: application/json; charset=utf-8');
        $q = trim((string) ($_GET['q'] ?? ''));
        echo json_encode(['ok' => true, 'donations' => $this->donations->forDonor((int) $_SESSION['user']['id'], $q)]);
        exit;
    }
}
