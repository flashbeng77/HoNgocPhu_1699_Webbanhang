<?php
require_once 'app/config/database.php';
require_once 'app/models/ProductModel.php';
require_once 'app/models/CategoryModel.php';
require_once 'app/helpers/JwtHelper.php';

class ApiProductController {
    private $productModel;
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    public function index() {
        $search = $_GET['q'] ?? null;
        $category_id = $_GET['category_id'] ?? null;
        $sort = $_GET['sort'] ?? null;
        $min_price = $_GET['min_price'] ?? null;
        $max_price = $_GET['max_price'] ?? null;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 6;
        if ($page < 1) $page = 1;
        if ($limit < 1) $limit = 6;
        $offset = ($page - 1) * $limit;

        $products = $this->productModel->getProducts($search, $category_id, $sort, $min_price, $max_price, $limit, $offset);
        $total = $this->productModel->getProductsCount($search, $category_id, $min_price, $max_price);

        echo json_encode([
            'products' => $products,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'total_pages' => ceil($total / $limit)
        ]);
    }

    public function show($id = null) {
        if (!$id) {
            $id = $_GET['id'] ?? $_POST['id'] ?? null;
        }

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Thiếu ID sản phẩm cần xem.']);
            return;
        }

        $product = $this->productModel->getProductById($id);
        if ($product) {
            echo json_encode($product);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Sản phẩm không tồn tại.']);
        }
    }

    public function create() {
        JwtHelper::requireAdmin();

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = $_POST['price'] ?? '';
        $category_id = $_POST['category_id'] ?? null;
        $image = trim($_POST['image'] ?? '');

        if (empty($name)) {
            http_response_code(400);
            echo json_encode(['error' => 'Tên sản phẩm không được rỗng.']);
            return;
        }

        if (!is_numeric($price) || $price <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Giá phải là số và lớn hơn 0.']);
            return;
        }

        if ($category_id) {
            $catModel = new CategoryModel($this->db);
            if (!$catModel->getCategoryById($category_id)) {
                http_response_code(400);
                echo json_encode(['error' => 'Danh mục sản phẩm không hợp lệ.']);
                return;
            }
        }

        $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image);
        if ($result === true) {
            http_response_code(201);
            echo json_encode(['message' => 'Thêm sản phẩm mới thành công.']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => is_array($result) ? implode(', ', $result) : 'Lỗi khi thêm sản phẩm.']);
        }
    }

    public function update($id = null) {
        JwtHelper::requireAdmin();

        if (!$id) {
            $id = $_POST['id'] ?? $_GET['id'] ?? null;
        }

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Thiếu ID sản phẩm cần cập nhật.']);
            return;
        }

        $product = $this->productModel->getProductById($id);
        if (!$product) {
            http_response_code(404);
            echo json_encode(['error' => 'Sản phẩm không tồn tại.']);
            return;
        }

        $name = trim($_POST['name'] ?? $product->name);
        $description = trim($_POST['description'] ?? $product->description);
        $price = $_POST['price'] ?? $product->price;
        $category_id = $_POST['category_id'] ?? $product->category_id;
        $image = trim($_POST['image'] ?? $product->image);

        if (empty($name)) {
            http_response_code(400);
            echo json_encode(['error' => 'Tên sản phẩm không được rỗng.']);
            return;
        }

        if (!is_numeric($price) || $price <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Giá phải là số và lớn hơn 0.']);
            return;
        }

        if ($category_id) {
            $catModel = new CategoryModel($this->db);
            if (!$catModel->getCategoryById($category_id)) {
                http_response_code(400);
                echo json_encode(['error' => 'Danh mục sản phẩm không hợp lệ.']);
                return;
            }
        }

        $result = $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image);
        if ($result) {
            echo json_encode(['message' => 'Cập nhật sản phẩm thành công.']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Lỗi khi cập nhật sản phẩm.']);
        }
    }

    public function delete($id = null) {
        JwtHelper::requireAdmin();

        if (!$id) {
            $id = $_POST['id'] ?? null;
        }

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Thiếu ID sản phẩm cần xóa.']);
            return;
        }

        $product = $this->productModel->getProductById($id);
        if (!$product) {
            http_response_code(404);
            echo json_encode(['error' => 'Sản phẩm không tồn tại.']);
            return;
        }

        if ($this->productModel->deleteProduct($id)) {
            echo json_encode(['message' => 'Xóa sản phẩm thành công.']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Lỗi khi xóa sản phẩm.']);
        }
    }

    public function upload() {
        JwtHelper::requireAdmin();

        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            try {
                $filepath = $this->uploadImage($_FILES['image']);
                echo json_encode([
                    'success' => true,
                    'filepath' => $filepath
                ]);
            } catch (Exception $e) {
                http_response_code(400);
                echo json_encode(['error' => $e->getMessage()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Vui lòng cung cấp tệp hình ảnh hợp lệ.']);
        }
    }

    private function uploadImage($file) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $ext         = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $target_file = $target_dir . time() . '_' . uniqid() . '.' . $ext;

        $check = getimagesize($file['tmp_name']);
        if ($check === false) {
            throw new Exception("File không phải là hình ảnh.");
        }
        if ($file['size'] > 10 * 1024 * 1024) {
            throw new Exception("Hình ảnh có kích thước quá lớn (Tối đa 10MB).");
        }
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            throw new Exception("Chỉ cho phép JPG, JPEG, PNG, GIF, WEBP.");
        }
        if (!move_uploaded_file($file['tmp_name'], $target_file)) {
            throw new Exception("Có lỗi xảy ra khi tải lên hình ảnh.");
        }
        return $target_file;
    }
}
?>
