@extends('layouts.app')

@section('content')
<div class="page-hd">
    <div><h1>Create Course</h1><p>Share your knowledge with students</p></div>
    <a href="{{ route('courses.index') }}" class="btn btn-outline">&#8592; Back</a>
</div>

<div class="form-wrap">
    @if($errors->any())
    <div class="alert-error">
        @foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach
    </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="section-sep">Course Thumbnail</div>

                <div class="field">
                    <div class="upload-zone">
                        <input type="file" name="thumbnail" accept="image/*">
                        <div class="upload-emoji">🖼️</div>
                        <p class="upload-text"><span>Click to upload</span> or drag & drop</p>
                        <p class="upload-hint">JPG, PNG, WEBP — Max 2MB (recommended: 1280×720)</p>
                    </div>
                    <div class="preview-box" id="preview-box">
                        <img id="preview-img" src="" alt="">
                        <div>
                            <div class="preview-name" id="preview-name"></div>
                            <div class="preview-size" id="preview-size"></div>
                        </div>
                    </div>
                    @error('thumbnail')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="section-sep">Course Details</div>

                <div class="field">
                    <label>Course Title <span class="req">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           class="{{ $errors->has('title')?'err':'' }}"
                           placeholder="e.g. Introduction to Laravel for Beginners">
                    @error('title')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label>Description</label>
                    <textarea name="description"
                              placeholder="What will students learn in this course?">{{ old('description') }}</textarea>
                    @error('description')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-grid-3">
                    <div class="field">
                        <label>Category <span class="req">*</span></label>
                        <select name="category" class="{{ $errors->has('category')?'err':'' }}">
                            <option value="">Select...</option>
                            @foreach(['Programming','Design','Business','Marketing','Science'] as $cat)
                                <option value="{{ $cat }}" {{ old('category')==$cat?'selected':'' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                        @error('category')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="field">
                        <label>Level <span class="req">*</span></label>
                        <select name="level" class="{{ $errors->has('level')?'err':'' }}">
                            <option value="">Select...</option>
                            <option value="beginner"     {{ old('level')=='beginner'    ?'selected':'' }}>Beginner</option>
                            <option value="intermediate" {{ old('level')=='intermediate'?'selected':'' }}>Intermediate</option>
                            <option value="advanced"     {{ old('level')=='advanced'    ?'selected':'' }}>Advanced</option>
                        </select>
                        @error('level')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="field">
                        <label>Price (USD) <span class="req">*</span></label>
                        <input type="number" name="price" step="0.01" min="0"
                               value="{{ old('price', 0) }}"
                               class="{{ $errors->has('price')?'err':'' }}"
                               placeholder="0 = Free">
                        @error('price')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="field">
                    <label>Status <span class="req">*</span></label>
                    <div class="toggle-row">
                        <label class="toggle-opt">
                            <input type="radio" name="status" value="draft"
                                   {{ old('status','draft')=='draft'?'checked':'' }}>
                            📝 Save as Draft
                        </label>
                        <label class="toggle-opt">
                            <input type="radio" name="status" value="published"
                                   {{ old('status')=='published'?'checked':'' }}>
                            🚀 Publish Now
                        </label>
                    </div>
                    @error('status')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="btn btn-primary"
                        style="width:100%; justify-content:center; height:44px; font-size:14px; margin-top:8px;">
                    Create Course
                </button>
            </form>
        </div>
    </div>
</div>
@endsection