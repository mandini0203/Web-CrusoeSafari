<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Image - Crusoe Safari Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Quattrocento:wght@400;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-green': '#123332',
                        'dark-green': '#12271c',
                        'accent-orange': '#84a972',
                        'light-cream': '#f0f5f0',
                        'text-light': '#E8E6E3',
                    },
                }
            }
        }
    </script>

    <style>
        :root {
            --primary-green: #123332;
            --dark-green: #12271c;
            --accent-orange: #84a972;
            --light-cream: #f0f5f0;
            --text-light: #E8E6E3;
        }
        
        body {
            font-family: "Quattrocento", serif;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            min-height: 100vh;
            color: var(--text-light);
        }

        .navbar {
            background: rgba(18, 51, 50, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(132, 169, 114, 0.2);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent-orange);
        }

        .navbar-nav {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-link {
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            color: var(--accent-orange);
        }

        .nav-link.active {
            color: var(--accent-orange);
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--accent-orange);
            border-radius: 1px;
        }

        .user-info {
            background: rgba(132, 169, 114, 0.2);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        .main-container {
            padding: 2rem;
            min-height: calc(100vh - 80px);
        }

        .page-header {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(132, 169, 114, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: var(--accent-orange);
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .content-card {
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            padding: 2rem;
            border: 1px solid rgba(132, 169, 114, 0.2);
            margin-bottom: 2rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-orange) 0%, #6d8a5e 100%);
            color: var(--light-cream);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(132, 169, 114, 0.4);
        }

        .btn-secondary {
            background: rgba(132, 169, 114, 0.2);
            color: var(--text-light);
            border: 1px solid rgba(132, 169, 114, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(132, 169, 114, 0.3);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 1.5rem;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            color: var(--text-light);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-input, .form-select, .form-textarea {
            background: rgba(18, 51, 50, 0.8);
            border: 1px solid rgba(132, 169, 114, 0.3);
            border-radius: 8px;
            padding: 0.75rem;
            color: var(--text-light);
            transition: all 0.3s ease;
        }

        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: var(--accent-orange);
            box-shadow: 0 0 0 2px rgba(132, 169, 114, 0.2);
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
        }

        .upload-area {
            border: 2px dashed rgba(132, 169, 114, 0.3);
            border-radius: 12px;
            padding: 3rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .upload-area:hover {
            border-color: var(--accent-orange);
            background: rgba(132, 169, 114, 0.05);
        }

        .upload-area.dragover {
            border-color: var(--accent-orange);
            background: rgba(132, 169, 114, 0.1);
            transform: scale(1.02);
        }

        .upload-icon {
            font-size: 3rem;
            color: var(--accent-orange);
            margin-bottom: 1rem;
        }

        .upload-text {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .upload-subtext {
            opacity: 0.7;
            font-size: 0.9rem;
        }

        .file-input {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .preview-container {
            margin-top: 1rem;
            display: none;
        }

        .preview-image {
            max-width: 100%;
            max-height: 300px;
            border-radius: 8px;
            border: 1px solid rgba(132, 169, 114, 0.3);
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .checkbox {
            width: 1.2rem;
            height: 1.2rem;
            accent-color: var(--accent-orange);
        }

        .error-message {
            color: #dc3545;
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            opacity: 0.8;
        }

        .breadcrumb a {
            color: var(--accent-orange);
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
            }

            .navbar-nav {
                flex-wrap: wrap;
                justify-content: center;
            }

            .main-container {
                padding: 1rem;
            }

            .page-header {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }

            .page-title {
                font-size: 2rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .upload-area {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-brand">
            <i class="fas fa-shield-alt"></i> Crusoe Safari Admin
        </div>
        <div class="navbar-nav">
            <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
            <a href="{{ route('admin.users') }}" class="nav-link">Users</a>
            <a href="{{ route('admin.packages') }}" class="nav-link">Packages</a>
            <a href="{{ route('admin.bookings') }}" class="nav-link">Bookings</a>
            <a href="{{ route('admin.gallery') }}" class="nav-link active">Gallery</a>
            <div class="user-info">
                <i class="fas fa-user-shield"></i> {{ Auth::user()->name }}
            </div>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="nav-link" style="background: none; border: none; cursor: pointer;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Page Header -->
        <div class="page-header">
            <div>
                <div class="breadcrumb">
                    <a href="{{ route('admin.gallery') }}">
                        <i class="fas fa-images"></i> Gallery
                    </a>
                    <i class="fas fa-chevron-right"></i>
                    <span>Add New Image</span>
                </div>
                <h1 class="page-title">
                    <i class="fas fa-plus"></i> Add New Image
                </h1>
                <p class="page-subtitle">Upload and configure a new gallery image</p>
            </div>
            <div>
                <a href="{{ route('admin.gallery') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Gallery
                </a>
            </div>
        </div>

        <!-- Form Content -->
        <div class="content-card">
            <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data">
                @csrf
                
                <!-- Image Upload Section -->
                <div class="form-group full-width">
                    <label class="form-label">Image Upload *</label>
                    <div class="upload-area" onclick="document.getElementById('image').click()">
                        <input type="file" id="image" name="image" class="file-input" accept="image/*" required onchange="previewImage(this)">
                        <div class="upload-content">
                            <i class="fas fa-cloud-upload-alt upload-icon"></i>
                            <div class="upload-text">Click to upload or drag and drop</div>
                            <div class="upload-subtext">PNG, JPG, JPEG up to 10MB</div>
                        </div>
                    </div>
                    @error('image')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                    
                    <div class="preview-container" id="preview-container">
                        <img id="preview-image" class="preview-image" src="" alt="Preview">
                    </div>
                </div>

                <!-- Form Fields Grid -->
                <div class="form-grid">
                    <!-- Title -->
                    <div class="form-group">
                        <label for="title" class="form-label">Title *</label>
                        <input type="text" id="title" name="title" class="form-input" value="{{ old('title') }}" required placeholder="Enter image title">
                        @error('title')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="form-group">
                        <label for="category" class="form-label">Category *</label>
                        <select id="category" name="category" class="form-select" required>
                            <option value="">Select Category</option>
                            <option value="wildlife" {{ old('category') == 'wildlife' ? 'selected' : '' }}>Wildlife</option>
                            <option value="landscape" {{ old('category') == 'landscape' ? 'selected' : '' }}>Landscape</option>
                            <option value="safari" {{ old('category') == 'safari' ? 'selected' : '' }}>Safari Experience</option>
                            <option value="accommodation" {{ old('category') == 'accommodation' ? 'selected' : '' }}>Accommodation</option>
                            <option value="activities" {{ old('category') == 'activities' ? 'selected' : '' }}>Activities</option>
                            <option value="park" {{ old('category') == 'park' ? 'selected' : '' }}>National Parks</option>
                        </select>
                        @error('category')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Alt Text -->
                    <div class="form-group">
                        <label for="alt_text" class="form-label">Alt Text</label>
                        <input type="text" id="alt_text" name="alt_text" class="form-input" value="{{ old('alt_text') }}" placeholder="Alternative text for accessibility">
                        @error('alt_text')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="form-group">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group full-width">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-textarea" placeholder="Enter image description (optional)">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Featured Checkbox -->
                <div class="form-group full-width">
                    <div class="checkbox-group">
                        <input type="checkbox" id="is_featured" name="is_featured" class="checkbox" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                        <label for="is_featured" class="form-label" style="margin-bottom: 0;">Mark as Featured</label>
                    </div>
                    <div style="font-size: 0.8rem; opacity: 0.7; margin-top: 0.25rem;">
                        Featured images will be highlighted in the gallery and may appear on the homepage
                    </div>
                    @error('is_featured')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: flex-end;">
                    <a href="{{ route('admin.gallery') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Image
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Image preview functionality
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const previewContainer = document.getElementById('preview-container');
                    const previewImage = document.getElementById('preview-image');
                    
                    previewImage.src = e.target.result;
                    previewContainer.style.display = 'block';
                    
                    // Update upload area text
                    const uploadArea = document.querySelector('.upload-area');
                    const uploadContent = uploadArea.querySelector('.upload-content');
                    uploadContent.innerHTML = `
                        <i class="fas fa-check-circle upload-icon" style="color: #28a745;"></i>
                        <div class="upload-text">Image selected successfully</div>
                        <div class="upload-subtext">Click to change image</div>
                    `;
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Drag and drop functionality
        const uploadArea = document.querySelector('.upload-area');
        const fileInput = document.getElementById('image');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            uploadArea.classList.add('dragover');
        }

        function unhighlight(e) {
            uploadArea.classList.remove('dragover');
        }

        uploadArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;

            if (files.length > 0) {
                fileInput.files = files;
                previewImage(fileInput);
            }
        }

        // Auto-generate alt text from title
        document.getElementById('title').addEventListener('blur', function() {
            const altTextField = document.getElementById('alt_text');
            if (!altTextField.value && this.value) {
                altTextField.value = this.value;
            }
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const fileInput = document.getElementById('image');
            const title = document.getElementById('title');
            const category = document.getElementById('category');

            if (!fileInput.files.length) {
                e.preventDefault();
                alert('Please select an image to upload');
                fileInput.focus();
                return;
            }

            if (!title.value.trim()) {
                e.preventDefault();
                alert('Please enter a title for the image');
                title.focus();
                return;
            }

            if (!category.value) {
                e.preventDefault();
                alert('Please select a category');
                category.focus();
                return;
            }

            // Check file size (10MB limit)
            const maxSize = 10 * 1024 * 1024; // 10MB in bytes
            if (fileInput.files[0].size > maxSize) {
                e.preventDefault();
                alert('File size must be less than 10MB');
                return;
            }

            // Check file type
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            if (!allowedTypes.includes(fileInput.files[0].type)) {
                e.preventDefault();
                alert('Only JPG, JPEG, and PNG files are allowed');
                return;
            }
        });

        // Add entrance animation
        document.addEventListener('DOMContentLoaded', function() {
            const contentCard = document.querySelector('.content-card');
            contentCard.style.opacity = '0';
            contentCard.style.transform = 'translateY(20px)';
            contentCard.style.transition = 'all 0.6s ease-out';
            
            setTimeout(() => {
                contentCard.style.opacity = '1';
                contentCard.style.transform = 'translateY(0)';
            }, 100);
        });
    </script>
</body>
</html>