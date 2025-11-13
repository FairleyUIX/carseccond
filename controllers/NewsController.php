<?php
/**
 * News Controller
 * KOKOGARAGE - Used Car Buying & Selling Platform
 */

require_once 'models/News.php';

class NewsController {
    private $newsModel;

    public function __construct() {
        $this->newsModel = new News();
    }

    /**
     * Admin news management
     */
    public function adminNews() {
        $this->requireAdmin();
        
        $news = $this->newsModel->getAll();
        $stats = $this->newsModel->getStats();
        
        include 'views/admin/news.php';
    }

    /**
     * Show add news form
     */
    public function addForm() {
        $this->requireAdmin();
        
        include 'views/admin/add_news.php';
    }

    /**
     * Handle add news
     */
    public function add() {
        $this->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $isPublished = isset($_POST['is_published']) ? (bool)$_POST['is_published'] : false;
            
            // Validation
            $errors = [];
            
            if (empty($title)) {
                $errors[] = 'Judul berita harus diisi';
            }
            
            if (empty($content)) {
                $errors[] = 'Konten berita harus diisi';
            }
            
            if (!empty($errors)) {
                $_SESSION['error_message'] = implode(', ', $errors);
                header('Location: index.php?page=admin/add-news');
                exit;
            }
            
            // Create news
            $this->newsModel->title = $title;
            $this->newsModel->content = $content;
            $this->newsModel->author_id = $_SESSION['user_id'];
            $this->newsModel->is_published = $isPublished;
            
            if ($this->newsModel->create()) {
                $_SESSION['success_message'] = 'Berita berhasil ditambahkan';
                header('Location: index.php?page=admin/news');
                exit;
            } else {
                $_SESSION['error_message'] = 'Terjadi kesalahan saat menambah berita';
                header('Location: index.php?page=admin/add-news');
                exit;
            }
        }
        
        header('Location: index.php?page=admin/add-news');
        exit;
    }

    /**
     * Show edit news form
     */
    public function editForm() {
        $this->requireAdmin();
        
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: index.php?page=admin/news');
            exit;
        }
        
        $news = $this->newsModel->getById($id);
        
        if (!$news) {
            header('Location: index.php?page=admin/news');
            exit;
        }
        
        include 'views/admin/edit_news.php';
    }

    /**
     * Handle edit news
     */
    public function edit() {
        $this->requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $isPublished = isset($_POST['is_published']) ? (bool)$_POST['is_published'] : false;
            
            if (!$id) {
                header('Location: index.php?page=admin/news');
                exit;
            }
            
            $news = $this->newsModel->getById($id);
            
            if (!$news) {
                header('Location: index.php?page=admin/news');
                exit;
            }
            
            // Validation
            $errors = [];
            
            if (empty($title)) {
                $errors[] = 'Judul berita harus diisi';
            }
            
            if (empty($content)) {
                $errors[] = 'Konten berita harus diisi';
            }
            
            if (!empty($errors)) {
                $_SESSION['error_message'] = implode(', ', $errors);
                header('Location: index.php?page=admin/edit-news&id=' . $id);
                exit;
            }
            
            $data = [
                'title' => $title,
                'content' => $content,
                'is_published' => $isPublished
            ];
            
            if ($this->newsModel->update($id, $data)) {
                $_SESSION['success_message'] = 'Berita berhasil diperbarui';
                header('Location: index.php?page=admin/news');
                exit;
            } else {
                $_SESSION['error_message'] = 'Terjadi kesalahan saat memperbarui berita';
                header('Location: index.php?page=admin/edit-news&id=' . $id);
                exit;
            }
        }
        
        header('Location: index.php?page=admin/news');
        exit;
    }

    /**
     * Delete news
     */
    public function delete() {
        $this->requireAdmin();
        
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            header('Location: index.php?page=admin/news');
            exit;
        }
        
        if ($this->newsModel->delete($id)) {
            $_SESSION['success_message'] = 'Berita berhasil dihapus';
        } else {
            $_SESSION['error_message'] = 'Terjadi kesalahan saat menghapus berita';
        }
        
        header('Location: index.php?page=admin/news');
        exit;
    }


    /**
     * Require admin role
     */
    private function requireAdmin() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php?page=login');
            exit;
        }
    }
}
?>
