<div class="form-floating mb-3">
    <input type="text" value="{{ old('name', $classroom->name) }}" @class(['form-control', 'is-invalid' => $errors->has('name')]) id="name"
        name="name" placeholder="Class Name">
    <label for="name">{{__('Name')}}</label>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="form-floating mb-3">
    <input type="text" value="{{ old('section', $classroom->section) }}" @class(['form-control', 'is-invalid' => $errors->has('section')]) id="section"
        name="section" placeholder="Section">
    <label for="section">{{__('Section')}}</label>
    @error('section')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>




<div class="form-floating mb-3">
    <input type="text"value="{{ old('subject', $classroom->subject) }}" @class(['form-control', 'is-invalid' => $errors->has('subject')]) id="subject"
        name="subject" placeholder="room">
    <label for="subject">{{__('subject')}}</label>
    @error('subject')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-floating mb-3">
    <input type="text"value="{{ old('room', $classroom->room) }}" @class(['form-control', 'is-invalid' => $errors->has('room')]) id="room"
        name="room" placeholder="room">
    <label for="room">{{__("Room")}}</label>
    @error('room')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="form-floating mb-3">
    @if ($classroom->cover_image_path)
        <img src="{{ Storage::disk('public')->url($classroom->cover_image_path) }}" class="card-img-top" alt="">
    @endif
    <input type="file" @class(['form-control', 'is-invalid' => $errors->has('cover_image')]) id="cover_image" name="cover_image" placeholder="Cover Image">
    <label for="cover_image">{{__("Cover Image")}}</label>
    @error('cover_image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<button type="submit" class="btn btn-primary">{{ $btn_lable }}</button>
