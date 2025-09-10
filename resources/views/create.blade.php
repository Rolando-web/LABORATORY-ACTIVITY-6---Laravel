<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title text-center mb-4">Create New Post</h2>
                        
                        <form action="{{ route('posts.store') }}" method="POST">
                            @csrf
                            
                            <!-- Title Field -->
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" 
                                       name="title" 
                                       id="title" 
                                       required 
                                       class="form-control" 
                                       placeholder="Enter post title">
                            </div>

                            <!-- Body Field -->
                            <div class="mb-3">
                                <label for="body" class="form-label">Body</label>
                                <textarea name="body" 
                                          id="body" 
                                          rows="5" 
                                          required 
                                          class="form-control" 
                                          placeholder="Write your post here..."></textarea>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">
                                    Create Post
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>