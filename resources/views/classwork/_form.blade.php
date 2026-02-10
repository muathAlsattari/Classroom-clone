@if (session()->has('erorr'))
    <div class="alert alert-success">
        {{ session('erorr') }}
    </div>
@endif
<div class="row">
    <div class="col-md-8">
        <div class="form-floating mb-3">
            <input type="text" @class(['form-control', 'is-invalid' => $errors->has('title')]) id="title" 
            name="title" value="{{old('title', $classwork->title) }}"
                placeholder="Title">
            <label for="title">Title</label>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-floating mb-3">
            <textarea type="text" rows="5" value="" @class(['form-control', 'is-invalid' => $errors->has('description')]) id="description" name="description"
                placeholder="Description (Optional)">{{ old('description',$classwork->description) }}</textarea>
            <label for="description">Descrption</label>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-floating mb-3">
@php
    $published_at='';
    if ($classwork->published_at) {
        $published_at= $classwork->published_at->format('Y-m-d');
    }
@endphp
            <input type="date" name="published_at" value="{{ old('published_at',$published_at) }}"
                class="form-control">
            <label for="published_at">Publish Date</label>
            @error('published_at')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="dropdown">
            <button class="  form-floating mb-3 form-select" type="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                + Student
            </button>
            <ul class="dropdown-menu">
                @foreach ($classroom->students as $student)
                    <li>
                        <div class="dropdown-item">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" @checked(!isset($assigned) || in_array($student->id, $assigned))
                                    name="students[]" value="{{ $student->id }}" id="{{ $student->id }}">
                                <label class="form-check-label" for="{{ $student->id }}">{{ $student->name }}</label>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        @if ($type == 'assignment')
        
        
            <div class="form-floating mb-3">
                <input type="number" min="0" @class(['form-control', 'is-invalid' => $errors->has('grade')]) id="grade" name="options[grade]"
                    value="{{old( 'options.grade',$classwork->options['grade'] ?? '')}}" placeholder="grade">
                <label for="options.grade">Grade</label>
                @error('grade')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-floating mb-3">

                <input type="date" name="opitons[due]" value="{{ old('opitons.due',$classwork->options['due'] ?? '')}}"
                    class="form-control">
                <label for="opitons.due">Due</label>
                @error('due')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        @endif
        <div class="form-floating mb-3">
            <select name="topic_id" id="topic_id" @class(['form-select', 'is-invalid' => $errors->has('topic_id')]) placeholder="Topic (Optional)">>
                <option value="">no topic</option>
                @foreach ($classroom->topics as $topic)
                    <option value="{{ $topic->id }}" @selected($topic->id == $classwork->topic_id)>{{ $topic->name }}</option>
                @endforeach
            </select>
            <label for="topic_id">Topic</label>
            @error('topic_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
