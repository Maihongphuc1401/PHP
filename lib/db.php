<?php




class Db
{
    public $mysqli;
    function __construct()
    {
        $this->mysqli = new \mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $this->mysqli->set_charset("utf8mb4");
    }
    public function queryFirst($mysqli)
    {
        return $this->mysqli->query($mysqli)->fetch_assoc();
    }
    public function queryAll($mysqli)
    {
        return $this->mysqli->query($mysqli)->fetch_all(MYSQLI_ASSOC);

    }
    public function query($mysqli)
    {
        return $this->mysqli->query($mysqli);
    }
    function insertRecord($table, $data)
    {
        $columns = [];
        $values = [];
    
        // Duyệt qua mảng $data và tạo cột + giá trị
        foreach ($data as $col => $value) {
            $columns[] = "`$col`";  // Dấu `` để tránh xung đột với từ khóa SQL
            // Nếu giá trị là chuỗi, dùng addslashes để thoát các ký tự đặc biệt
            if (is_string($value)) {
                $values[] = "'" . addslashes($value) . "'"; // Thêm dấu nháy đơn cho chuỗi
            } else {
                $values[] = $value; // Nếu là số thì không cần dấu nháy đơn
            }
        }
    
        // Chuyển mảng cột và giá trị thành chuỗi
        $columnsStr = implode(",", $columns);
        $valuesStr = implode(",", $values);
    
        // Tạo câu truy vấn SQL
        $sql = "INSERT INTO `$table` ($columnsStr) VALUES ($valuesStr)";
    
        // Thực thi câu truy vấn
        if ($this->query($sql)) {
            // Trả về ID của bản ghi vừa chèn
            return $this->mysqli->insert_id;
        } else {
            // Nếu có lỗi thì trả về false
            return false;
        }
    }
    
    function updateRecord($table, $data, $id, $idfield)
    {
        $setParts = [];
        foreach ($data as $col => $value) {
            $setParts[] = "`$col`=" . (is_string($value) ? "'" . addslashes($value) . "'" : $value);
        }
        $setStr = implode(",", $setParts);
        $whereStr = "`$idfield`=" . (is_string($id) ? "'" . addslashes($id) . "'" : $id);
        $sql = "UPDATE `$table` SET $setStr WHERE $whereStr";
        return $this->query($sql);
    }
    
    
}
$db = new Db;
?>