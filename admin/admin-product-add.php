<?php
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}
$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة منتج جديد - Banda Kids</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
            color: #2c3e50;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #667eea;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }

        .required {
            color: #e74c3c;
        }

        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .image-upload {
            border: 2px dashed #ddd;
            border-radius: 5px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .image-upload:hover {
            border-color: #667eea;
            background: #f8f9fa;
        }

        .image-upload i {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 15px;
        }

        .image-preview {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .preview-item {
            position: relative;
            border-radius: 5px;
            overflow: hidden;
        }

        .preview-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .remove-image {
            position: absolute;
            top: 5px;
            left: 5px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sizes-input {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .size-tag {
            padding: 8px 15px;
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .size-tag button {
            background: none;
            border: none;
            color: #e74c3c;
            cursor: pointer;
            font-size: 16px;
        }

        .add-size {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .add-size input {
            flex: 1;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #ddd;
        }

        .help-text {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <h1><i class="fas fa-box"></i> إضافة منتج جديد</h1>

            <form id="productForm" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
                <!-- معلومات أساسية -->
                <div class="form-group">
                    <label>اسم المنتج <span class="required">*</span></label>
                    <input type="text" name="name" id="name" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>السعر <span class="required">*</span></label>
                        <input type="number" name="price" id="price" step="0.01" min="0" required>
                        <div class="help-text">بالشيكل الإسرائيلي (₪)</div>
                    </div>

                    <div class="form-group">
                        <label>السعر القديم (قبل الخصم)</label>
                        <input type="number" name="old_price" id="old_price" step="0.01" min="0">
                        <div class="help-text">اتركه فارغاً إذا لم يكن هناك خصم</div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>التصنيف <span class="required">*</span></label>
                        <select name="category" id="category" required>
                            <option value="">اختر التصنيف</option>
                            <option value="girl">ملابس بناتي</option>
                            <option value="boy">ملابس ولادي</option>
                            <option value="accessories">اكسسوارات</option>
                            <option value="mugs">أكواب</option>
                            <option value="toys">دباديب</option>
                            <option value="scarf">شالات</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>الكمية المتوفرة</label>
                        <input type="number" name="quantity" id="quantity" min="0" value="0">
                    </div>
                </div>

                <div class="form-group">
                    <label>الوصف</label>
                    <textarea name="description" id="description"></textarea>
                </div>

                <!-- الأحجام -->
                <div class="form-group">
                    <label>الأحجام المتوفرة</label>
                    <div class="sizes-input" id="sizesContainer"></div>
                    <div class="add-size">
                        <input type="text" id="newSize" placeholder="مثال: S, M, L, XL">
                        <button type="button" class="btn btn-secondary" onclick="addSize()">
                            <i class="fas fa-plus"></i> إضافة
                        </button>
                    </div>
                    <div class="help-text">اضغط Enter أو زر إضافة لإضافة الحجم</div>
                </div>

                <!-- رفع الصور -->
                <div class="form-group">
                    <label>صور المنتج <span class="required">*</span></label>
                    <div class="image-upload" onclick="document.getElementById('images').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>اضغط لرفع الصور أو اسحب الصور هنا</p>
                        <p style="font-size: 12px; color: #7f8c8d;">يمكنك رفع عدة صور</p>
                    </div>
                    <input type="file" 
                           id="images" 
                           name="images[]" 
                           multiple 
                           accept="image/*" 
                           style="display: none;"
                           onchange="previewImages(this)">
                    <div class="image-preview" id="imagePreview"></div>
                </div>

                <!-- الأزرار -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> حفظ المنتج
                    </button>
                    <a href="admin-products.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        let sizes = [];

        // إضافة حجم
        function addSize() {
            const input = document.getElementById('newSize');
            const size = input.value.trim();
            
            if (size && !sizes.includes(size)) {
                sizes.push(size);
                renderSizes();
                input.value = '';
            }
        }

        // حذف حجم
        function removeSize(size) {
            sizes = sizes.filter(s => s !== size);
            renderSizes();
        }

        // عرض الأحجام
        function renderSizes() {
            const container = document.getElementById('sizesContainer');
            container.innerHTML = sizes.map(size => `
                <div class="size-tag">
                    ${size}
                    <button type="button" onclick="removeSize('${size}')">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `).join('');
        }

        // Enter للإضافة
        document.getElementById('newSize').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addSize();
            }
        });

        // معاينة الصور
        function previewImages(input) {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';
            
            if (input.files) {
                Array.from(input.files).forEach((file, index) => {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        div.className = 'preview-item';
                        div.innerHTML = `
                            <img src="${e.target.result}" alt="Preview">
                            <button type="button" class="remove-image" onclick="removeImage(${index})">
                                <i class="fas fa-times"></i>
                            </button>
                        `;
                        preview.appendChild(div);
                    }
                    
                    reader.readAsDataURL(file);
                });
            }
        }

        // حذف صورة
        function removeImage(index) {
            const input = document.getElementById('images');
            const dt = new DataTransfer();
            
            Array.from(input.files).forEach((file, i) => {
                if (i !== index) dt.items.add(file);
            });
            
            input.files = dt.files;
            previewImages(input);
        }

        // إرسال النموذج
        document.getElementById('productForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('sizes', sizes.join(','));
            
            try {
                const response = await fetch('admin-product-save.php', {
                    method: 'POST',
                    body: formData,
                     credentials: 'same-origin'
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('تم حفظ المنتج بنجاح!');
                    window.location.href = 'admin-products.php';
                } else {
                    alert('خطأ: ' + result.message);
                }
            } catch (error) {
                alert('حدث خطأ أثناء الحفظ');
                console.error(error);
            }
        });
    </script>
</body>
</html>
