<?php
class Person {
    public static function systemInfo() {
        return "ITI Management System v3.0";
    }
}

class User extends Person {
    private $storage = "users.txt";

    public function register($username, $password, $imageFile) {
        $ext = strtolower(pathinfo($imageFile['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg'])) return "Error: Only JPG/JPEG allowed.";
        if ($imageFile['size'] > 2*1024*1024) return "Error: File too large.";
        if (!is_dir('uploads')) mkdir('uploads');
        $imagePath = "uploads/" . time() . "_" . $username . "." . $ext;
        move_uploaded_file($imageFile['tmp_name'], $imagePath);
        $data = "$username|$password|$imagePath" . PHP_EOL;
        file_put_contents($this->storage, $data, FILE_APPEND);
        return "Success";
    }

    // Read (هنا الدالة الموحدة)
    public function read() { 
        return file_exists($this->storage) ? file($this->storage, FILE_IGNORE_NEW_LINES) : [];
    }

    // Update
    public function update($oldName, $newName, $newPass) {
        $users = $this->read();
        foreach ($users as &$line) {
            if (strpos($line, $oldName . "|") === 0) {
                $parts = explode("|", $line);
                $line = "$newName|$newPass|" . ($parts[2] ?? '');
            }
        }
        file_put_contents($this->storage, implode(PHP_EOL, $users) . PHP_EOL);
    }

    // Delete
    public function delete($username) {
        $users = $this->read();
        $newData = array_filter($users, function($line) use ($username) {
            return strpos($line, $username . "|") !== 0;
        });
        file_put_contents($this->storage, implode(PHP_EOL, $newData) . PHP_EOL);
    }
}
?>