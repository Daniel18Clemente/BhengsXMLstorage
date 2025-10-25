<?php
// xml_db.php - XML-based database operations for Bheng's Korean Food
class XMLDatabase {
    private $usersFile = 'data/users.xml';
    private $transactionsFile = 'data/transactions.xml';
    
    public function __construct() {
        // Ensure data directory exists
        if (!file_exists('data')) {
            mkdir('data', 0755, true);
        }
        
        // Initialize XML files if they don't exist
        $this->initializeUsersXML();
        $this->initializeTransactionsXML();
    }
    
    private function initializeUsersXML() {
        if (!file_exists($this->usersFile)) {
            $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><users></users>');
            
            // Add default admin user
            $user = $xml->addChild('user');
            $user->addAttribute('id', '1');
            $user->addChild('email', 'admin@example.com');
            $user->addChild('password', password_hash('admin123', PASSWORD_DEFAULT));
            $user->addChild('role', 'admin');
            $user->addChild('is_verified', '1');
            $user->addChild('created_date', date('Y-m-d H:i:s'));
            
            $xml->asXML($this->usersFile);
        }
    }
    
    private function initializeTransactionsXML() {
        if (!file_exists($this->transactionsFile)) {
            $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><transactions></transactions>');
            $xml->asXML($this->transactionsFile);
        }
    }
    
    // User operations
    public function getUserByEmail($email) {
        $xml = simplexml_load_file($this->usersFile);
        foreach ($xml->user as $user) {
            if ((string)$user->email === $email) {
                return [
                    'id' => (string)$user['id'],
                    'email' => (string)$user->email,
                    'password' => (string)$user->password,
                    'role' => (string)$user->role,
                    'is_verified' => (string)$user->is_verified,
                    'created_date' => (string)$user->created_date
                ];
            }
        }
        return false;
    }
    
    public function createUser($email, $password, $role = 'user') {
        $xml = simplexml_load_file($this->usersFile);
        
        // Check if user already exists
        if ($this->getUserByEmail($email)) {
            return false;
        }
        
        // Get next ID
        $nextId = 1;
        foreach ($xml->user as $user) {
            $id = (int)$user['id'];
            if ($id >= $nextId) {
                $nextId = $id + 1;
            }
        }
        
        $user = $xml->addChild('user');
        $user->addAttribute('id', $nextId);
        $user->addChild('email', $email);
        $user->addChild('password', password_hash($password, PASSWORD_DEFAULT));
        $user->addChild('role', $role);
        $user->addChild('is_verified', '1'); // Auto-verify for offline use
        $user->addChild('created_date', date('Y-m-d H:i:s'));
        
        return $xml->asXML($this->usersFile);
    }
    
    public function updateUserPassword($email, $newPassword) {
        $xml = simplexml_load_file($this->usersFile);
        foreach ($xml->user as $user) {
            if ((string)$user->email === $email) {
                $user->password = password_hash($newPassword, PASSWORD_DEFAULT);
                return $xml->asXML($this->usersFile);
            }
        }
        return false;
    }
    
    public function deleteUser($email) {
        $xml = simplexml_load_file($this->usersFile);
        foreach ($xml->user as $user) {
            if ((string)$user->email === $email) {
                // Don't allow deletion of admin users
                if ((string)$user->role === 'admin') {
                    return false;
                }
                unset($user[0]);
                return $xml->asXML($this->usersFile);
            }
        }
        return false;
    }
    
    public function getAllUsers() {
        $xml = simplexml_load_file($this->usersFile);
        $users = [];
        foreach ($xml->user as $user) {
            $users[] = [
                'id' => (string)$user['id'],
                'email' => (string)$user->email,
                'role' => (string)$user->role,
                'is_verified' => (string)$user->is_verified,
                'created_date' => (string)$user->created_date
            ];
        }
        return $users;
    }
    
    // Transaction operations
    public function addTransaction($email, $items, $total, $status = 'pending') {
        $xml = simplexml_load_file($this->transactionsFile);
        
        // Get next ID
        $nextId = 1;
        foreach ($xml->transaction as $transaction) {
            $id = (int)$transaction['id'];
            if ($id >= $nextId) {
                $nextId = $id + 1;
            }
        }
        
        $transaction = $xml->addChild('transaction');
        $transaction->addAttribute('id', $nextId);
        $transaction->addChild('email', $email);
        $transaction->addChild('items', json_encode($items));
        $transaction->addChild('total', $total);
        $transaction->addChild('status', $status);
        $transaction->addChild('created_date', date('Y-m-d H:i:s'));
        
        return $xml->asXML($this->transactionsFile);
    }
    
    public function getTransactionsByEmail($email) {
        $xml = simplexml_load_file($this->transactionsFile);
        $transactions = [];
        foreach ($xml->transaction as $transaction) {
            if ((string)$transaction->email === $email) {
                $transactions[] = [
                    'id' => (string)$transaction['id'],
                    'email' => (string)$transaction->email,
                    'items' => json_decode((string)$transaction->items, true),
                    'total' => (string)$transaction->total,
                    'status' => (string)$transaction->status,
                    'created_date' => (string)$transaction->created_date
                ];
            }
        }
        return $transactions;
    }
    
    public function getAllTransactions() {
        $xml = simplexml_load_file($this->transactionsFile);
        $transactions = [];
        foreach ($xml->transaction as $transaction) {
            $transactions[] = [
                'id' => (string)$transaction['id'],
                'email' => (string)$transaction->email,
                'items' => json_decode((string)$transaction->items, true),
                'total' => (string)$transaction->total,
                'status' => (string)$transaction->status,
                'created_date' => (string)$transaction->created_date
            ];
        }
        return $transactions;
    }
    
    public function updateTransactionStatus($transactionId, $status) {
        $xml = simplexml_load_file($this->transactionsFile);
        foreach ($xml->transaction as $transaction) {
            if ((string)$transaction['id'] === $transactionId) {
                $transaction->status = $status;
                return $xml->asXML($this->transactionsFile);
            }
        }
        return false;
    }
}

// Global instance
$xmlDb = new XMLDatabase();
?>
