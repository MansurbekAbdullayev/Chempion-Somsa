<?php
session_start();

// Login tekshirish
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit;
}

// Database ulanish
$host = 'sql200.infinityfree.com';
$dbname = 'if0_40490056_premium';
$username = 'if0_40490056';
$password = 'iwKuaAmnFc9R2m';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Kategoriyalarni olish
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

// Upload papkasini yaratish
$upload_dir = './uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $category_id = intval($_POST['category_id'] ?? 0);
    
    // Rasm yuklash - BARCHA FORMATLAR
    $image_name = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // Qo'llab-quvvatlanadigan barcha formatlar
        $allowed = [
            'jpg', 'jpeg', 'png', 'gif', 'webp', 
            'bmp', 'svg', 'avif', 'ico', 'tiff', 
            'heic', 'heif', 'jfif'
        ];
        
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $file_size = $_FILES['image']['size'];
        $max_size = 10 * 1024 * 1024; // 10 MB
        
        // Rasm hajmini tekshirish
        if ($file_size > $max_size) {
            $error = 'Размер изображения не должен превышать 10 MB';
        } elseif (in_array($file_ext, $allowed)) {
            // Unikal nom yaratish
            $image_name = time() . '_' . uniqid() . '.' . $file_ext;
            $upload_path = $upload_dir . $image_name;
            
            // SVG fayllar uchun maxsus ishlov
            if ($file_ext === 'svg') {
                // SVG faylni to'g'ridan-to'g'ri ko'chirish
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $error = 'Ошибка при загрузке SVG изображения';
                }
            } else {
                // Oddiy rasm fayllarini tekshirish va yuklash
                $check = getimagesize($_FILES['image']['tmp_name']);
                if ($check !== false) {
                    if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                        $error = 'Ошибка при загрузке изображения';
                    }
                } else {
                    $error = 'Файл не является корректным изображением';
                }
            }
        } else {
            $error = 'Неверный формат изображения. Разрешены: jpg, jpeg, png, gif, webp, bmp, svg, avif, ico, tiff';
        }
    }
    
    if (empty($name)) {
        $error = 'Введите название товара';
    } elseif ($price <= 0) {
        $error = 'Введите корректную цену';
    } elseif (!$error) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO products (name, description, image, price, category_id) 
                VALUES (:name, :description, :image, :price, :category_id)
            ");
            $stmt->execute([
                ':name' => $name,
                ':description' => $description,
                ':image' => $image_name,
                ':price' => $price,
                ':category_id' => $category_id ?: null
            ]);
            header('Location: products_index.php?success=1');
            exit;
        } catch(PDOException $e) {
            $error = 'Ошибка при добавлении товара: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Djigar Admin | Добавить товар</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #000000;
            --border: #e8e8e8;
            --white: #ffffff;
            --shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f8f8f8;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .form-container {
            max-width: 700px;
            margin: 0 auto;
            background: var(--white);
            border-radius: 28px;
            padding: 32px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #555;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 24px;
        }

        .back-link:hover {
            color: #000;
        }

        h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #666;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            font-size: 14px;
            transition: 0.2s;
            font-family: inherit;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #000;
        }

        .image-preview {
            margin-top: 10px;
            display: none;
        }

        .image-preview img {
            max-width: 150px;
            max-height: 150px;
            border-radius: 12px;
            border: 1px solid var(--border);
            object-fit: cover;
        }

        .format-hint {
            display: block;
            font-size: 11px;
            color: #888;
            margin-top: 5px;
        }

        .error-message {
            background: #fee;
            border-left: 3px solid #e74c3c;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #c0392b;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #000;
            color: white;
            border: none;
            border-radius: 60px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-submit:hover {
            background: #333;
        }

        @media (max-width: 550px) {
            .form-container {
                padding: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <a href="products_index.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Назад к товарам
        </a>
        
        <h1><i class="fas fa-plus-circle"></i> Добавить товар</h1>
        <p class="subtitle">Заполните информацию о товаре</p>

        <?php if ($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label><i class="fas fa-tag"></i> Название товара *</label>
                <input type="text" name="name" placeholder="Например: Шашлык из баранины" required autofocus>
            </div>

            <div class="form-group">
                <label><i class="fas fa-align-left"></i> Описание</label>
                <textarea name="description" placeholder="Подробное описание товара..."></textarea>
            </div>

            <div class="form-group">
                <label><i class="fas fa-tags"></i> Категория</label>
                <select name="category_id">
                    <option value="">-- Без категории --</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label><i class="fas fa-dollar-sign"></i> Цена (сум) *</label>
                <input type="number" name="price" placeholder="85000" step="1000" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-image"></i> Изображение</label>
                <input type="file" name="image" accept="image/*" onchange="previewImage(this)">
                <span class="format-hint">
                    <i class="fas fa-info-circle"></i> Поддерживаемые форматы: JPG, JPEG, PNG, GIF, WEBP, BMP, SVG, AVIF, ICO, TIFF (макс. 10 MB)
                </span>
                <div id="imagePreview" class="image-preview">
                    <img id="previewImg" src="#" alt="Preview">
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> Сохранить товар
            </button>
        </form>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');
            
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const fileSize = file.size / 1024 / 1024; // MB da
                
                if (fileSize > 10) {
                    alert('Размер файла не должен превышать 10 MB!');
                    input.value = '';
                    preview.style.display = 'none';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>