<x-layouts.admin>

<div class="container-fluid px-4">

    <!-- Page Header -->
    <div class="mb-4">

        <h1 class="text-3xl font-bold text-blue-900">
            Create Knowledge Base Category
        </h1>

        <p class="text-gray-600">
            Add a new category for Knowledge Base articles.
        </p>

    </div>

    <!-- Breadcrumb -->
    <nav class="mb-4">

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
                Create
            </li>

        </ol>

    </nav>

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h5 class="mb-0">
                        New Category
                    </h5>

                </div>

                <div class="card-body">

                    @if ($errors->any())

                        <div class="alert alert-danger">

                            <strong>Please fix the following errors:</strong>

                            <ul class="mb-0 mt-2">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <form
                        method="POST"
                        action="{{ route('admin.knowledge-base-categories.store') }}">

                        @csrf

                        <!-- Category Name -->

                        <div class="mb-4">

                            <label
                                for="name"
                                class="form-label">

                                Category Name

                            </label>

                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                class="form-control"
                                placeholder="Example: Hardware Problems"
                                required>

                        </div>

                        <!-- Description -->

                        <div class="mb-4">

                            <label
                                for="description"
                                class="form-label">

                                Description

                            </label>

                            <textarea
                                id="description"
                                name="description"
                                rows="5"
                                class="form-control"
                                placeholder="Brief description of this category...">{{ old('description') }}</textarea>

                        </div>

                        <!-- Buttons -->

                        <div class="d-flex justify-content-end gap-2">

                            <a
                                href="{{ route('admin.knowledge-base-categories.index') }}"
                                class="btn btn-secondary">

                                Cancel

                            </a>

                            <button
                                type="submit"
                                class="btn btn-primary">

                                <i class="fas fa-save me-1"></i>

                                Create Category

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</x-layouts.admin>
