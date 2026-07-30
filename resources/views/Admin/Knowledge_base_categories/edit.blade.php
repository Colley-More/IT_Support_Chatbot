<x-layouts.admin>
<div class="mb-8">

    <h1 class="text-3xl font-bold text-blue-900">

        Edit Category

    </h1>

    <p class="text-gray-600">

        Update the selected category.

    </p>

</div>
    <div class="relative min-h-screen bg-gray-100">

        <!-- Chatbot Watermark -->

        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">

            <img src="{{ asset('images/Chatbot_logo.png') }}"
                 class="w-[900px] opacity-10"
                 alt="Chatbot Logo">

        </div>

        <div class="relative z-10">

            <div class="container-fluid px-4 pt-4">

                <!-- Header -->

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>

                        <h1 class="fw-bold text-primary">

                            <i class="fas fa-edit text-danger me-2"></i>

                            Edit Knowledge Base Category

                        </h1>

                        <nav>

                            <ol class="breadcrumb">

                                <li class="breadcrumb-item">

                                    <a href="{{ route('admin.dashboard') }}">

                                        Dashboard

                                    </a>

                                </li>

                                <li class="breadcrumb-item">

                                    <a href="{{ route('admin.knowledge-base-categories.index') }}">

                                        Categories

                                    </a>

                                </li>

                                <li class="breadcrumb-item active">

                                    Edit

                                </li>

                            </ol>

                        </nav>

                    </div>

                </div>

                <!-- Card -->

                <div class="row justify-content-center">

                    <div class="col-lg-8">

                        <div class="card shadow border-0">

                            <div class="card-header bg-primary text-white">

                                <h5 class="mb-0">

                                    Update Category

                                </h5>

                            </div>

                            <div class="card-body">

                                @if($errors->any())

                                    <div class="alert alert-danger">

                                        <ul class="mb-0">

                                            @foreach($errors->all() as $error)

                                                <li>{{ $error }}</li>

                                            @endforeach

                                        </ul>

                                    </div>

                                @endif
                                <div class="bg-white rounded-xl shadow-lg p-8">

                                    <form method="POST"
                                          action="{{ route('admin.knowledge-base-categories.update',$category) }}">

                                        @csrf
                                        @method('PUT')
                                        </form>
                                        </div>

                                        <!-- Category Name -->

                                        <div class="mb-4">

                                            <label class="form-label
                                <form method="POST"
                                      action="{{ route('admin.knowledge-base-categories.update',$category) }}">

                                    @csrf
                                    @method('PUT')

                                    <!-- Category Name -->

                                    <div class="mb-4">

                                        <label class="form-label">

                                            Category Name

                                        </label>

                                        <input
                                            type="text"
                                            name="name"
                                            value="{{ old('name',$category->name) }}"
                                            class="form-control"
                                            required>

                                    </div>

                                    <!-- Description -->

                                    <div class="mb-4">

                                        <label class="form-label">

                                            Description

                                        </label>

                                        <textarea
                                            name="description"
                                            rows="5"
                                            class="form-control">{{ old('description',$category->description) }}</textarea>

                                    </div>

                                    <!-- Slug -->

                                    <div class="mb-4">

                                        <label class="form-label">

                                            Slug

                                        </label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            value="{{ $category->slug }}"
                                            readonly>

                                        <small class="text-muted">

                                            Generated automatically from the category name.

                                        </small>

                                    </div>

                                    <hr>

                                    <div class="d-flex justify-content-end gap-2">

                                        <a href="{{ route('admin.knowledge-base-categories.index') }}"
                                           class="btn btn-secondary">

                                            Cancel

                                        </a>

                                        <button
                                            type="submit"
                                            class="btn btn-primary">

                                            <i class="fas fa-save me-2"></i>

                                            Update Category

                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layouts.admin>
