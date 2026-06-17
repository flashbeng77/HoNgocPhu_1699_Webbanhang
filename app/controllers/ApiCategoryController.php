<?php
require_once 'app/config/database.php';
require_once 'app/models/CategoryModel.php';
require_once 'app/helpers/JwtHelper.php';

class ApiCategoryController {
    private $categoryModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
    }

    public function index() {
        $categories = $this->categoryModel->getCategories();
        echo json_encode($categories);
    }

    public function show($id = null) {
        if (!$id) {
            $id = $_GET['id'] ?? $_POST['id'] ?? null;
        }

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Thiếu ID danh mục cần xem.']);
            return;
        }

        $category = $this->categoryModel->getCategoryById($id);
        if ($category) {
            echo json_encode($category);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Danh mục không tồn tại.']);
        }
    }

    public function create() {
        JwtHelper::requireAdmin();

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($name)) {
            http_response_code(400);
            echo json_encode(['error' => 'Tên danh mục không được trống.']);
            return;
        }

        $result = $this->categoryModel->addCategory($name, $description);
        if ($result) {
            http_response_code(201);
            echo json_encode(['message' => 'Thêm danh mục mới thành công.']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Lỗi khi thêm danh mục.']);
        }
    }

    public function update($id = null) {
        JwtHelper::requireAdmin();

        if (!$id) {
            $id = $_POST['id'] ?? $_GET['id'] ?? null;
        }

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Thiếu ID danh mục cần cập nhật.']);
            return;
        }

        $category = $this->categoryModel->getCategoryById($id);
        if (!$category) {
            http_response_code(404);
            echo json_encode(['error' => 'Danh mục không tồn tại.']);
            return;
        }

        $name = trim($_POST['name'] ?? $category->name);
        $description = trim($_POST['description'] ?? $category->description);

        if (empty($name)) {
            http_response_code(400);
            echo json_encode(['error' => 'Tên danh mục không được trống.']);
            return;
        }

        $result = $this->categoryModel->updateCategory($id, $name, $description);
        if ($result) {
            echo json_encode(['message' => 'Cập nhật danh mục thành công.']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Lỗi khi cập nhật danh mục.']);
        }
    }

    public function delete($id = null) {
        JwtHelper::requireAdmin();

        if (!$id) {
            $id = $_POST['id'] ?? null;
        }

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Thiếu ID danh mục cần xóa.']);
            return;
        }

        $category = $this->categoryModel->getCategoryById($id);
        if (!$category) {
            http_response_code(404);
            echo json_encode(['error' => 'Danh mục không tồn tại.']);
            return;
        }

        $result = $this->categoryModel->deleteCategory($id);
        if ($result) {
            echo json_encode(['message' => 'Xóa danh mục thành công.']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Không thể xóa danh mục vì vẫn còn sản phẩm thuộc danh mục này.']);
        }
    }
}
?>
