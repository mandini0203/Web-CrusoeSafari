<!-- Package Edit Form -->
<!-- File: resources/views/packages/edit.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Package - {{ $staff->park_name }}</title>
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
        }

        .nav-link:hover, .nav-link.active {
            color: var(--accent-orange);
        }

        .user-info {
            background: rgba(132, 169, 114, 0.2);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        .form-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: rgba(18, 51, 50, 0.9);
            border-radius: 15px;
            border: 1px solid rgba(132, 169, 114, 0.2);
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--light-cream);
            margin-bottom: 0.5rem;
        }

        .form-subtitle {
            color: var(--accent-orange);
            opacity: 0.9;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            color: var(--light-cream);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid rgba(132, 169, 114, 0.3);
            border-radius: 8px;
            background: rgba(18, 51, 50, 0.7);
            color: var(--text-light);
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--accent-orange);
            box-shadow: 0 0 0 3px rgba(132, 169, 114, 0.2);
        }

        .form-textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid rgba(132, 169, 114, 0.3);
            border-radius: 8px;
            background: rgba(18, 51, 50, 0.7);
            color: var(--text-light);
            resize: vertical;
            min-height: 100px;
            transition: all 0.3s ease;
        }

        .form-textarea:focus {
            outline: none;
            border-color: var(--accent-orange);
            box-shadow: 0 0 0 3px rgba(132, 169, 114, 0.2);
        }

        .form-select {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid rgba(132, 169, 114, 0.3);
            border-radius: 8px;
            background: rgba(18, 51, 50, 0.7);
            color: var(--text-light);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-select:focus {
            outline: none;
            border-color: var(--accent-orange);
            box-shadow: 0 0 0 3px rgba(132, 169, 114, 0.2);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-row-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 1rem;
        }

        .dynamic-input-group {
            margin-bottom: 1rem;
        }

        .dynamic-input-container {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .add-button {
            background: rgba(132, 169, 114, 0.2);
            color: var(--accent-orange);
            border: 2px solid var(--accent-orange);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .add-button:hover {
            background: var(--accent-orange);
            color: white;
        }

        .remove-button {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 0.5rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .remove-button:hover {
            background: #c0392b;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-orange) 0%, #6d8a5e 100%);
            color: var(--light-cream);
            padding: 0.8rem 2rem;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(132, 169, 114, 0.4);
        }

        .btn-secondary {
            background: rgba(132, 169, 114, 0.2);
            color: var(--accent-orange);
            border: 2px solid var(--accent-orange);
            padding: 0.8rem 2rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-secondary:hover {
            background: var(--accent-orange);
            color: white;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-error {
            background: rgba(231, 76, 60, 0.2);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.3);
        }

        .error-text {
            color: #e74c3c;
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .checkbox-input {
            width: 20px;
            height: 20px;
            accent-color: var(--accent-orange);
        }

        @media (max-width: 768px) {
            .form-row, .form-row-3 {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .dynamic-input-container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="navbar-brand">
            <i class="fas fa-tree"></i> Crusoe Safari Staff
        </div>
        <div class="navbar-nav">
            <a href="{{ route('staff.dashboard') }}" class="nav-link">Dashboard</a>
            <a href="#" class="nav-link">Tours</a>
            <a href="{{ route('packages.index') }}" class="nav-link active">Packages</a>
            <a href="#" class="nav-link">Bookings</a>
            <a href="#" class="nav-link">Reports</a>
            <div class="user-info">
                <i class="fas fa-user-tie"></i> {{ $staff->park_name }}
            </div>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="nav-link" style="background: none; border: none; cursor: pointer;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Form Container -->
    <div class="form-container">
        <div class="form-header">
            <h1 class="form-title">
                <i class="fas fa-edit"></i> Edit Package
            </h1>
            <p class="form-subtitle">Update package details for {{ $staff->park_name }}</p>
        </div>

        <!-- Error Messages -->
        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <ul style="margin: 0; padding-left: 1rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('packages.update', $package) }}" id="packageForm">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="form-group">
                <label for="name" class="form-label">Package Name *</label>
                <input type="text" id="name" name="name" class="form-input" 
                       value="{{ old('name', $package->name) }}" 
                       placeholder="e.g., Morning Wildlife Adventure" required>
                @error('name')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description *</label>
                <textarea id="description" name="description" class="form-textarea" 
                          placeholder="Describe your safari package, what visitors can expect, wildlife they might see, etc." 
                          required>{{ old('description', $package->description) }}</textarea>
                @error('description')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <!-- Package Details -->
            <div class="form-row">
                <div class="form-group">
                    <label for="price" class="form-label">Price (LKR) *</label>
                    <input type="number" id="price" name="price" class="form-input" 
                           value="{{ old('price', $package->price) }}" 
                           placeholder="5000" min="0" step="0.01" required>
                    @error('price')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="max_participants" class="form-label">Max Participants *</label>
                    <input type="number" id="max_participants" name="max_participants" class="form-input" 
                           value="{{ old('max_participants', $package->max_participants) }}" 
                           placeholder="10" min="1" required>
                    @error('max_participants')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Duration and Difficulty -->
            <div class="form-row-3">
                <div class="form-group">
                    <label for="duration_value" class="form-label">Duration *</label>
                    <input type="number" id="duration_value" name="duration_value" class="form-input" 
                           value="{{ old('duration_value', $package->duration_value) }}" 
                           placeholder="3" min="1" required>
                    @error('duration_value')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="duration_type" class="form-label">Duration Type *</label>
                    <select id="duration_type" name="duration_type" class="form-select" required>
                        <option value="">Select Type</option>
                        <option value="hours" {{ old('duration_type', $package->duration_type) == 'hours' ? 'selected' : '' }}>Hours</option>
                        <option value="days" {{ old('duration_type', $package->duration_type) == 'days' ? 'selected' : '' }}>Days</option>
                    </select>
                    @error('duration_type')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="difficulty_level" class="form-label">Difficulty Level *</label>
                    <select id="difficulty_level" name="difficulty_level" class="form-select" required>
                        <option value="">Select Level</option>
                        <option value="Easy" {{ old('difficulty_level', $package->difficulty_level) == 'Easy' ? 'selected' : '' }}>Easy</option>
                        <option value="Medium" {{ old('difficulty_level', $package->difficulty_level) == 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="Hard" {{ old('difficulty_level', $package->difficulty_level) == 'Hard' ? 'selected' : '' }}>Hard</option>
                    </select>
                    @error('difficulty_level')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Time Schedule (Optional) -->
            <div class="form-row">
                <div class="form-group">
                    <label for="start_time" class="form-label">Start Time (Optional)</label>
                    <input type="time" id="start_time" name="start_time" class="form-input" 
                           value="{{ old('start_time', $package->start_time ? \Carbon\Carbon::parse($package->start_time)->format('H:i') : '') }}">
                    @error('start_time')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="end_time" class="form-label">End Time (Optional)</label>
                    <input type="time" id="end_time" name="end_time" class="form-input" 
                           value="{{ old('end_time', $package->end_time ? \Carbon\Carbon::parse($package->end_time)->format('H:i') : '') }}">
                    @error('end_time')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Features -->
            <div class="form-group">
                <label class="form-label">Package Features</label>
                <div id="featuresContainer" class="dynamic-input-group">
                    @php
                        $features = old('features', $package->features ?? []);
                    @endphp
                    
                    @if($features && count($features) > 0)
                        @foreach($features as $index => $feature)
                            <div class="dynamic-input-container">
                                <input type="text" name="features[]" class="form-input" 
                                       value="{{ $feature }}" placeholder="e.g., Professional guide">
                                <button type="button" class="remove-button" onclick="removeInput(this)">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        @endforeach
                    @else
                        <div class="dynamic-input-container">
                            <input type="text" name="features[]" class="form-input" placeholder="e.g., Professional guide">
                            <button type="button" class="remove-button" onclick="removeInput(this)">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endif
                </div>
                <button type="button" class="add-button" onclick="addFeature()">
                    <i class="fas fa-plus"></i> Add Feature
                </button>
            </div>

            <!-- What's Included -->
            <div class="form-group">
                <label class="form-label">What's Included</label>
                <div id="includesContainer" class="dynamic-input-group">
                    @php
                        $includes = old('includes', $package->includes ?? []);
                    @endphp
                    
                    @if($includes && count($includes) > 0)
                        @foreach($includes as $index => $include)
                            <div class="dynamic-input-container">
                                <input type="text" name="includes[]" class="form-input" 
                                       value="{{ $include }}" placeholder="e.g., Transportation">
                                <button type="button" class="remove-button" onclick="removeInput(this)">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        @endforeach
                    @else
                        <div class="dynamic-input-container">
                            <input type="text" name="includes[]" class="form-input" placeholder="e.g., Transportation">
                            <button type="button" class="remove-button" onclick="removeInput(this)">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endif
                </div>
                <button type="button" class="add-button" onclick="addInclude()">
                    <i class="fas fa-plus"></i> Add Item
                </button>
            </div>

            <!-- Package Status -->
            <div class="form-group">
                <div class="checkbox-group">
                    <input type="checkbox" id="is_active" name="is_active" class="checkbox-input" 
                           {{ old('is_active', $package->is_active) ? 'checked' : '' }}>
                    <label for="is_active" class="form-label" style="margin-bottom: 0;">Package is Active</label>
                </div>
                <small style="color: var(--text-light); opacity: 0.7; margin-left: 2rem;">
                    Inactive packages won't be visible to customers
                </small>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <a href="{{ route('packages.index') }}" class="btn-secondary">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i>
                    Update Package
                </button>
            </div>
        </form>
    </div>

    <script>
        function addFeature() {
            const container = document.getElementById('featuresContainer');
            const div = document.createElement('div');
            div.className = 'dynamic-input-container';
            div.innerHTML = `
                <input type="text" name="features[]" class="form-input" placeholder="e.g., Professional guide">
                <button type="button" class="remove-button" onclick="removeInput(this)">
                    <i class="fas fa-times"></i>
                </button>
            `;
            container.appendChild(div);
        }

        function addInclude() {
            const container = document.getElementById('includesContainer');
            const div = document.createElement('div');
            div.className = 'dynamic-input-container';
            div.innerHTML = `
                <input type="text" name="includes[]" class="form-input" placeholder="e.g., Transportation">
                <button type="button" class="remove-button" onclick="removeInput(this)">
                    <i class="fas fa-times"></i>
                </button>
            `;
            container.appendChild(div);
        }

        function removeInput(button) {
            const container = button.parentElement;
            const parentContainer = container.parentElement;
            
            // Keep at least one input field
            if (parentContainer.children.length > 1) {
                container.remove();
            }
        }

        // Form validation
        document.getElementById('packageForm').addEventListener('submit', function(e) {
            const requiredFields = ['name', 'description', 'price', 'duration_value', 'duration_type', 'difficulty_level', 'max_participants'];
            let isValid = true;

            requiredFields.forEach(field => {
                const input = document.getElementById(field);
                if (!input.value.trim()) {
                    input.style.borderColor = '#e74c3c';
                    isValid = false;
                } else {
                    input.style.borderColor = 'rgba(132, 169, 114, 0.3)';
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });

        // Real-time validation feedback
        document.querySelectorAll('.form-input, .form-select, .form-textarea').forEach(input => {
            input.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.style.borderColor = '#e74c3c';
                } else {
                    this.style.borderColor = 'rgba(132, 169, 114, 0.3)';
                }
            });

            input.addEventListener('focus', function() {
                this.style.borderColor = 'var(--accent-orange)';
            });
        });

        // Auto-resize textarea
        document.getElementById('description').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });

        // Set initial textarea height
        window.addEventListener('load', function() {
            const textarea = document.getElementById('description');
            textarea.style.height = 'auto';
            textarea.style.height = textarea.scrollHeight + 'px';
        });

        console.log('Package edit form loaded successfully!');
    </script>
</body>
</html>